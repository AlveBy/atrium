<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

// Machine-translated from English; needs review by a native speaker.

/*
 * The built-in help of the forms' pages (see docs/module-help.md).
 */
return [
    'guide' => 'https://atrium.alve-soft.com/docs/forms',

    'groups' => [
        'forms' => 'Les formulaires que les visiteurs remplissent sur le site, et ce qu’ils envoient.',
    ],

    'pages' => [
        'forms' => [
            'summary' => 'Les formulaires du site : leurs champs, les adresses qui reçoivent les envois et un module dans lequel ils peuvent écrire.',
            'about' => 'Un formulaire se construit ici une fois et se place sur n’importe quelle page grâce à son code. Ce que les visiteurs envoient par ce formulaire est conservé dans « Envois » et expédié par e-mail aux adresses de « Envoyer les envois à ». Avec « Écrire aussi dans un module », chaque envoi devient aussi un enregistrement non publié de ce module.',
            'steps' => [
                'Cliquez sur « Ajouter un élément » et donnez au formulaire un nom et un code, comme contact.',
                'Ajoutez des champs dans « Champs » : choisissez un type, puis son libellé et s’il est obligatoire.',
                'Remplissez « Envoyer les envois à » avec les adresses qui doivent recevoir chaque envoi.',
                'Placez le formulaire sur une page : avec « Insérer un formulaire ou un fragment » dans l’éditeur de texte, ou avec l’extrait de code sous « Sur le site ».',
            ],
            'empty' => 'Les formulaires que vous créez apparaissent ici. Un formulaire s’affiche sur le site dès qu’il est placé sur une page.',
            'related' => ['form_submissions', 'pages'],
        ],
        'form_submissions' => [
            'summary' => 'Ce que les visiteurs ont envoyé par les formulaires du site, les plus récents en premier. En lecture seule.',
            'about' => 'Un envoi conserve les champs avec leurs libellés tels qu’ils étaient au moment de l’envoi, la page d’où il vient, la langue, l’adresse IP et le navigateur. Quand le formulaire écrit dans un module, « Enregistrement » indique l’enregistrement créé, ou pourquoi il n’y en a pas.',
            'steps' => [
                'Ouvrez un envoi pour lire tout ce qui a été envoyé.',
                'Cherchez par le nom du formulaire pour voir les envois d’un seul formulaire.',
                'Pour recevoir les envois par e-mail, remplissez « Envoyer les envois à » dans le formulaire.',
            ],
            'empty' => 'Les envois apparaissent ici quand des visiteurs envoient un formulaire sur le site.',
            'related' => ['forms'],
        ],
    ],
];
