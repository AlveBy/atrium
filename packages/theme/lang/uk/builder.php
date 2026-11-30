<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

// Machine-translated from en/builder.php.
return [
    'types' => [
        'text' => 'Текст',
        'picture' => 'Зображення',
        'gallery' => 'Галерея',
        'button' => 'Кнопка',
        'map' => 'Карта',
        'list' => 'Список',
        'card' => 'Картка',
        'filter' => 'Фільтр',
    ],
    'fields' => [
        'html' => 'Текст',
        'image' => 'Зображення',
        'alt' => 'Опис для програм читання з екрана',
        'caption' => 'Підпис',
        'link' => 'Посилання',
        'images' => 'Зображення',
        'label' => 'Напис на кнопці',
        'style' => 'Вигляд',
        'new_tab' => 'Відкривати в новій вкладці',
        'point' => 'Місце (широта, довгота)',
        'zoom' => 'Масштаб',
        'address' => 'Адреса',
    ],
    'styles' => [
        'primary' => 'Із заливкою',
        'secondary' => 'З контуром',
    ],
    'image' => 'Зображення :number',
    'map' => [
        'invalid_point' => 'Напишіть місце як широту і довготу, наприклад 48.8584, 2.2945.',
        'open' => 'Відкрити карту',
        'title' => 'Карта',
    ],
    'data' => [
        'source' => 'Модуль',
        'record' => 'Запис',
        'per_page' => 'Записів на сторінці',
        'pages' => 'Ділити на сторінки',
        'filtered' => 'Враховувати блок фільтра на цій сторінці',
        'sort' => 'Сортувати за',
        'module_order' => 'Порядок модуля',
        'title' => 'Назва',
        'direction' => 'Напрямок',
        'asc' => 'За зростанням',
        'desc' => 'За спаданням',
        'show' => 'Показувати в картці',
        'picture' => 'Зображення',
        'date' => 'Дата',
        'text' => 'Анонс',
        'only' => 'Показувати лише',
        'from' => ':field: від',
        'to' => ':field: до',
        'yes' => 'Так',
        'no' => 'Ні',
        'any' => 'Неважливо',
        'facets' => 'Фільтрувати за',
        'empty' => 'Тут поки нічого немає.',
        'nothing_found' => 'За фільтром нічого не знайдено.',
        'apply' => 'Застосувати',
        'reset' => 'Скинути',
        'range_from' => 'Від',
        'range_to' => 'До',
    ],
    'condition' => [
        'group' => 'Показ',
        'label' => 'Показувати лише коли',
        'hint' => 'Формула з відповіддю «так» або «ні», наприклад Language = "uk" або PARAM("promo") = "1". Якщо поле порожнє, блок показується завжди. Це не захист: секрети так не ховають.',
        'problem' => ':label: :message',
        'broken' => 'Відвідувачі не бачать цей блок: в його умові помилка.',
    ],
];
