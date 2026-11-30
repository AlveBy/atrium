<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

return [
    'types' => [
        'text' => 'Текст',
        'picture' => 'Картинка',
        'gallery' => 'Галерея',
        'button' => 'Кнопка',
        'map' => 'Карта',
        'list' => 'Список',
        'card' => 'Карточка',
        'filter' => 'Фильтр',
    ],
    'fields' => [
        'html' => 'Текст',
        'image' => 'Картинка',
        'alt' => 'Описание для программ чтения с экрана',
        'caption' => 'Подпись',
        'link' => 'Ссылка',
        'images' => 'Картинки',
        'label' => 'Надпись на кнопке',
        'style' => 'Вид',
        'new_tab' => 'Открывать в новой вкладке',
        'point' => 'Место (широта, долгота)',
        'zoom' => 'Масштаб',
        'address' => 'Адрес',
    ],
    'styles' => [
        'primary' => 'С заливкой',
        'secondary' => 'С контуром',
    ],
    'image' => 'Картинка :number',
    'map' => [
        'invalid_point' => 'Напишите место как широту и долготу, например 48.8584, 2.2945.',
        'open' => 'Открыть карту',
        'title' => 'Карта',
    ],
    'data' => [
        'source' => 'Модуль',
        'record' => 'Запись',
        'per_page' => 'Записей на странице',
        'pages' => 'Делить на страницы',
        'filtered' => 'Учитывать блок фильтра на этой странице',
        'sort' => 'Сортировать по',
        'module_order' => 'Порядок модуля',
        'title' => 'Название',
        'direction' => 'Направление',
        'asc' => 'По возрастанию',
        'desc' => 'По убыванию',
        'show' => 'Показывать в карточке',
        'picture' => 'Картинка',
        'date' => 'Дата',
        'text' => 'Анонс',
        'only' => 'Показывать только',
        'from' => ':field: от',
        'to' => ':field: до',
        'yes' => 'Да',
        'no' => 'Нет',
        'any' => 'Не важно',
        'facets' => 'Фильтровать по',
        'empty' => 'Здесь пока ничего нет.',
        'nothing_found' => 'По фильтру ничего не найдено.',
        'apply' => 'Применить',
        'reset' => 'Сбросить',
        'range_from' => 'От',
        'range_to' => 'До',
    ],
];
