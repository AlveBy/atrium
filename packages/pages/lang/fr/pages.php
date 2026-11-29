<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

// Machine-translated from English; needs review by a native speaker.
return [
    'module' => 'Pages',
    'create' => 'Ajouter une page',
    'root' => 'Niveau supérieur',
    'actions' => [
        'subpage' => 'Sous-page',
        'show' => 'Afficher',
        'hide' => 'Masquer',
        'shown' => ':count page est affichée sur le site.|:count pages sont affichées sur le site.',
        'hidden' => ':count page est masquée sur le site.|:count pages sont masquées sur le site.',
    ],
    'fields' => [
        'name' => 'Nom',
        'code' => 'Adresse',
        'parent' => 'Page parente',
        'template' => 'Modèle',
        'content' => 'Texte',
        'layout' => 'Sections et blocs',
        'updated_at' => 'Modifiée',
        'preview' => 'Dans la recherche et lors d’un partage',
        'old_addresses' => 'Anciennes adresses',
        'menu_places' => 'Place dans les menus',
    ],
    'tabs' => [
        'menus' => 'Menus',
    ],
    'hints' => [
        'code' => 'La dernière partie de l\'adresse de la page. Les pages d\'un même parent doivent en avoir des différentes.',
        'layout' => 'Une page avec des sections est affichée à partir d\'elles et non du texte. Supprimez toutes les sections pour afficher de nouveau le texte. Un modèle de page d’atterrissage a son propre titre : choisissez pour lui le modèle de page « Pleine largeur, sans titre ».',
        'old_addresses' => 'Les visiteurs et les moteurs de recherche sont envoyés de ces adresses vers cette page. Quand une page publiée change d’adresse, l’ancienne s’ajoute ici toute seule.',
        'menu_places' => 'Où les visiteurs trouvent un lien vers cette page. Enregistré avec la page.',
    ],
    'addresses' => [
        'errors' => [
            'source' => 'Saisissez l’ancienne adresse, par exemple /ancienne-page.',
            'status' => 'Choisissez le type de redirection : 301, 302, 307 ou 308.',
            'home' => 'La page d’accueil ne peut pas être redirigée d’ici.',
            'own' => ':source est l’adresse de cette page.',
            'page' => 'Une autre page s’ouvre à :source.',
            'taken' => ':source redirige déjà vers :target. Modifiez cela dans SEO → Redirections.',
            'loop' => 'La redirection tournerait en boucle : :chain.',
        ],
    ],
    'templates' => [
        'default' => 'Page',
        'children' => 'Page avec ses sous-pages',
        'landing' => 'Pleine largeur, sans titre',
    ],
    'errors' => [
        'code_taken' => 'Une autre page du même parent a déjà cette adresse.',
    ],
];
