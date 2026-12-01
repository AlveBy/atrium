<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

return [
    'modules' => [
        'albums' => 'Albümler',
    ],
    'create' => 'Albüm ekle',
    'tabs' => [
        'items' => 'Fotoğraflar ve videolar',
    ],
    'fields' => [
        'name' => 'Ad',
        'cover' => 'Kapak',
        'description' => 'Açıklama',
        'items' => 'Fotoğraflar ve videolar',
        'items_count' => 'Öğeler',
    ],
    'hints' => [
        'cover' => 'Kapak yoksa albümün ilk görseli gösterilir.',
    ],
    'block' => [
        'album' => 'Albüm',
        'hint' => 'Bir albümün fotoğraflarını ve videolarını gösterir. Aşağıdaki görselleri göstermek için boş bırakın.',
    ],
    'site' => [
        'title' => 'Galeri',
        'count' => 'Fotoğraf ve video: :count',
        'video' => 'Video',
        'viewer' => 'Fotoğraf ve video görüntüleyici',
        'close' => 'Kapat',
        'previous' => 'Önceki',
        'next' => 'Sonraki',
        'photo_alt' => ':album — fotoğraf :number',
        'video_alt' => ':album — video :number',
    ],
    'errors' => [
        'item' => ':number. öğe: veriler okunamıyor.',
        'image' => ':number. öğe: görsel adresi geçersiz.',
        'video_url' => ':number. öğe: YouTube, VK Video veya Rutube video bağlantısı gerekli.',
        'video_file' => ':number. öğe: mp4 veya webm video dosyası gerekli.',
        'two_videos' => ':number. öğe: video bağlantısı veya video dosyası verin, ikisini birden değil.',
        'empty' => ':number. öğe: görsel, video bağlantısı veya video dosyası ekleyin.',
        'caption' => ':number. öğe: açıklama her dilde en fazla 1000 karakterlik bir metindir.',
    ],
    'items' => [
        'add_photos' => 'Fotoğraf ekle',
        'add_video_file' => 'Video yükle',
        'link_label' => 'Video bağlantısı (YouTube, VK Video, Rutube)',
        'add_link' => 'Bağlantıyı ekle',
        'drop_hint' => 'Fotoğraf ve videoları buraya bırakın. Sırayı değiştirmek için bir görseli sürükleyin.',
        'empty' => 'Henüz fotoğraf veya video yok.',
        'photo' => 'Fotoğraf',
        'video_link' => 'Bağlantılı video',
        'video_file' => 'Video dosyası',
        'caption' => 'Açıklama',
        'preview_upload' => 'Önizleme yükle',
        'preview_replace' => 'Önizlemeyi değiştir',
        'preview_remove' => 'Önizlemeyi kaldır',
        'preview_pending' => 'Önizleme kaydettikten sonra alınır',
        'no_preview' => 'Önizleme yok',
        'up' => 'Öne al',
        'down' => 'Arkaya al',
        'remove' => 'Kaldır',
        'count' => 'Eklenen: :count / :max',
        'uploading' => 'Yükleniyor: :done / :total',
        'upload_failed' => '":name" dosyası yüklenemedi.',
        'too_big' => '":name" dosyası :max MB’tan büyük.',
        'limit' => 'Bir albümde en fazla :max fotoğraf ve video olabilir.',
    ],
];
