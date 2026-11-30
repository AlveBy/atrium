/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

/*
 * The calculator blocks of a page: with every change of a field their formulas
 * are worked out again by formula.js of the language, and written as
 * Calculator::show() writes them on the server.
 */
(function (root) {
    'use strict'

    const NUMBER = /^-?\d{1,40}(?:\.\d{1,20})?$/

    /** A value that is none: a formula that needs it comes to nothing. */
    const WRONG = '?'

    /** A result of formula.js as the visitor reads it. */
    function show(found, result, format) {
        let text = ''

        if (found.type === 'number') {
            const [whole, fraction] = root.AtriumFormula.round(found.value, result.decimals).split('.')

            text = whole.replace(/\B(?=(\d{3})+$)/g, format.group) + (fraction === undefined ? '' : format.decimal + fraction)
        } else if (found.type === 'date') {
            const [year, month, day] = found.value.split('-')

            text = format.date.replace(/[Ymd]/g, (part) => ({ Y: year, m: month, d: day })[part])
        } else if (found.type === 'boolean') {
            text = found.value ? format.yes : format.no
        } else if (found.type === 'text') {
            text = found.value
        }

        if (text === '') {
            return '—'
        }

        return result.suffix === '' ? text : `${text} ${result.suffix}`
    }

    /** What a visitor typed, as the number the formulas take; WRONG when it is none, or outside the limits. */
    function number(typed, input, format) {
        const parts = typed.replace(/\s/g, '').split(format.decimal)
        const groups = parts[0].split(format.group)

        // Digits grouped the way the page writes them are one number.
        if (groups.length > 1 && /^-?\d{1,3}$/.test(groups[0]) && groups.slice(1).every((group) => /^\d{3}$/.test(group))) {
            parts[0] = groups.join('')
        }

        const text = parts.join('.').replace(/^(-?)\./, '$10.').replace(/\.$/, '')

        if (text === '') {
            return ''
        }

        const outside = (input.min !== null && Number(text) < Number(input.min)) || (input.max !== null && Number(text) > Number(input.max))

        return NUMBER.test(text) && !outside ? text : WRONG
    }

    function start(block) {
        if (block.dataset.started) {
            return
        }

        block.dataset.started = 'yes'
        const config = JSON.parse(block.dataset.atriumCalculator)
        const types = Object.fromEntries(Object.entries(config.inputs).map(([key, input]) => [key, input.type]))

        const update = () => {
            const values = {}

            for (const field of block.querySelectorAll('[data-calculator-input]')) {
                const key = field.dataset.calculatorInput

                if (field.tagName === 'SELECT') {
                    values[key] = field.value

                    continue
                }

                values[key] = number(field.value, config.inputs[key], config.format)

                const wrong = values[key] === WRONG
                const hint = field.nextElementSibling

                field.setAttribute('aria-invalid', String(wrong))
                hint.classList.toggle('is-wrong', wrong)
                hint.hidden = !wrong && !hint.hasAttribute('data-limited')
            }

            config.results.forEach((result, index) => {
                const found = root.AtriumFormula.run(result.program, { types, values, today: config.today })

                block.querySelector(`[data-calculator-result="${index}"]`).textContent = show(found, result, config.format)
            })
        }

        block.addEventListener('input', update)
        block.addEventListener('change', update)
        // The browser may fill the fields in again, as after going back.
        update()
    }

    root.AtriumCalculator = { show, number }
    root.document?.querySelectorAll('[data-atrium-calculator]').forEach(start)
})(globalThis)
