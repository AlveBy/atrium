<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

// Machine-translated from en/builder.php.
return [
    'types' => [
        'text' => 'Мәтін',
        'picture' => 'Сурет',
        'gallery' => 'Галерея',
        'button' => 'Түйме',
        'map' => 'Карта',
        'list' => 'Тізім',
        'card' => 'Карточка',
        'filter' => 'Сүзгі',
    ],
    'fields' => [
        'html' => 'Мәтін',
        'image' => 'Сурет',
        'alt' => 'Экраннан оқу бағдарламаларына арналған сипаттама',
        'caption' => 'Қолтаңба',
        'link' => 'Сілтеме',
        'images' => 'Суреттер',
        'label' => 'Түймедегі жазу',
        'style' => 'Түрі',
        'new_tab' => 'Жаңа қойындыда ашу',
        'point' => 'Орын (ендік, бойлық)',
        'zoom' => 'Масштаб',
        'address' => 'Мекенжай',
    ],
    'styles' => [
        'primary' => 'Толтырылған',
        'secondary' => 'Жиектелген',
    ],
    'image' => 'Сурет :number',
    'map' => [
        'invalid_point' => 'Орынды ендік пен бойлық түрінде жазыңыз, мысалы 48.8584, 2.2945.',
        'open' => 'Картаны ашу',
        'title' => 'Карта',
    ],
    'data' => [
        'source' => 'Модуль',
        'record' => 'Жазба',
        'per_page' => 'Беттегі жазбалар саны',
        'pages' => 'Беттерге бөлу',
        'filtered' => 'Осы беттегі сүзгі блогын ескеру',
        'sort' => 'Сұрыптау өрісі',
        'module_order' => 'Модульдің реті',
        'title' => 'Атауы',
        'direction' => 'Бағыты',
        'asc' => 'Өсу ретімен',
        'desc' => 'Кему ретімен',
        'show' => 'Карточкада көрсету',
        'picture' => 'Сурет',
        'date' => 'Күні',
        'text' => 'Аңдатпа',
        'only' => 'Тек мыналарды көрсету',
        'from' => ':field: бастап',
        'to' => ':field: дейін',
        'yes' => 'Иә',
        'no' => 'Жоқ',
        'any' => 'Бәрібір',
        'facets' => 'Сүзу өрістері',
        'empty' => 'Мұнда әзірге ештеңе жоқ.',
        'nothing_found' => 'Сүзгі бойынша ештеңе табылмады.',
        'apply' => 'Қолдану',
        'reset' => 'Тастау',
        'range_from' => 'Бастап',
        'range_to' => 'Дейін',
    ],
    'condition' => [
        'group' => 'Көрсету',
        'label' => 'Тек мына жағдайда көрсету',
        'hint' => '«Иә» немесе «жоқ» деген жауап беретін формула, мысалы Language = "kk" немесе PARAM("promo") = "1". Өріс бос болса, блок әрқашан көрсетіледі. Бұл қорғаныс емес: құпияларды бұлай жасырмаңыз.',
        'problem' => ':label: :message',
        'broken' => 'Келушілер бұл блокты көрмейді: оның шартында қате бар.',
    ],
];
