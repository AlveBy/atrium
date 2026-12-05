/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 *
 * The site chat: a button in a corner and a panel. Plain JavaScript, no
 * framework. The conversation's token lives in localStorage and goes in
 * the X-Atrium-Chat header; no cookie is set. News is fetched by polling:
 * every 3 seconds while the panel is open and the conversation lively,
 * then 15 and 60, paused while the tab is hidden. When the site has a
 * WebSocket server (Reverb, Pusher), the socket only says that there is
 * news and polling slows down to a check every minute; the news itself is
 * still fetched over HTTPS.
 */
(function () {
    'use strict'

    var root = document.getElementById('atrium-chat')
    if (!root || root.getAttribute('data-ready')) return
    root.setAttribute('data-ready', '1')

    var config = JSON.parse(root.getAttribute('data-config') || '{}')
    var t = config.t || {}
    var KEY = 'atrium-chat'

    // Contrast of each pair is checked by ContrastTest (4.5:1 at least).
    var COLORS = {
        accent: '#1d4ed8',
        'on-accent': '#ffffff',
        bg: '#ffffff',
        text: '#1f2937',
        muted: '#4b5563',
        bubble: '#f3f4f6',
        error: '#b91c1c',
    }

    var ICONS = {
        chat: '<path d="M4 5h16v11H8l-4 4z"/>',
        online: '<circle cx="12" cy="12" r="5"/>',
        offline: '<path d="M12 7v6M12 16v1"/><circle cx="12" cy="12" r="9"/>',
        closed: '<path d="M6 12l4 4 8-8"/>',
        close: '<path d="M6 6l12 12M18 6L6 18"/>',
        menu: '<circle cx="12" cy="6" r="1"/><circle cx="12" cy="12" r="1"/><circle cx="12" cy="18" r="1"/>',
        error: '<path d="M12 7v6M12 16v1"/><path d="M3 20h18L12 4z"/>',
    }

    var css = ''
        + '#atrium-chat{--c-accent:' + COLORS.accent + ';--c-on:' + COLORS['on-accent'] + ';--c-bg:' + COLORS.bg + ';--c-text:' + COLORS.text + ';--c-muted:' + COLORS.muted + ';--c-bubble:' + COLORS.bubble + ';--c-error:' + COLORS.error + ';'
        + 'position:fixed;bottom:20px;' + (config.corner === 'left' ? 'left' : 'right') + ':20px;z-index:2147483000;font:15px/1.4 system-ui,-apple-system,"Segoe UI",Roboto,sans-serif;color:var(--c-text)}'
        + '#atrium-chat *{box-sizing:border-box}'
        + '#atrium-chat svg{width:18px;height:18px;flex:none;fill:none;stroke:currentColor;stroke-width:2;stroke-linecap:round;stroke-linejoin:round}'
        + '.ac-button{display:flex;align-items:center;gap:8px;padding:12px 18px;border:0;border-radius:999px;background:var(--c-accent);color:var(--c-on);font:inherit;font-weight:600;cursor:pointer;box-shadow:0 4px 16px rgba(0,0,0,.2)}'
        + '.ac-button:focus-visible,#atrium-chat button:focus-visible,#atrium-chat input:focus-visible,#atrium-chat textarea:focus-visible{outline:3px solid var(--c-text);outline-offset:2px}'
        + '.ac-badge{min-width:22px;padding:1px 6px;border-radius:999px;background:var(--c-bg);color:var(--c-accent);font-size:13px;text-align:center}'
        + '.ac-panel{position:absolute;bottom:0;' + (config.corner === 'left' ? 'left' : 'right') + ':0;width:min(370px,calc(100vw - 40px));height:min(560px,calc(100vh - 40px));display:flex;flex-direction:column;background:var(--c-bg);border-radius:14px;box-shadow:0 8px 32px rgba(0,0,0,.25);overflow:hidden}'
        + '.ac-panel[hidden]{display:none}'
        + '.ac-head{display:flex;align-items:center;gap:8px;padding:12px 14px;background:var(--c-accent);color:var(--c-on)}'
        + '.ac-head h2{flex:1;margin:0;font-size:16px}'
        + '.ac-head button{display:flex;padding:6px;border:0;border-radius:6px;background:transparent;color:inherit;cursor:pointer}'
        + '.ac-state{display:flex;align-items:center;gap:6px;padding:8px 14px;border-bottom:1px solid var(--c-bubble);color:var(--c-muted);font-size:14px}'
        + '.ac-menu{padding:8px 14px;border-bottom:1px solid var(--c-bubble)}'
        + '.ac-menu button{border:0;background:none;color:var(--c-error);font:inherit;text-decoration:underline;cursor:pointer;padding:4px 0}'
        + '.ac-log{flex:1;overflow-y:auto;padding:14px;display:flex;flex-direction:column;gap:8px}'
        + '.ac-msg{max-width:85%;padding:8px 12px;border-radius:12px;background:var(--c-bubble);white-space:pre-wrap;overflow-wrap:anywhere}'
        + '.ac-msg a{color:inherit}'
        + '.ac-msg small{display:block;color:var(--c-muted);font-size:12px;margin-bottom:2px}'
        + '.ac-visitor{align-self:flex-end;background:var(--c-accent);color:var(--c-on)}'
        + '.ac-visitor small{color:var(--c-on)}'
        + '.ac-system{align-self:center;background:none;color:var(--c-muted);font-style:italic;font-size:14px;text-align:center}'
        + '.ac-form{display:flex;flex-direction:column;gap:8px;padding:12px 14px;border-top:1px solid var(--c-bubble)}'
        + '.ac-form label{font-size:14px;color:var(--c-muted)}'
        + '.ac-form input,.ac-form textarea{width:100%;padding:8px 10px;border:1px solid var(--c-muted);border-radius:8px;font:inherit;color:var(--c-text);background:var(--c-bg)}'
        + '.ac-form textarea{resize:none;min-height:44px;max-height:120px}'
        + '.ac-row{display:flex;gap:8px;align-items:flex-end}'
        + '.ac-row textarea{flex:1}'
        + '.ac-send{padding:10px 14px;border:0;border-radius:8px;background:var(--c-accent);color:var(--c-on);font:inherit;font-weight:600;cursor:pointer}'
        + '.ac-send[disabled]{opacity:.7;cursor:wait}'
        + '.ac-note{margin:0;font-size:13px;color:var(--c-muted)}'
        + '.ac-error{display:flex;gap:6px;align-items:center;margin:0;font-size:14px;color:var(--c-error)}'
        + '.ac-error[hidden],.ac-contact[hidden],.ac-captcha[hidden]{display:none}'
        + '.ac-hp{position:absolute;left:-10000px;width:1px;height:1px;overflow:hidden}'
        + '.ac-sr{position:absolute;width:1px;height:1px;padding:0;margin:-1px;overflow:hidden;clip:rect(0,0,0,0);border:0}'
        + '@media (prefers-reduced-motion:no-preference){.ac-panel{animation:ac-in .15s ease-out}@keyframes ac-in{from{opacity:0;transform:translateY(8px)}}}'

    function icon(name) {
        return '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false">' + ICONS[name] + '</svg>'
    }

    function el(tag, attrs, html) {
        var node = document.createElement(tag)
        for (var name in attrs || {}) node.setAttribute(name, attrs[name])
        if (html) node.innerHTML = html
        return node
    }

    function load() {
        try { return JSON.parse(localStorage.getItem(KEY) || 'null') || {} } catch (e) { return {} }
    }

    function save() {
        try { localStorage.setItem(KEY, JSON.stringify(store)) } catch (e) { /* private mode: lives for the page only */ }
    }

    var store = load()
    var online = false
    var opened = false
    var closedState = false
    var blocked = false
    var lastActivity = 0
    var timer = null
    var socket = null
    var live = false
    var retries = 0
    var unread = 0
    var shown = {}

    var style = el('style')
    style.textContent = css
    document.head.appendChild(style)

    var button = el('button', { type: 'button', class: 'ac-button', 'aria-haspopup': 'dialog', 'aria-expanded': 'false' })
    button.innerHTML = icon('chat') + '<span></span><span class="ac-badge" hidden></span><span class="ac-sr" data-unread></span>'
    button.children[1].textContent = config.button
    var badge = button.querySelector('.ac-badge')
    var unreadText = button.querySelector('[data-unread]')

    var titleId = 'atrium-chat-title'
    var panel = el('div', { class: 'ac-panel', role: 'dialog', 'aria-modal': 'false', 'aria-labelledby': titleId, hidden: '' })
    panel.innerHTML = ''
        + '<div class="ac-head"><h2 id="' + titleId + '"></h2>'
        + '<button type="button" data-menu aria-expanded="false">' + icon('menu') + '<span class="ac-sr"></span></button>'
        + '<button type="button" data-close>' + icon('close') + '<span class="ac-sr"></span></button></div>'
        + '<div class="ac-menu" hidden><button type="button" data-forget></button></div>'
        + '<div class="ac-state" data-state></div>'
        + '<div class="ac-log" data-log aria-live="polite" aria-relevant="additions"></div>'
        + '<form class="ac-form" novalidate>'
        + '<div class="ac-contact" hidden><p class="ac-note" data-purpose></p>'
        + '<label for="atrium-chat-name"></label><input id="atrium-chat-name" name="name" autocomplete="name" maxlength="100">'
        + '<label for="atrium-chat-contact"></label><input id="atrium-chat-contact" name="contact" autocomplete="email" maxlength="191">'
        + '<p class="ac-note" data-privacy></p></div>'
        + '<div class="ac-captcha" hidden></div>'
        + '<div class="ac-hp" aria-hidden="true"><input name="website" tabindex="-1" autocomplete="off"></div>'
        + '<p class="ac-error" data-error role="alert" hidden></p>'
        + '<div class="ac-row"><label class="ac-sr" for="atrium-chat-body"></label>'
        + '<textarea id="atrium-chat-body" name="body" rows="1" maxlength="' + (config.max || 4000) + '"></textarea>'
        + '<button type="submit" class="ac-send"></button></div>'
        + '</form>'

    var q = function (selector) { return panel.querySelector(selector) }
    var log = q('[data-log]')
    var form = q('form')
    var field = q('textarea')
    var send = q('.ac-send')
    var errorBox = q('[data-error]')
    var contactBox = q('.ac-contact')
    var captchaBox = q('.ac-captcha')
    var menu = q('.ac-menu')

    q('h2').textContent = t.title
    q('[data-menu] .ac-sr').textContent = t.menu
    q('[data-close] .ac-sr').textContent = t.close
    q('[data-forget]').textContent = t.forget
    q('[data-purpose]').textContent = t.contact_purpose
    q('[data-privacy]').textContent = config.privacy || ''
    q('label[for="atrium-chat-name"]').textContent = t.name
    q('label[for="atrium-chat-contact"]').textContent = t.contact
    q('label[for="atrium-chat-body"]').textContent = t.placeholder
    field.setAttribute('placeholder', t.placeholder)
    send.textContent = t.send

    root.appendChild(panel)
    root.appendChild(button)

    function headers(json) {
        var h = { Accept: 'application/json' }
        if (json) h['Content-Type'] = 'application/json'
        if (store.token) h['X-Atrium-Chat'] = store.token
        return h
    }

    function url(path) {
        return config.endpoint.replace(/\/$/, '') + path
    }

    function setState(name, text) {
        q('[data-state]').innerHTML = icon(name) + '<span></span>'
        q('[data-state] span').textContent = text
        q('[data-state]').setAttribute('data-kind', name)
    }

    function renderState() {
        if (blocked) return setState('error', t.blocked)
        if (closedState) return setState('closed', t.closed)
        if (online) return setState('online', t.online)
        setState('offline', config.offline)
    }

    function needsContact() {
        return !store.conversation && (config.ask === 'always' || (config.ask === 'offline' && !online))
    }

    function linkify(node, text) {
        var parts = String(text).split(/(https?:\/\/[^\s<>"]+)/g)
        parts.forEach(function (part, index) {
            if (index % 2) {
                var a = el('a', { href: part, target: '_blank', rel: 'noopener nofollow ugc' })
                a.textContent = part
                node.appendChild(a)
            } else if (part) {
                node.appendChild(document.createTextNode(part))
            }
        })
    }

    function add(message) {
        if (shown[message.id]) return
        shown[message.id] = true
        var node = el('div', { class: 'ac-msg ac-' + message.author, 'data-id': message.id })
        if (message.author !== 'system') {
            var who = el('small')
            who.textContent = message.author === 'visitor' ? t.you : (message.name || t.operator)
            node.appendChild(who)
        }
        linkify(node, message.body)
        log.appendChild(node)
        log.scrollTop = log.scrollHeight
        if (message.id > (store.last || 0)) store.last = message.id
        if (!opened && message.author !== 'visitor' && message.id > (store.seen || 0)) unread++
        if (opened) store.seen = store.last
        showUnread()
    }

    function greet() {
        log.innerHTML = ''
        shown = {}
        var hello = el('div', { class: 'ac-msg ac-operator' })
        linkify(hello, config.greeting)
        log.appendChild(hello)
    }

    function showUnread() {
        badge.hidden = unread === 0
        badge.textContent = unread
        unreadText.textContent = unread ? (t.unread || '').replace(':count', unread) : ''
    }

    function error(text) {
        errorBox.hidden = !text
        errorBox.innerHTML = text ? icon('error') + '<span></span>' : ''
        if (text) errorBox.lastChild.textContent = text
    }

    function reset() {
        hangUp()
        store = {}
        save()
        closedState = false
        greet()
        prepare()
    }

    function apply(data) {
        if (data.state) {
            online = data.state.online
            closedState = data.state.status === 'closed'
            blocked = data.state.blocked
            renderState()
        }
        ;(data.messages || []).forEach(add)
        save()
    }

    function delay() {
        if (live) return 60000
        if (document.hidden) return null
        var quiet = Date.now() - lastActivity
        if (opened && quiet < 60000) return 3000
        return quiet < 300000 ? 15000 : 60000
    }

    function schedule() {
        clearTimeout(timer)
        var wait = delay()
        if (store.conversation && wait) timer = setTimeout(poll, wait)
    }

    function poll() {
        if (!store.conversation) return
        fetch(url('/' + store.conversation + '/messages?after=' + (store.last || 0)), { headers: headers() })
            .then(function (response) {
                if (response.status === 404) { reset(); return null }
                return response.status === 200 ? response.json() : null
            })
            .then(function (data) {
                if (data && data.messages && data.messages.length) lastActivity = Date.now()
                if (data) apply(data)
            })
            .catch(function () { /* the next poll tries again */ })
            .then(schedule)
    }

    // The Pusher protocol, as Reverb speaks it too: the server gives the
    // socket an id, the site signs the conversation's channel for it, and
    // each event on the channel means "poll now".
    function connect() {
        if (!config.socket || !store.conversation || socket || !window.WebSocket) return
        var ws = socket = new WebSocket(config.socket)
        var say = function (event, data) { ws.send(JSON.stringify({ event: event, data: data })) }
        ws.onmessage = function (frame) {
            var message
            try { message = JSON.parse(frame.data) } catch (e) { return }
            if (message.event === 'pusher:connection_established') {
                fetch(url('/' + store.conversation + '/socket'), { method: 'POST', headers: headers(true), body: JSON.stringify({ socket_id: JSON.parse(message.data).socket_id }) })
                    .then(function (response) { return response.ok ? response.json() : Promise.reject(response) })
                    .then(function (auth) { say('pusher:subscribe', { channel: auth.channel, auth: auth.auth }) })
                    .catch(function () { ws.close() })
            } else if (message.event === 'pusher_internal:subscription_succeeded') {
                live = true
                retries = 0
                schedule()
            } else if (message.event === 'pusher:ping') {
                say('pusher:pong', {})
            } else if (message.event === 'message') {
                poll()
            }
        }
        ws.onclose = function () {
            if (socket !== ws) return
            socket = null
            live = false
            schedule()
            setTimeout(connect, Math.min(60000, 2000 * Math.pow(2, retries++)))
        }
    }

    function hangUp() {
        var ws = socket
        socket = null
        live = false
        if (ws) ws.close()
    }

    // The captcha's HTML may carry scripts (reCAPTCHA): innerHTML does not
    // run them, so they are put in again as new elements.
    function captcha(html) {
        captchaBox.innerHTML = html || ''
        captchaBox.hidden = !html
        Array.prototype.forEach.call(captchaBox.querySelectorAll('script'), function (old) {
            var script = el('script')
            for (var i = 0; i < old.attributes.length; i++) script.setAttribute(old.attributes[i].name, old.attributes[i].value)
            script.text = old.text
            old.parentNode.replaceChild(script, old)
        })
    }

    function prepare() {
        contactBox.hidden = !needsContact()
        if (store.conversation) return captcha('')
        fetch(url('/open'), { headers: headers() })
            .then(function (response) { return response.ok ? response.json() : null })
            .then(function (data) {
                if (!data) return
                online = data.online
                renderState()
                contactBox.hidden = !needsContact()
                captcha(data.captcha)
            })
            .catch(function () { /* stays as it was */ })
    }

    function open() {
        opened = true
        panel.hidden = false
        button.hidden = true
        button.setAttribute('aria-expanded', 'true')
        unread = 0
        store.seen = store.last
        save()
        showUnread()
        renderState()
        prepare()
        lastActivity = Date.now()
        if (store.conversation) poll()
        field.focus()
    }

    function close() {
        opened = false
        panel.hidden = true
        button.hidden = false
        button.setAttribute('aria-expanded', 'false')
        menu.hidden = true
        button.focus()
        schedule()
    }

    function payload() {
        var data = {}
        Array.prototype.forEach.call(form.elements, function (input) {
            if (input.name && input.type !== 'submit') data[input.name] = input.value
        })
        return data
    }

    function submit(event) {
        event.preventDefault()
        var body = field.value.trim()
        if (!body) return field.focus()
        if (blocked) return error(t.blocked)
        if (closedState) reset()
        var first = !store.conversation
        var data = first ? payload() : { body: body }
        data.body = body
        if (first) {
            data.locale = config.locale
            data.page = location.href
        }
        send.disabled = true
        send.textContent = t.sending
        error('')
        fetch(first ? url('') : url('/' + store.conversation + '/messages'), { method: 'POST', headers: headers(true), body: JSON.stringify(data) })
            .then(function (response) {
                return response.json().catch(function () { return {} }).then(function (json) { return { status: response.status, json: json } })
            })
            .then(function (result) {
                if (result.status === 201) {
                    field.value = ''
                    if (first) {
                        store.conversation = result.json.conversation
                        store.token = result.json.token
                        contactBox.hidden = true
                        captcha('')
                        connect()
                    }
                    if (result.json.message) result.json.messages = [result.json.message]
                    lastActivity = Date.now()
                    apply(result.json)
                    schedule()
                    return
                }
                if (result.status === 409 && !first) {
                    closedState = true
                    renderState()
                    return error(t.closed_notice)
                }
                var errors = result.json.errors || {}
                var firstError = Object.keys(errors)[0]
                error(firstError ? errors[firstError][0] : (result.json.message || t.failed))
                if (first && errors.captcha) prepare()
            })
            .catch(function () { error(t.failed) })
            .then(function () {
                send.disabled = false
                send.textContent = t.send
            })
    }

    function forget() {
        if (!window.confirm(t.forget_confirm)) return
        var done = function () { reset(); menu.hidden = true; field.focus() }
        if (!store.conversation) return done()
        fetch(url('/' + store.conversation), { method: 'DELETE', headers: headers() }).then(done, done)
    }

    button.addEventListener('click', open)
    q('[data-close]').addEventListener('click', close)
    q('[data-menu]').addEventListener('click', function () {
        menu.hidden = !menu.hidden
        q('[data-menu]').setAttribute('aria-expanded', String(!menu.hidden))
    })
    q('[data-forget]').addEventListener('click', forget)
    form.addEventListener('submit', submit)
    field.addEventListener('keydown', function (event) {
        if (event.key === 'Enter' && !event.shiftKey) submit(event)
    })

    // A dialog: Escape closes it and Tab stays inside.
    panel.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') return close()
        if (event.key !== 'Tab') return
        var items = Array.prototype.filter.call(panel.querySelectorAll('button,input,textarea,a[href],select'), function (item) {
            return item.offsetParent !== null && item.tabIndex >= 0
        })
        if (!items.length) return
        var firstItem = items[0]
        var lastItem = items[items.length - 1]
        if (event.shiftKey && document.activeElement === firstItem) { event.preventDefault(); lastItem.focus() }
        else if (!event.shiftKey && document.activeElement === lastItem) { event.preventDefault(); firstItem.focus() }
    })

    document.addEventListener('visibilitychange', function () {
        if (!document.hidden) poll()
        else clearTimeout(timer)
    })

    greet()
    renderState()
    if (store.conversation) {
        store.last = 0
        poll()
        connect()
    }
})()
