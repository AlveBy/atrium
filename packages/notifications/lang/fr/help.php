<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

/*
 * The built-in help of the notifications' pages (see docs/module-help.md).
 */
return [
    'guide' => 'https://atrium.alve-soft.com/docs/notifications',

    'groups' => [
        'notifications' => 'Des messages vers Telegram, Slack et WhatsApp quand quelque chose se passe sur le site.',
    ],

    'pages' => [
        'notification_channels' => [
            'summary' => 'Où vont les messages : un bot Telegram, un canal Slack ou un numéro WhatsApp, avec son jeton et ses destinataires.',
            'about' => 'Un canal est un compte de messagerie de ce site et les discussions, canaux ou numéros auxquels il écrit. Le jeton est stocké chiffré et n’est plus jamais affiché. Un canal n’envoie rien de lui-même ; une règle décide quels événements lui parviennent.',
            'steps' => [
                'Cliquez sur « Ajouter un canal », choisissez la messagerie et collez le jeton qu’elle vous a donné.',
                'Indiquez les destinataires, un par ligne, et enregistrez.',
                'Ouvrez le canal et cliquez sur « Envoyer un message de test » pour vérifier qu’il arrive.',
            ],
            'empty' => 'Les canaux apparaissent ici lorsque vous ajoutez un bot Telegram, un canal Slack ou un numéro WhatsApp.',
            'related' => ['notification_rules', 'integration_logs'],
        ],
        'notification_rules' => [
            'summary' => 'Quels événements sont envoyés, et vers quels canaux : nouvelles réponses aux formulaires, commandes, incidents de surveillance, échanges en échec.',
            'about' => 'Une règle attend les événements choisis et envoie chacun à ses canaux, avec un lien vers la fiche. Elle agit avec les droits de son auteur ; un événement d’un module que l’auteur ne peut pas voir n’est pas envoyé. Chaque envoi est une ligne du journal des intégrations, où l’on lit aussi la cause d’un échec.',
            'steps' => [
                'Ajoutez d’abord un canal, puis cliquez sur « Ajouter une règle ».',
                'Choisissez les événements et les canaux, puis enregistrez.',
                'Laissez le texte du message vide pour envoyer toutes les valeurs de l’événement, ou écrivez le vôtre avec des valeurs comme {fields.email}.',
            ],
            'empty' => 'Les règles apparaissent ici lorsque vous choisissez quels événements vont vers quels canaux.',
            'related' => ['notification_channels', 'integration_logs'],
        ],
        'notifications' => [
            'summary' => 'Vos comptes Telegram et Slack, liés pour que vous puissiez répondre au chat du site depuis la messagerie.',
            'about' => 'Quand un message du chat arrive dans Telegram ou Slack, votre réponse dans la messagerie part au visiteur en votre nom, si votre compte est lié ici. Le chat vérifie toujours que vous pouvez répondre aux chats de ce site. Délier le compte l’arrête aussitôt.',
            'steps' => [
                'Cliquez sur « Obtenir un code ».',
                'Envoyez la ligne avec le code au bot du site dans Telegram, ou à son application dans Slack, en quelques minutes.',
                'Répondez dans la messagerie au prochain message du bot venant du chat : le visiteur voit votre réponse.',
            ],
            'empty' => 'Vos comptes apparaissent ici dès que vous envoyez un code au bot.',
            'related' => ['notification_channels', 'notification_rules'],
        ],
    ],
];
