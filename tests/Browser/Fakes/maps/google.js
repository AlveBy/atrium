/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

/*
 * A stand-in for the Google Maps JavaScript API, for the browser tests: the
 * part of it the maps use, drawn with plain elements. A degree is a thousand
 * pixels from the centre. A marker is a button, and a "fake-drag" event moves
 * it as a mouse would. The key "refused-key" is turned down as Google does it.
 * Nothing leaves the machine.
 */
(() => {
    const query = new URL(document.currentScript.src).searchParams;
    const asked = { key: query.get('key'), lang: query.get('language') };
    const latLng = ({ lat, lng }) => ({ lat: () => lat, lng: () => lng });

    class Listened {
        constructor() {
            this.handlers = {};
        }

        addListener(name, handler) {
            (this.handlers[name] ??= []).push(handler);
        }

        fire(name, event = {}) {
            (this.handlers[name] ?? []).forEach((handler) => handler(event));
        }
    }

    class Map extends Listened {
        constructor(element, options) {
            super();
            this.center = options.center;
            this.zoom = options.zoom;
            this.surface = document.createElement('div');
            this.surface.className = 'fake-google';
            this.surface.style.cssText = 'width:100%;height:100%;overflow:auto;background:#e5e7eb;color:#1f2937';
            Object.assign(this.surface.dataset, asked, { scrollZoom: options.scrollwheel ? 'on' : 'off' });
            this.surface.addEventListener('click', (event) => {
                const box = this.surface.getBoundingClientRect();
                this.fire('click', {
                    latLng: latLng({
                        lat: this.center.lat - (event.clientY - box.top - box.height / 2) / 1000,
                        lng: this.center.lng + (event.clientX - box.left - box.width / 2) / 1000,
                    }),
                });
            });
            element.append(this.surface);
            this.show();

            if (asked.key === 'refused-key') {
                setTimeout(() => window.gm_authFailure());
            }
        }

        show() {
            this.surface.dataset.center = `${this.center.lat},${this.center.lng}`;
            this.surface.dataset.zoom = this.zoom;
        }

        setCenter(center) {
            this.center = center;
            this.show();
        }

        setZoom(zoom) {
            this.zoom = zoom;
            this.show();
        }

        getZoom() {
            return this.zoom;
        }

        getBounds() {
            return {
                contains: ({ lat, lng }) => Math.abs(lat - this.center.lat) <= 0.2 && Math.abs(lng - this.center.lng) <= 0.4,
            };
        }

        fitBounds(bounds) {
            const middle = (axis) => (Math.min(...bounds.places.map((at) => at[axis])) + Math.max(...bounds.places.map((at) => at[axis]))) / 2;
            this.setCenter({ lat: middle('lat'), lng: middle('lng') });
            this.setZoom(11);
            setTimeout(() => this.fire('idle'));
        }
    }

    /* A thing on the map, there until setMap(null). */
    class Placed extends Listened {
        constructor(map) {
            super();
            this.node = this.element();
            map.surface.append(this.node);
        }

        setMap() {
            this.node.remove();
        }
    }

    class Marker extends Placed {
        constructor(options) {
            super(options.map);
            this.node.dataset.at = `${options.position.lat},${options.position.lng}`;
            this.node.title = options.title ?? '';
            this.node.textContent = options.icon ? '□' : '●';
            this.node.classList.add(options.icon ? 'fake-corner' : 'fake-marker');
        }

        element() {
            const button = document.createElement('button');
            button.type = 'button';
            button.addEventListener('click', (event) => {
                event.stopPropagation();
                this.fire('click');
            });
            button.addEventListener('fake-drag', (event) => {
                this.fire('dragend', { latLng: latLng({ lat: event.detail[0], lng: event.detail[1] }) });
            });

            return button;
        }
    }

    class Polygon extends Placed {
        constructor(options) {
            super(options.map);
            this.node.className = 'fake-polygon';
            this.node.dataset.corners = options.paths.length;
        }

        element() {
            return document.createElement('div');
        }
    }

    class InfoWindow {
        setContent(content) {
            this.content = content;
        }

        open({ anchor }) {
            this.node?.remove();
            this.node = document.createElement('div');
            this.node.className = 'fake-balloon';
            this.node.append(this.content);
            this.node.addEventListener('click', (event) => event.stopPropagation());
            anchor.node.after(this.node);
        }
    }

    const maps = {
        importLibrary: async () => ({}),
        Map,
        Marker,
        Polygon,
        InfoWindow,
        SymbolPath: { CIRCLE: 0 },
        LatLngBounds: class {
            places = [];

            extend(place) {
                this.places.push(place);
            }
        },
        event: { addListenerOnce: (map, name, handler) => map.addListener(name, handler) },
        Geocoder: class {
            async geocode({ address }) {
                return {
                    results: [{ geometry: { location: latLng({ lat: 52.2297, lng: 21.0122 }) }, formatted_address: `Google found: ${address}` }],
                };
            }
        },
    };

    window.google = { maps };
    setTimeout(() => window[query.get('callback')]());
})();
