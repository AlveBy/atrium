<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

return [
    'title' => 'Notifications',

    'modules' => [
        'channels' => 'Canaux',
        'rules' => 'Règles',
    ],
    'create' => [
        'channel' => 'Ajouter un canal',
        'rule' => 'Ajouter une règle',
    ],
    'actions' => [
        'test' => 'Envoyer un message de test',
    ],

    'fields' => [
        'name' => 'Nom',
        'driver' => 'Messagerie',
        'token' => 'Jeton',
        'recipient' => 'Destinataires',
        'sender' => 'Expéditeur (WhatsApp)',
        'template' => 'Modèle (WhatsApp)',
        'events' => 'Événements',
        'channels' => 'Canaux',
        'template_text' => 'Texte du message',
    ],
    'hints' => [
        'token' => 'Telegram : le jeton du bot fourni par @BotFather. Slack : l’adresse du webhook entrant, ou un jeton de bot (xoxb-…) si des canaux sont indiqués plus bas. WhatsApp : le jeton d’accès de la Cloud API. Il est stocké chiffré et n’est plus jamais affiché ; laissez vide pour conserver celui enregistré.',
        'recipient' => 'Un par ligne. Telegram : identifiants de discussion (le bot doit être dans le groupe). Slack avec un jeton de bot : identifiants de canaux. WhatsApp : numéros de téléphone avec l’indicatif du pays.',
        'sender' => 'WhatsApp uniquement : l’identifiant du numéro de téléphone professionnel dans Meta.',
        'template' => 'WhatsApp uniquement : un modèle approuvé avec un paramètre, {{1}}, et sa langue : atrium_alert:fr.',
        'template_text' => 'Vide : toutes les valeurs de l’événement, une par ligne. Sinon votre texte, où {fields.email} ou {page_url} est remplacé par la valeur de l’événement.',
    ],

    'errors' => [
        'driver' => 'Cette messagerie n’est pas installée.',
        'token' => 'Saisissez le jeton.',
        'recipient' => 'Indiquez au moins un destinataire.',
        'telegram_token' => 'Un jeton de bot Telegram ressemble à ceci : 123456789:AAE….',
        'slack_webhook' => 'Sans canaux, saisissez l’adresse d’un webhook entrant Slack (https://hooks.slack.com/…).',
        'slack_token' => 'Si des canaux sont indiqués, saisissez un jeton de bot Slack (xoxb-…).',
        'whatsapp_sender' => 'Saisissez l’identifiant du numéro de téléphone professionnel : chiffres uniquement.',
        'whatsapp_recipient' => 'Saisissez les numéros avec l’indicatif du pays, chiffres uniquement : +375291234567.',
        'whatsapp_template' => 'Saisissez le nom du modèle en minuscules, chiffres et _, suivi de deux-points et de sa langue si ce n’est pas en_US.',
        'events' => 'Événements inconnus : :events.',
        'channels' => 'Choisissez des canaux de ce site.',
    ],

    'message' => [
        'open' => 'Ouvrir dans l’administration',
        'yes' => 'oui',
        'no' => 'non',
    ],

    'test' => [
        'title' => 'Message de test',
        'line' => 'Le canal est configuré : :site écrira ici.',
        'sent' => 'Le message de test a été envoyé.',
        'failed' => 'Le message de test n’a pas été envoyé : :error',
    ],
];
