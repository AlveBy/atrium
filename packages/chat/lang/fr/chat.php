<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

return [
    'title' => 'Chat',
    'menu' => 'Chat',
    'visitor' => 'Visiteur n° :id',
    'pruned' => 'Anciennes conversations supprimées : :count.',

    'permissions' => [
        'view' => 'Lire les conversations du chat',
        'update' => 'Répondre aux conversations du chat',
    ],

    'system' => [
        'joined' => ':name a rejoint la conversation.',
        'closed' => 'La conversation est terminée.',
    ],

    'errors' => [
        'too_many' => 'Trop de messages. Veuillez patienter une minute.',
        'blocked' => 'Vous ne pouvez plus écrire dans ce chat.',
        'closed' => 'Cette conversation est terminée.',
        'full' => 'Cette conversation est trop longue. Veuillez en commencer une nouvelle.',
    ],

    'events' => [
        'started' => 'Un visiteur a démarré un chat',
        'received' => 'Un visiteur a écrit dans le chat et personne ne répond',
        'closed' => 'Une conversation du chat a été clôturée',
    ],

    'settings' => [
        'description' => 'Un bouton de chat sur chaque page de ce site. Les opérateurs répondent dans « Chat » du panneau.',
        'enabled' => 'Afficher le chat sur ce site',
        'enabled_hint' => 'Le bouton apparaît sur chaque page du site, jamais dans le panneau.',
        'button' => 'Texte du bouton',
        'button_hint' => 'Vide : « Chat » dans la langue de la page.',
        'corner' => 'Coin',
        'corners' => [
            'right' => 'En bas à droite',
            'left' => 'En bas à gauche',
        ],
        'greeting' => 'Message d’accueil',
        'greeting_hint' => 'La première ligne que voit un visiteur. Vide : un court message d’accueil dans la langue de la page.',
        'offline_text' => 'Texte lorsque personne n’est en ligne',
        'offline_text_hint' => 'Vide : « Nous sommes absents. Laissez votre e-mail ou votre téléphone, nous vous répondrons. »',
        'ask_contact' => 'Demander un nom et un e-mail ou un téléphone',
        'ask' => [
            'never' => 'Jamais',
            'offline' => 'Lorsque personne n’est en ligne',
            'always' => 'Toujours, avant le premier message',
        ],
        'privacy' => 'Mention de confidentialité',
        'privacy_hint' => 'Affichée sous les champs de contact : ce que vous faites de l’adresse, un lien vers votre politique de confidentialité.',
        'retention_days' => 'Conserver les conversations pendant (jours)',
        'retention_days_hint' => 'Les conversations où personne n’a écrit depuis plus longtemps sont supprimées chaque nuit avec leurs messages.',
        'transport' => 'Comment arrivent les réponses',
        'transport_hint' => 'L’interrogation périodique fonctionne sur n’importe quel hébergement : le widget demande toutes les quelques secondes. Reverb ou Pusher livrent immédiatement par WebSocket ; si le serveur ne répond pas, le chat revient tout seul à l’interrogation périodique.',
        'transports' => [
            'polling' => 'Interrogation périodique (tout hébergement)',
            'reverb' => 'Reverb sur ce serveur',
            'pusher' => 'Pusher ou un serveur compatible',
        ],
        'app_id' => 'ID de l’application',
        'keys_hint' => 'Laissez les clés vides pour reprendre REVERB_* ou PUSHER_* depuis le .env du serveur.',
        'key' => 'Clé',
        'secret' => 'Secret',
        'host' => 'Hôte',
        'host_hint' => 'L’adresse où répond le serveur WebSocket, sans https://. Pour Pusher lui-même, laissez vide et renseignez le cluster.',
        'port' => 'Port',
        'scheme' => 'Connexion',
        'cluster' => 'Cluster',
        'cluster_hint' => 'Pour Pusher uniquement, par exemple eu ou mt1.',
        'check' => 'Vérifier la connexion',
        'check_ok' => 'Le serveur WebSocket a accepté les clés.',
        'check_polling' => 'Ce site fonctionne par interrogation périodique, ou toutes les clés ne sont pas renseignées : il n’y a rien à vérifier.',
        'check_failed' => 'Le serveur WebSocket n’a pas accepté l’événement (réponse :status). Vérifiez les clés, l’hôte et le port.',
    ],

    // The widget on the site, in the language of the page.
    'widget' => [
        'button' => 'Chat',
        'title' => 'Chat',
        'greeting' => 'Bonjour ! Comment pouvons-nous vous aider ?',
        'offline' => 'Nous sommes absents. Laissez votre e-mail ou votre téléphone, nous vous répondrons.',
        'online' => 'En ligne : nous répondons en quelques minutes',
        'closed' => 'La conversation est terminée. Votre prochain message en commencera une nouvelle.',
        'closed_notice' => 'Cette conversation est terminée. Renvoyez votre message pour en commencer une nouvelle.',
        'blocked' => 'Vous ne pouvez plus écrire dans ce chat.',
        'placeholder' => 'Votre message',
        'send' => 'Envoyer',
        'sending' => 'Envoi en cours…',
        'failed' => 'Non envoyé. Veuillez réessayer.',
        'name' => 'Votre nom',
        'contact' => 'E-mail ou téléphone',
        'contact_purpose' => 'Pour que nous puissions vous répondre si vous quittez le site.',
        'close' => 'Fermer le chat',
        'menu' => 'Plus',
        'forget' => 'M’oublier : supprimer cette conversation',
        'forget_confirm' => 'Supprimer dès maintenant cette conversation et tous ses messages ?',
        'you' => 'Vous',
        'operator' => 'Opérateur',
        'unread' => 'Messages non lus : :count',
    ],

    // The operator's screen in the panel.
    'panel' => [
        // An operator's answer written in a messenger.
        'via' => [
            'telegram' => 'depuis Telegram',
            'slack' => 'depuis Slack',
        ],
        'title' => 'Chat',
        'subtitle' => 'Conversations avec les visiteurs de ce site. Tant que cet écran est ouvert, le site indique que quelqu’un est en ligne.',
        'filter' => 'Afficher',
        'filters' => [
            'waiting' => 'En attente',
            'mine' => 'Les miennes',
            'open' => 'Toutes les ouvertes',
            'closed' => 'Terminées',
        ],
        'list' => 'Conversations',
        'conversation' => 'Conversation',
        'empty' => 'Aucune conversation ici.',
        'choose' => 'Choisissez une conversation à gauche.',
        'unread' => 'nouveau',
        'states' => [
            'waiting' => 'Attend une personne',
            'operator' => 'Répond : :name',
            'closed' => 'Terminée',
        ],
        'operator' => 'Opérateur',
        'contact' => 'Contact',
        'page' => 'Page',
        'language' => 'Langue',
        'take' => 'Prendre',
        'close' => 'Terminer',
        'close_confirm' => 'Terminer cette conversation ?',
        'block' => 'Bloquer',
        'block_confirm' => 'Bloquer ce visiteur ? Ses nouveaux messages dans cette conversation seront refusés.',
        'reply' => 'Votre réponse',
        'send' => 'Envoyer',
        'sending' => 'Envoi en cours…',
        'failed' => 'Une erreur s’est produite. Veuillez réessayer.',
        'seen' => 'Vu',
        'read_only' => 'Vous pouvez lire les conversations, mais pas y répondre.',
        'alerts' => 'Activer le son et les notifications',
        'alerts_on' => 'Le son et les notifications sont activés',
        'alert_title' => 'Nouvelle conversation de chat',
        'alert_body' => 'Un visiteur attend une réponse.',
    ],

    'replies' => [
        'forbidden' => 'Vous ne pouvez pas répondre au chat de ce site : le visiteur n’a donc pas reçu cette réponse.',
        'closed' => 'Cette conversation est terminée : le visiteur n’a donc pas reçu cette réponse.',
    ],
];
