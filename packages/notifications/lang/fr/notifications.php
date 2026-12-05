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
        'connect' => 'Connecter les réponses',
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
        'reply_secret' => 'Signing secret (réponses Slack)',
    ],
    'hints' => [
        'token' => 'Telegram : le jeton du bot fourni par @BotFather. Slack : l’adresse du webhook entrant, ou un jeton de bot (xoxb-…) si des canaux sont indiqués plus bas. WhatsApp : le jeton d’accès de la Cloud API. Il est stocké chiffré et n’est plus jamais affiché ; laissez vide pour conserver celui enregistré.',
        'recipient' => 'Un par ligne. Telegram : identifiants de discussion (le bot doit être dans le groupe). Slack avec un jeton de bot : identifiants de canaux. WhatsApp : numéros de téléphone avec l’indicatif du pays.',
        'sender' => 'WhatsApp uniquement : l’identifiant du numéro de téléphone professionnel dans Meta.',
        'template' => 'WhatsApp uniquement : un modèle approuvé avec un paramètre, {{1}}, et sa langue : atrium_alert:fr.',
        'template_text' => 'Vide : toutes les valeurs de l’événement, une par ligne. Sinon votre texte, où {fields.email} ou {page_url} est remplacé par la valeur de l’événement.',
        'reply_secret' => 'Slack uniquement, pour les réponses : le Signing Secret de Basic Information de votre application Slack. Telegram n’a besoin de rien ici : « Connecter les réponses » s’en charge. Stocké chiffré ; laissez vide pour conserver celui enregistré.',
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

    'replies' => [
        'none' => 'Cette messagerie n’envoie pas de réponses en retour.',
        'failed' => 'Les réponses ne sont pas connectées : :error',
        'telegram_connected' => 'Les réponses sont connectées : répondez aux messages du bot dans Telegram et elles reviendront ici.',
        'slack_webhook' => 'Les réponses exigent un jeton de bot et des canaux, pas un webhook entrant.',
        'slack_secret' => 'Saisissez d’abord le Signing Secret de votre application Slack et enregistrez le canal.',
        'slack_connect' => 'Dans votre application Slack, ouvrez Event Subscriptions, activez-les, saisissez :url comme Request URL et abonnez le bot à message.channels, message.groups et message.im.',
        'linked' => 'Lié à :name dans l’administration. Vos réponses aux messages du bot comptent désormais comme les siennes.',
        'bad_code' => 'Ce code est incorrect ou périmé. Obtenez-en un nouveau dans l’administration, sous Notifications → Mes messageries.',
        'link_first' => 'Liez d’abord votre compte : obtenez un code dans l’administration, sous Notifications → Mes messageries, et envoyez /link CODE ici.',
    ],

    'permissions' => [
        'reply' => 'Répondre depuis une messagerie',
    ],

    'messengers' => [
        'title' => 'Mes messageries',
        'hint' => 'Liez votre compte Telegram ou Slack : ce que vous répondez au bot là-bas compte comme venant de vous, et la réponse à un message du chat parvient au visiteur.',
        'linked_title' => 'Comptes liés',
        'none' => 'Aucune messagerie n’est encore liée.',
        'who' => 'Utilisateur :id',
        'unlink' => 'Délier',
        'link_title' => 'Lier un compte',
        'step_code' => 'Cliquez sur « Obtenir un code ». Il ne sert qu’une fois et pendant quelques minutes.',
        'step_telegram' => 'Telegram : envoyez la ligne avec le code au bot du site, dans une discussion privée ou dans le groupe où il écrit.',
        'step_slack' => 'Slack : envoyez la même ligne à l’application du site dans un message direct.',
        'code_label' => 'Envoyez cette ligne au bot dans les :minutes minutes :',
        'get_code' => 'Obtenir un code',
    ],
];
