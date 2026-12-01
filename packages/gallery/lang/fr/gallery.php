<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

return [
    'modules' => [
        'albums' => 'Albums',
    ],
    'create' => 'Ajouter un album',
    'tabs' => [
        'items' => 'Photos et vidéos',
    ],
    'fields' => [
        'name' => 'Nom',
        'cover' => 'Couverture',
        'description' => 'Description',
        'items' => 'Photos et vidéos',
        'items_count' => 'Éléments',
    ],
    'hints' => [
        'cover' => 'Sans couverture, la première image de l’album est affichée.',
    ],
    'block' => [
        'album' => 'Album',
        'hint' => 'Affiche les photos et les vidéos d’un album. Laissez vide pour afficher les images ci-dessous.',
    ],
    'site' => [
        'title' => 'Galerie',
        'count' => 'Photos et vidéos : :count',
        'video' => 'Vidéo',
        'viewer' => 'Visionneuse de photos et vidéos',
        'close' => 'Fermer',
        'previous' => 'Précédent',
        'next' => 'Suivant',
        'photo_alt' => ':album — photo :number',
        'video_alt' => ':album — vidéo :number',
    ],
    'errors' => [
        'item' => 'Élément :number : les données sont illisibles.',
        'image' => 'Élément :number : l’adresse de l’image n’est pas valide.',
        'video_url' => 'Élément :number : un lien vers une vidéo YouTube, VK Video ou Rutube est attendu.',
        'video_file' => 'Élément :number : un fichier vidéo mp4 ou webm est attendu.',
        'two_videos' => 'Élément :number : indiquez un lien vidéo ou un fichier vidéo, pas les deux.',
        'empty' => 'Élément :number : ajoutez une image, un lien vidéo ou un fichier vidéo.',
        'caption' => 'Élément :number : la légende est un texte de 1000 caractères au plus dans chaque langue.',
    ],
    'items' => [
        'add_photos' => 'Ajouter des photos',
        'add_video_file' => 'Téléverser une vidéo',
        'link_label' => 'Lien vers une vidéo (YouTube, VK Video, Rutube)',
        'add_link' => 'Ajouter le lien',
        'drop_hint' => 'Déposez ici des photos et des vidéos. Faites glisser une image pour changer l’ordre.',
        'empty' => 'Il n’y a pas encore de photos ni de vidéos.',
        'photo' => 'Photo',
        'video_link' => 'Vidéo par lien',
        'video_file' => 'Fichier vidéo',
        'caption' => 'Légende',
        'preview_upload' => 'Téléverser un aperçu',
        'preview_replace' => 'Remplacer l’aperçu',
        'preview_remove' => 'Retirer l’aperçu',
        'preview_pending' => 'L’aperçu est récupéré après l’enregistrement',
        'no_preview' => 'Pas d’aperçu',
        'up' => 'Avancer',
        'down' => 'Reculer',
        'remove' => 'Retirer',
        'count' => 'Ajoutés : :count sur :max',
        'uploading' => 'Téléversement : :done sur :total',
        'upload_failed' => 'Le fichier « :name » n’a pas été téléversé.',
        'too_big' => 'Le fichier « :name » dépasse :max Mo.',
        'limit' => 'Un album contient au maximum :max photos et vidéos.',
    ],
];
