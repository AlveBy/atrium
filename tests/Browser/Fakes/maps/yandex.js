/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

/*
 * A stand-in for the Yandex Maps JavaScript API 2.1, for the browser tests:
 * the part of it the maps use, drawn with plain elements. A degree is a
 * thousand pixels from the centre. A click on the map places what the click
 * says; a placemark is a button, and a "fake-drag" event moves it as a mouse
 * would. Nothing leaves the machine.
 */
(() => {
    const query = new URL(document.currentScript.src).searchParams;
    const asked = { key: query.get('apikey'), lang: query.get('lang') };

    class Events {
        constructor() {
            this.handlers = {};
        }

        add(name, handler) {
            (this.handlers[name] ??= []).push(handler);
        }

        fire(name, values = {}) {
            (this.handlers[name] ?? []).forEach((handler) => handler({ get: (key) => values[key] }));
        }
    }

    class Collection {
        constructor() {
            this.objects = [];
            this.map = null;
        }

        add(object) {
            this.objects.push(object);
            this.map?.render();
        }

        removeAll() {
            this.objects = [];
            this.map?.render();
        }
    }

    class Placemark {
        constructor(coordinates, properties = {}, options = {}) {
            this.coordinates = coordinates;
            this.properties = properties;
            this.options = options;
            this.events = new Events();
            this.geometry = { getCoordinates: () => this.coordinates };
        }

        element() {
            const button = document.createElement('button');
            button.type = 'button';
            button.className = 'fake-placemark';
            button.dataset.preset = this.options.preset;
            button.dataset.at = this.coordinates.join(',');
            button.title = this.properties.hintContent ?? '';
            button.textContent = '●';
            button.addEventListener('click', (event) => {
                event.stopPropagation();

                if (!this.properties.balloonContent) {
                    return;
                }

                button.parentNode.querySelector('.fake-balloon')?.remove();
                const balloon = document.createElement('div');
                balloon.className = 'fake-balloon';
                balloon.innerHTML = this.properties.balloonContent;
                balloon.addEventListener('click', (inner) => inner.stopPropagation());
                button.after(balloon);
            });
            button.addEventListener('fake-drag', (event) => {
                this.coordinates = event.detail;
                this.events.fire('dragend');
            });

            return button;
        }
    }

    class Polygon {
        constructor(contours) {
            this.corners = contours[0];
        }

        element() {
            const area = document.createElement('div');
            area.className = 'fake-polygon';
            area.dataset.corners = this.corners.length;

            return area;
        }
    }

    class Map {
        constructor(element, state) {
            this.center = state.center;
            this.zoom = state.zoom;
            this.collections = [];
            this.events = new Events();
            this.surface = document.createElement('div');
            this.surface.className = 'fake-yandex';
            this.surface.style.cssText = 'width:100%;height:100%;overflow:auto;background:#e5e7eb;color:#1f2937';
            Object.assign(this.surface.dataset, asked, { scrollZoom: 'on' });
            this.surface.addEventListener('click', (event) => {
                const box = this.surface.getBoundingClientRect();
                this.events.fire('click', {
                    coords: [
                        this.center[0] - (event.clientY - box.top - box.height / 2) / 1000,
                        this.center[1] + (event.clientX - box.left - box.width / 2) / 1000,
                    ],
                });
            });
            element.append(this.surface);
            this.behaviors = { disable: () => { this.surface.dataset.scrollZoom = 'off'; } };
            this.geoObjects = {
                add: (collection) => {
                    collection.map = this;
                    this.collections.push(collection);
                },
            };
            this.container = { fitToViewport: () => {} };
            this.render();
        }

        render() {
            this.surface.dataset.center = this.center.join(',');
            this.surface.dataset.zoom = this.zoom;
            this.surface.replaceChildren(...this.collections.flatMap((collection) => collection.objects.map((object) => object.element())));
        }

        setCenter(center, zoom) {
            this.center = center;
            this.zoom = zoom ?? this.zoom;
            this.render();
        }

        getZoom() {
            return this.zoom;
        }

        getBounds() {
            return [[this.center[0] - 0.2, this.center[1] - 0.4], [this.center[0] + 0.2, this.center[1] + 0.4]];
        }

        setBounds([[south, west], [north, east]]) {
            this.setCenter([(south + north) / 2, (west + east) / 2], 11);

            return Promise.resolve();
        }

        destroy() {
            this.surface.remove();
        }
    }

    window.ymaps = {
        ready: (resolve) => setTimeout(resolve),
        Map,
        Placemark,
        Polygon,
        GeoObjectCollection: Collection,
        async geocode(text) {
            const found = [{ geometry: { getCoordinates: () => [53.9023, 27.5619] }, getAddressLine: () => `Yandex found: ${text}` }];

            return { geoObjects: { each: (handler) => found.forEach(handler) } };
        },
    };
})();
