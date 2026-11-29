<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

/*
 * The names and the texts of the landing templates (resources/landing). The
 * texts go into the pages that start from a template, in every content
 * language that has them.
 */

return [
    'product' => [
        'name' => 'Produit ou service',
        'description' => 'Un titre avec une image, trois avantages, le fonctionnement et un bouton pour vous écrire.',
        'hero' => '<h1>Votre produit en une phrase claire</h1><p>Dites à qui il s’adresse et ce qui change pour ces personnes. Deux phrases courtes suffisent.</p>',
        'hero_button' => 'Nous contacter',
        'hero_alt' => 'Votre produit affiché sur un écran',
        'benefit_1' => '<h2>Un gain de temps</h2><p>Nommez la tâche qui prend des heures aujourd’hui et sa durée avec vous.</p>',
        'benefit_2' => '<h2>Facile à démarrer</h2><p>Décrivez la première étape et le moment où le résultat se voit.</p>',
        'benefit_3' => '<h2>Une aide à portée</h2><p>Dites qui répond aux questions, quand et comment.</p>',
        'steps' => '<h2>Comment ça marche</h2><ol><li>Vous nous dites ce qu’il vous faut.</li><li>Nous mettons tout en place avec vous.</li><li>Vous l’utilisez et voyez le résultat.</li></ol>',
        'steps_alt' => 'Trois étapes du premier message au résultat',
        'closing' => '<h2>Envie d’essayer ?</h2><p>Écrivez-nous : nous répondons sous un jour ouvré.</p>',
        'closing_button' => 'Nous écrire',
    ],
    'event' => [
        'name' => 'Événement',
        'description' => 'Date et lieu, programme, intervenants, plan et bouton d’inscription.',
        'hero' => '<h1>Le nom de votre événement</h1><p><strong>12 juin, 10:00 · Ville, lieu</strong></p><p>Expliquez en deux phrases pourquoi venir et à qui cela s’adresse.</p>',
        'hero_button' => 'S’inscrire',
        'hero_alt' => 'Une personne sur une scène éclairée devant le public',
        'programme' => '<h2>Programme</h2><ul><li><strong>10:00</strong> — Ouverture des portes et café</li><li><strong>10:30</strong> — Conférence d’ouverture</li><li><strong>12:00</strong> — Ateliers</li><li><strong>16:00</strong> — Questions et échanges</li></ul>',
        'speakers' => '<h2>Intervenants</h2>',
        'speaker_1' => '<h3>Première intervention</h3><p>Le sujet et ce que le public en retient.</p>',
        'speaker_2' => '<h3>Deuxième intervention</h3><p>Le sujet et ce que le public en retient.</p>',
        'speaker_3' => '<h3>Troisième intervention</h3><p>Le sujet et ce que le public en retient.</p>',
        'speaker_alt' => 'Portrait d’une personne qui intervient',
        'venue' => '<h2>Nous trouver</h2><p>Indiquez l’entrée à prendre, où se garer et l’arrêt le plus proche.</p>',
        'address' => 'Rue et numéro, ville',
    ],
    'business' => [
        'name' => 'Carte de visite',
        'description' => 'Qui vous êtes, ce que vous faites, des réalisations, les horaires et un plan.',
        'hero' => '<h1>Nom de l’entreprise</h1><p>Ce que vous faites et où, en une phrase.</p>',
        'call' => 'Appeler',
        'write' => 'Nous écrire',
        'hero_alt' => 'La devanture de votre magasin ou bureau',
        'service_1' => '<h2>Premier service</h2><p>Ce qu’il comprend et qui il aide.</p>',
        'service_2' => '<h2>Deuxième service</h2><p>Ce qu’il comprend et qui il aide.</p>',
        'service_3' => '<h2>Troisième service</h2><p>Ce qu’il comprend et qui il aide.</p>',
        'work' => '<h2>Nos réalisations</h2>',
        'contacts' => '<h2>Contact</h2><p>Du lundi au vendredi, 9:00–18:00<br><a href="tel:+15550100">+1 555 0100</a><br><a href="mailto:hello@example.com">hello@example.com</a></p>',
        'address' => 'Rue et numéro, ville',
    ],
    'lead' => [
        'name' => 'Formulaire de demande',
        'description' => 'Une offre à côté d’un formulaire et la suite. Choisissez votre formulaire avant de publier.',
        'offer' => '<h1>Obtenez un conseil gratuit</h1><p>Décrivez votre besoin et nous proposerons la première étape.</p><ul><li>Une réponse sous un jour ouvré</li><li>Aucune obligation d’achat</li><li>Un prix clair avant de commencer</li></ul>',
        'offer_alt' => 'Un message en cours d’envoi',
        'form_title' => '<h2>Laissez une demande</h2><p>Remplissez le formulaire et nous vous recontacterons.</p>',
        'step_1' => '<h2>1. Vous écrivez</h2><p>Quelques lignes sur votre besoin suffisent.</p>',
        'step_2' => '<h2>2. Nous rappelons</h2><p>Nous précisons l’essentiel et convenons d’une heure.</p>',
        'step_3' => '<h2>3. Vous recevez un plan</h2><p>Avec les étapes, les dates et le prix.</p>',
    ],
];
