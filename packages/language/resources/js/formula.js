/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

/*
 * Works out a formula in the browser: the tree the server has checked
 * (Atrium\Language\Browser), with the results and the problems of the
 * server's Interpreter. The tree is walked; no text of anybody's is turned
 * into code. A change of the interpreter or of a function is made here as
 * well: tests/Unit/BrowserTest.php runs both on the same cases.
 *
 *     AtriumFormula.run(program, { types, values, today })
 *     // { type: 'number', value: '12.5' } or { problem: 'value.empty_field' }
 */
(function (root) {
    'use strict'

    // The limits and bounds of the server (Limits, Numbers, Interpreter).
    const SCALE = 20
    const DIGITS = 40
    const LENGTH = 100
    const MEMORY = 2097152
    const VALUE_BYTES = 16
    const POWER = 1000n
    const DAYS = 4000000n
    const SEARCH = 255
    // PHP's PHP_INT_MAX.
    const MOST = 9223372036854775807n
    // What \s matches in PHP; JavaScript's own differs in three characters.
    const SPACES = /[\t\n\v\f\r \x85\xa0\u1680\u180e\u2000-\u200a\u2028\u2029\u202f\u205f\u3000]+/g

    class Problem {
        constructor(code) {
            this.code = code
        }
    }

    const fail = (code) => {
        throw new Problem(code)
    }

    /* Exact decimals: unscaled / 10^scale, with no zeros at the end. */

    class Num {
        constructor(unscaled, scale) {
            this.u = unscaled
            this.s = scale
        }
    }

    const ten = (places) => 10n ** BigInt(places)
    const abs = (n) => (n < 0n ? -n : n)

    function num(unscaled, scale = 0) {
        let u = BigInt(unscaled)
        let s = scale

        if (s < 0) {
            u *= ten(-s)
            s = 0
        }

        while (s > 0 && u % 10n === 0n) {
            u /= 10n
            s -= 1
        }

        return new Num(u, s)
    }

    /** n / d as a whole number, rounded 'half' away from zero, 'up' away from zero, 'down' or 'floor'. */
    function quotient(n, d, mode) {
        let q = n / d
        const r = n % d

        if (r === 0n) {
            return q
        }

        const negative = (n < 0n) !== (d < 0n)
        const away = negative ? -1n : 1n

        if (mode === 'up' || (mode === 'half' && 2n * abs(r) >= abs(d))) {
            q += away
        } else if (mode === 'floor' && negative) {
            q -= 1n
        }

        return q
    }

    const rounded = (x, places, mode) => (x.s > places ? num(quotient(x.u, ten(x.s - places), mode), places) : x)

    function bounded(x) {
        const result = rounded(x, SCALE, 'half')

        if (abs(result.u) >= ten(DIGITS + result.s)) {
            fail('value.too_large')
        }

        return result
    }

    function aligned(a, b) {
        const s = Math.max(a.s, b.s)

        return [a.u * ten(s - a.s), b.u * ten(s - b.s), s]
    }

    function plus(a, b) {
        const [x, y, s] = aligned(a, b)

        return num(x + y, s)
    }

    const negated = (x) => num(-x.u, x.s)
    const times = (a, b) => num(a.u * b.u, a.s + b.s)
    const divided = (a, b) => num(quotient(a.u * ten(b.s + SCALE), b.u * ten(a.s), 'half'), SCALE)
    const moved = (x, left) => num(x.u, x.s + left)
    const sign = (a, b) => (a < b ? -1 : Number(a > b))

    function compareNumbers(a, b) {
        const [x, y] = aligned(a, b)

        return sign(x, y)
    }

    function parseNumber(text) {
        if (text.length > LENGTH || !/^-?[0-9]+(\.[0-9]+)?$/.test(text)) {
            return null
        }

        const point = text.indexOf('.')

        return point < 0 ? num(BigInt(text)) : num(BigInt(text.replace('.', '')), text.length - point - 1)
    }

    function numberText(x) {
        const digits = abs(x.u).toString().padStart(x.s + 1, '0')
        const point = digits.length - x.s

        return (x.u < 0n ? '-' : '') + digits.slice(0, point) + (x.s > 0 ? `.${digits.slice(point)}` : '')
    }

    /** The number as a BigInt, or null when it has a fraction or is outside the range. */
    const whole = (x, min, max) => (x.s > 0 || x.u < min || x.u > max ? null : x.u)

    /** The largest whole number whose square is not above n. */
    function squareRoot(n) {
        if (n < 2n) {
            return n
        }

        let x = 1n << BigInt((n.toString(2).length + 1) >> 1)
        let next = (x + n / x) >> 1n

        while (next < x) {
            x = next
            next = (x + n / x) >> 1n
        }

        return x
    }

    /* Calendar days, counted from 1970-01-01; JavaScript's Date is not used. */

    class Day {
        constructor(days) {
            this.days = days
        }
    }

    const floor = Math.floor
    const modulo = (a, b) => ((a % b) + b) % b

    function daysFrom(year, month, day) {
        const y = month <= 2 ? year - 1 : year
        const era = floor(y / 400)
        const ofEra = y - era * 400
        const ofYear = floor((153 * (month > 2 ? month - 3 : month + 9) + 2) / 5) + day - 1

        return era * 146097 + ofEra * 365 + floor(ofEra / 4) - floor(ofEra / 100) + ofYear - 719468
    }

    /** [year, month, day] */
    function civil(days) {
        const z = days + 719468
        const era = floor(z / 146097)
        const ofEra = z - era * 146097
        const yearOfEra = floor((ofEra - floor(ofEra / 1460) + floor(ofEra / 36524) - floor(ofEra / 146096)) / 365)
        const ofYear = ofEra - (365 * yearOfEra + floor(yearOfEra / 4) - floor(yearOfEra / 100))
        const shifted = floor((5 * ofYear + 2) / 153)
        const month = shifted < 10 ? shifted + 3 : shifted - 9

        return [yearOfEra + era * 400 + (month <= 2 ? 1 : 0), month, ofYear - floor((153 * shifted + 2) / 5) + 1]
    }

    const inYears = (year) => year >= 1 && year <= 9999
    const boundedDay = (days) => (inYears(civil(days)[0]) ? new Day(days) : null)

    /** The year and month some months after January of a year. */
    const monthAfter = (year, months) => [year + floor(months / 12), modulo(months, 12) + 1]

    /** As in Excel, a month or a day outside its range rolls over. */
    function dayOf(year, months, day) {
        const [y, m] = monthAfter(year, months - 1)

        return boundedDay(daysFrom(y, m, 1) + day - 1)
    }

    function length(year, m) {
        const [y, next] = monthAfter(year, m)

        return daysFrom(y, next, 1) - daysFrom(year, m, 1)
    }

    /** The day of the month some months away that `pick` chooses by its length. */
    function monthsAway(date, months, pick) {
        const [year, m, day] = civil(date.days)
        const [y, target] = monthAfter(year, m - 1 + months)

        return inYears(y) ? new Day(daysFrom(y, target, pick(day, length(y, target)))) : null
    }

    function parseDay(text) {
        const parts = /^([0-9]{4})-([0-9]{2})-([0-9]{2})$/.exec(text)

        if (parts === null) {
            return null
        }

        const [year, m, day] = parts.slice(1).map(Number)

        return inYears(year) && m >= 1 && m <= 12 && day >= 1 && day <= length(year, m)
            ? new Day(daysFrom(year, m, day))
            : null
    }

    function dayText(date) {
        const [year, m, day] = civil(date.days)

        return `${String(year).padStart(4, '0')}-${String(m).padStart(2, '0')}-${String(day).padStart(2, '0')}`
    }

    /* Values: null, a string, a boolean, a Num or a Day. */

    function kind(value) {
        if (value === null) return 'empty'
        if (value instanceof Num) return 'number'
        if (value instanceof Day) return 'date'

        return typeof value === 'string' ? 'text' : 'boolean'
    }

    const NUMBER = ['number']
    const TEXT = ['text']
    const DATE = ['date']
    const BOOLEAN = ['boolean']
    const NUMBER_OR_DATE = ['number', 'date']
    const ORDERED = ['number', 'text', 'date']
    const SCALAR = ['number', 'text', 'boolean', 'date']

    const blank = (value) => value === null || value === ''
    const points = (text) => Array.from(text)

    function asText(value) {
        if (value === true) return 'TRUE'
        if (value === false) return 'FALSE'
        if (value === null) return ''
        if (value instanceof Num) return numberText(value)

        return value instanceof Day ? dayText(value) : value
    }

    /** The bytes of a text in UTF-8, which the memory limit counts. */
    function bytes(text) {
        let total = 0

        for (const point of text) {
            const code = point.codePointAt(0)
            total += code < 0x80 ? 1 : code < 0x800 ? 2 : code < 0x10000 ? 3 : 4
        }

        return total
    }

    /** Texts compare by their characters' code points, as bytes of UTF-8 do. */
    function compareTexts(a, b) {
        const left = points(a)
        const right = points(b)

        for (let i = 0; i < Math.min(left.length, right.length); i += 1) {
            if (left[i] !== right[i]) {
                return sign(left[i].codePointAt(0), right[i].codePointAt(0))
            }
        }

        return sign(left.length, right.length)
    }

    /* Functions, by their first name; a program names no other. */

    const one = (types) => ({ types, empty: false })
    const open = (types) => ({ types, empty: true })
    const text = open(TEXT)
    const number = one(NUMBER)
    const date = one(DATE)
    const many = [open(NUMBER)]
    const anything = open(SCALAR)

    const within = (day) => day ?? fail('value.date_out_of_range')
    const some = (call) => {
        const values = call.values()

        return values.length > 0 ? values : fail('value.no_values')
    }
    const total = (values) => values.reduce(plus, num(0))
    const extreme = (call, wanted) => some(call).reduce((best, next) => (compareNumbers(next, best) === wanted ? next : best))
    const rounding = (mode) => (call) => {
        const places = Number(call.whole(1, -BigInt(DIGITS), BigInt(SCALE)))

        return moved(rounded(moved(call.args[0], -places), 0, mode), places)
    }

    function searched(call, position) {
        const found = call.text(position)

        return points(found).length > SEARCH ? fail('value.search_too_long') : found
    }

    const FUNCTIONS = {
        SUM: [many, (call) => total(call.values())],
        AVERAGE: [many, (call) => {
            const values = some(call)

            return divided(total(values), num(values.length))
        }],
        MIN: [many, (call) => extreme(call, -1)],
        MAX: [many, (call) => extreme(call, 1)],
        COUNT: [[anything], (call) => num(call.values().length)],
        ROUND: [[number, number], rounding('half')],
        ROUNDUP: [[number, number], rounding('up')],
        ROUNDDOWN: [[number, number], rounding('down')],
        INT: [[number], (call) => rounded(call.args[0], 0, 'floor')],
        ABS: [[number], (call) => num(abs(call.args[0].u), call.args[0].s)],
        MOD: [[number, number], (call) => {
            const [value, divisor] = call.args

            if (divisor.u === 0n) {
                fail('value.division_by_zero')
            }

            const [x, y, s] = aligned(value, divisor)
            const remainder = x % y

            return num(remainder !== 0n && (remainder < 0n) !== (y < 0n) ? remainder + y : remainder, s)
        }],
        SQRT: [[number], (call) => {
            const [value] = call.args

            if (value.u < 0n) {
                fail('value.negative_root')
            }

            // One place more than is kept, then rounded to it.
            return num(quotient(squareRoot(value.u * ten(2 * (SCALE + 1) - value.s)), 10n, 'half'), SCALE)
        }],
        LEN: [[text], (call) => num(points(call.text(0)).length)],
        LEFT: [[text, number], (call) => points(call.text(0)).slice(0, Number(call.whole(1, 0n, MOST, 1n))).join('')],
        RIGHT: [[text, number], (call) => {
            const all = points(call.text(0))

            return all.slice(Math.max(0, all.length - Number(call.whole(1, 0n, MOST, 1n)))).join('')
        }],
        MID: [[text, number, number], (call) => {
            const all = points(call.text(0))
            const start = Number(call.whole(1, 1n, MOST)) - 1

            return all.slice(start, start + Number(call.whole(2, 0n, MOST))).join('')
        }],
        UPPER: [[text], (call) => call.text(0).toUpperCase()],
        LOWER: [[text], (call) => call.text(0).toLowerCase()],
        TRIM: [[text], (call) => call.text(0).replace(SPACES, ' ').replace(/^[ \0]+|[ \0]+$/g, '')],
        CONCAT: [[anything], (call) => call.join(call.values())],
        SUBSTITUTE: [[text, text, text], (call) => {
            const source = call.text(0)
            const old = searched(call, 1)
            const next = call.text(2)

            if (old === '') {
                return source
            }

            const pieces = source.split(old)
            call.mustFit(bytes(source) + (pieces.length - 1) * (bytes(next) - bytes(old)))

            return pieces.join(next)
        }],
        REPT: [[text, number], (call) => {
            const count = Number(call.whole(1, 0n, 1000000000n))
            call.mustFit(bytes(call.text(0)) * count)

            return call.text(0).repeat(count)
        }],
        CONTAINS: [[text, text], (call) => call.text(0).toLowerCase().includes(searched(call, 1).toLowerCase())],
        ISBLANK: [[open(SCALAR)], (call) => blank(call.args[0])],
        IFBLANK: [[open(SCALAR), open(SCALAR)], (call) => call.args[blank(call.args[0]) ? 1 : 0]],
        TODAY: [[], (call) => call.today],
        DATE: [[number, number, number], (call) => {
            const year = Number(call.whole(0, 1n, 9999n))
            const months = Number(call.whole(1, -DAYS, DAYS))

            return within(dayOf(year, months, Number(call.whole(2, -DAYS, DAYS))))
        }],
        YEAR: [[date], (call) => num(civil(call.args[0].days)[0])],
        MONTH: [[date], (call) => num(civil(call.args[0].days)[1])],
        DAY: [[date], (call) => num(civil(call.args[0].days)[2])],
        EDATE: [[date, number], (call) => within(monthsAway(call.args[0], Number(call.whole(1, -DAYS, DAYS)), Math.min))],
        EOMONTH: [[date, number], (call) => within(monthsAway(call.args[0], Number(call.whole(1, -DAYS, DAYS)), (day, last) => last))],
        DAYS: [[date, date], (call) => num(call.args[0].days - call.args[1].days)],
        WEEKDAY: [[date, number], (call) => {
            // 1 for Monday to 7 for Sunday.
            const iso = modulo(call.args[0].days + 3, 7) + 1

            return num(call.whole(1, 1n, 2n, 1n) === 1n ? (iso % 7) + 1 : iso)
        }],
    }

    /** One run of one program, with the memory it has taken. */
    class Run {
        constructor(types, values, today) {
            this.types = types
            this.values = values
            this.today = today
            this.memory = 0
            this.fields = new Map()
        }

        mustFit(size) {
            if (this.memory + size > MEMORY) {
                fail('limit.memory')
            }
        }

        charge(value) {
            const size = VALUE_BYTES + (typeof value === 'string' ? bytes(value) : 0)
            this.mustFit(size)
            this.memory += size

            return value
        }

        join(values) {
            const parts = values.map(asText)
            this.mustFit(parts.reduce((sum, part) => sum + bytes(part), 0))

            return parts.join('')
        }

        value(node) {
            switch (node.node) {
                case 'literal':
                    return this.literal(node)
                case 'field':
                    return this.field(node.name)
                case 'operation': {
                    const result = this.operation(node.operator, node.operands)

                    return this.charge(result instanceof Num ? bounded(result) : result)
                }
                case 'call':
                    return this.call(node.function, node.arguments)
                default:
                    if (this.need(node.when, BOOLEAN)) {
                        return this.value(node.then)
                    }

                    return node.otherwise ? this.value(node.otherwise) : null
            }
        }

        literal({ type, value }) {
            if (type === 'number') return parseNumber(value)
            if (type === 'date') return parseDay(value)

            return type === 'empty' ? null : value
        }

        field(name) {
            if (!this.fields.has(name)) {
                this.fields.set(name, this.charge(this.convert(this.values[name] ?? null, this.types[name])))
            }

            return this.fields.get(name)
        }

        /** What the page gives for a field, as a value of its type. */
        convert(raw, type) {
            if (raw === null || (raw === '' && type !== 'text')) {
                return null
            }

            let value = null

            if (type === 'boolean') {
                value = typeof raw === 'boolean' ? raw : null
            } else if (typeof raw === 'string') {
                if (type === 'number') {
                    const found = parseNumber(raw)
                    value = found === null ? null : bounded(found)
                } else {
                    value = type === 'date' ? parseDay(raw) : raw
                }
            }

            return value ?? fail('value.bad_field')
        }

        /** Stops the run unless the value, which this node gave, is of one of the types. */
        fit(value, node, expected) {
            if (value === null) {
                fail(node.node === 'field' ? 'value.empty_field' : 'value.empty')
            }

            if (!expected.includes(kind(value))) {
                fail('value.wrong_type')
            }

            return value
        }

        need(node, expected) {
            return this.fit(this.value(node), node, expected)
        }

        call(name, nodes) {
            const [parameters, handler] = FUNCTIONS[name]
            const args = nodes.map((node, position) => {
                const parameter = parameters[Math.min(position, parameters.length - 1)]
                const value = this.value(node)

                if (value !== null || !parameter.empty) {
                    this.fit(value, node, parameter.types)
                }

                return value
            })
            const result = handler({
                args,
                today: this.today,
                text: (position) => args[position] ?? '',
                values: () => args.filter((value) => value !== null),
                whole: (position, min, max, otherwise) => (position < args.length
                    ? whole(args[position], min, max) ?? fail('value.out_of_range')
                    : otherwise),
                mustFit: (size) => this.mustFit(size),
                join: (values) => this.join(values),
            })

            return this.charge(result instanceof Num ? bounded(result) : result)
        }

        operation(operator, nodes) {
            const number = (node) => this.need(node, NUMBER)

            switch (operator) {
                case 'and':
                    return nodes.every((node) => this.need(node, BOOLEAN))
                case 'or':
                    return nodes.some((node) => this.need(node, BOOLEAN))
                case 'not':
                    return !this.need(nodes[0], BOOLEAN)
                case 'negate':
                    return negated(number(nodes[0]))
                case 'percent':
                    return moved(number(nodes[0]), 2)
                case 'add':
                    return this.add(nodes)
                case 'subtract':
                    return this.subtract(nodes)
                case 'multiply':
                    // Rounded as it goes, as on the server.
                    return nodes.slice(1).reduce((product, node) => bounded(times(product, number(node))), number(nodes[0]))
                case 'divide': {
                    const dividend = number(nodes[0])
                    const divisor = number(nodes[1])

                    return divisor.u === 0n ? fail('value.division_by_zero') : divided(dividend, divisor)
                }
                case 'power':
                    return this.power(nodes)
                case 'concat':
                    return this.join(nodes.map((node) => this.value(node)))
                case 'equal':
                    return this.equal(nodes)
                case 'not_equal':
                    return !this.equal(nodes)
                case 'less':
                    return this.order(nodes) < 0
                case 'less_or_equal':
                    return this.order(nodes) <= 0
                case 'greater':
                    return this.order(nodes) > 0
                default:
                    return this.order(nodes) >= 0
            }
        }

        add(nodes) {
            let sum = this.need(nodes[0], NUMBER_OR_DATE)

            for (const node of nodes.slice(1)) {
                const next = this.need(node, NUMBER_OR_DATE)

                if (sum instanceof Day) {
                    sum = this.shift(sum, this.fit(next, node, NUMBER))
                } else {
                    sum = next instanceof Day ? this.shift(next, sum) : plus(sum, next)
                }
            }

            return sum
        }

        subtract([first, second]) {
            const left = this.need(first, NUMBER_OR_DATE)
            const right = this.need(second, NUMBER_OR_DATE)

            if (left instanceof Day) {
                return right instanceof Day ? num(left.days - right.days) : this.shift(left, negated(right))
            }

            return plus(left, negated(this.fit(right, second, NUMBER)))
        }

        shift(day, days) {
            if (days.s > 0) {
                fail('value.whole_days')
            }

            const count = whole(days, -DAYS, DAYS)

            return within(count === null ? null : boundedDay(day.days + Number(count)))
        }

        /** By squaring, bounding every product. */
        power([of, to]) {
            let base = this.need(of, NUMBER)
            let exponent = whole(this.need(to, NUMBER), -POWER, POWER) ?? fail('value.exponent')

            if (exponent < 0n) {
                if (base.u === 0n) {
                    fail('value.division_by_zero')
                }

                base = divided(num(1), base)
                exponent = -exponent
            }

            let result = num(1)

            while (exponent > 0n) {
                if (exponent % 2n === 1n) {
                    result = bounded(times(result, base))
                }

                exponent /= 2n

                if (exponent > 0n) {
                    base = bounded(times(base, base))
                }
            }

            return result
        }

        /** An empty value equals an empty value or an empty text, and nothing else. */
        equal(nodes) {
            const [left, right] = nodes.map((node) => this.value(node))

            if (blank(left) || blank(right)) {
                return blank(left) && blank(right)
            }

            return this.compare(left, right) === 0
        }

        order([left, right]) {
            return this.compare(this.need(left, ORDERED), this.need(right, ORDERED))
        }

        compare(left, right) {
            if (kind(left) !== kind(right)) {
                fail('value.compare')
            }

            if (left instanceof Num) return compareNumbers(left, right)
            if (left instanceof Day) return sign(left.days, right.days)

            return typeof left === 'string'
                ? compareTexts(left.toLowerCase(), right.toLowerCase())
                : sign(Number(left), Number(right))
        }
    }

    root.AtriumFormula = {
        /**
         * Works the program out. `types` and `values` are by field key, a
         * value being a text, a boolean or null; `today` is `2026-12-01`.
         */
        run(program, { types = {}, values = {}, today }) {
            try {
                const value = new Run(types, values, parseDay(today)).value(program)
                const found = kind(value)

                return { type: found, value: found === 'number' || found === 'date' ? asText(value) : value }
            } catch (error) {
                if (error instanceof Problem) {
                    return { problem: error.code }
                }

                throw error
            }
        },

        /** A number written as text, rounded half away from zero to at most this many places. */
        round(number, places) {
            return numberText(rounded(parseNumber(number), places, 'half'))
        },
    }
}(typeof globalThis === 'object' ? globalThis : window))
