/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

/*
 * The viewer of the gallery, without dependencies.
 *
 * Every tile is a link (to the picture, the video file, the video's page on
 * its service), so a gallery works without this script. With it, a click
 * opens a modal <dialog>: arrows, Home and End and a swipe go through the
 * album, Esc closes it, and the focus comes back to the tile. The frame of a
 * linked video is made only when it is looked at: until then the page asks
 * nothing of the video service.
 */
(function () {
    'use strict';

    // A page may carry this script twice: of its own and of a builder block.
    if (window.atriumGallery) {
        return;
    }

    window.atriumGallery = true;

    var dialog = null;
    var tiles = [];
    var index = 0;
    var opener = null;

    function part(name) {
        return dialog.querySelector('[data-part="' + name + '"]');
    }

    function build() {
        dialog = document.getElementById('atrium-gallery-viewer').content.firstElementChild.cloneNode(true);
        document.body.appendChild(dialog);

        dialog.addEventListener('click', function (event) {
            var button = event.target.closest('[data-action]');
            var action = button ? button.dataset.action : null;

            // The empty space around the picture closes, as a backdrop does.
            if (action === 'close' || event.target === dialog || event.target === part('stage')) {
                dialog.close();
            } else if (action) {
                go(action === 'next' ? 1 : -1);
            }
        });

        dialog.addEventListener('keydown', function (event) {
            // The keys of a video's own controls are the player's.
            if (event.target instanceof HTMLVideoElement) {
                return;
            }

            if (event.key === 'ArrowLeft' || event.key === 'ArrowRight') {
                go((event.key === 'ArrowRight') === (document.documentElement.dir !== 'rtl') ? 1 : -1);
            } else if (event.key === 'Home' || event.key === 'End') {
                show(event.key === 'Home' ? 0 : tiles.length - 1);
            } else {
                return;
            }

            event.preventDefault();
        });

        dialog.addEventListener('close', function () {
            // Removing the player stops it.
            part('stage').replaceChildren();
            document.documentElement.classList.remove('atrium-viewer-open');
            opener.focus();
        });

        swipe(part('stage'));
    }

    function swipe(stage) {
        var start = null;

        stage.addEventListener('pointerdown', function (event) {
            start = event.pointerType === 'mouse' ? null : { x: event.clientX, y: event.clientY };
        });

        stage.addEventListener('pointercancel', function () {
            start = null;
        });

        stage.addEventListener('pointerup', function (event) {
            if (start === null) {
                return;
            }

            var x = event.clientX - start.x;
            var y = event.clientY - start.y;

            start = null;

            if (Math.abs(x) > 50 && Math.abs(x) > Math.abs(y) * 1.5) {
                go((x < 0) === (document.documentElement.dir !== 'rtl') ? 1 : -1);
            }
        });
    }

    function go(step) {
        if (tiles.length > 1) {
            show((index + step + tiles.length) % tiles.length);
        }
    }

    function content(link) {
        var data = link.dataset;
        var node;

        if (data.kind === 'embed') {
            node = document.createElement('iframe');
            node.src = data.embed;
            node.title = data.alt;
            node.allow = 'autoplay; fullscreen; picture-in-picture; encrypted-media';
            node.allowFullscreen = true;
            node.referrerPolicy = 'strict-origin-when-cross-origin';
        } else if (data.kind === 'video') {
            node = document.createElement('video');
            node.src = data.video;
            node.controls = true;
            node.autoplay = true;
            node.playsInline = true;
            node.setAttribute('aria-label', data.alt);

            if (data.poster) {
                node.poster = data.poster;
            }
        } else {
            node = document.createElement('img');

            if (data.srcset) {
                node.sizes = '100vw';
                node.srcset = data.srcset;
            }

            node.src = link.href;
            node.alt = data.alt;
            node.draggable = false;
        }

        return node;
    }

    function show(next) {
        var link = tiles[next];

        index = next;
        part('stage').replaceChildren(content(link));
        part('caption').textContent = link.dataset.caption || '';
        part('counter').textContent = tiles.length > 1 ? (next + 1) + ' / ' + tiles.length : '';

        // The neighbouring photos load while this one is looked at.
        [1, -1].forEach(function (step) {
            var near = tiles[(next + step + tiles.length) % tiles.length];

            if (near !== link && near.dataset.kind === 'photo') {
                var image = new Image();

                image.sizes = '100vw';
                image.srcset = near.dataset.srcset || '';
                image.src = near.href;
            }
        });
    }

    function open(link) {
        if (!dialog) {
            build();
        }

        tiles = Array.prototype.slice.call(link.closest('[data-atrium-gallery]').querySelectorAll('a[data-kind]'));
        opener = link;
        dialog.dataset.single = tiles.length < 2;
        show(tiles.indexOf(link));
        document.documentElement.classList.add('atrium-viewer-open');
        dialog.showModal();
        dialog.querySelector('[data-action="close"]').focus();
    }

    document.addEventListener('click', function (event) {
        var link = event.target.closest('[data-atrium-gallery] a[data-kind]');

        // A new tab, a download or a browser without <dialog>: the plain link.
        if (!link || event.button !== 0 || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey
            || typeof HTMLDialogElement !== 'function') {
            return;
        }

        event.preventDefault();
        open(link);
    });
})();
