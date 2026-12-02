<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

// The engineering and construction company in French, written for France; the placeholders are explained in content/en.php.
return [
    'brand' => 'Moreau Garnier Bâtiment SAS',
    'company' => 'mg-batiment',

    'catalogue' => [
        'label' => 'Site d’entreprise',
        'description' => 'Une entreprise d’ingénierie et de construction : prestations, réalisations en photos, l’équipe, actualités, agences sur la carte, simulateur de coût et formulaire de demande de devis.',
    ],

    'labels' => [
        'atrium-stores::stores.module' => 'Agences',
        'atrium-gallery::gallery.modules.albums' => 'Réalisations',
        'atrium-gallery::gallery.site.title' => 'Réalisations',
    ],

    'home' => [
        'name' => 'Accueil',
        'hero' => '<h1>Nous concevons et construisons à :city</h1><p>:brand conçoit, construit et rénove maisons, écoles et lieux de travail : une seule équipe de la première esquisse à la remise des clés, un prix ferme et un planning sur lequel vous pouvez compter.</p>',
        'picture' => 'Dessin d’un bâtiment en construction à côté d’une grue à tour jaune',
        'estimate' => 'Demander un devis',
        'services' => 'Nos prestations',
        'what' => '<h2>Ce que nous faisons</h2><p>La plupart de nos clients ont besoin de deux ou trois de ces prestations à la fois. Vous n’avez qu’un seul chef de projet pour l’ensemble.</p>',
        'more' => 'En savoir plus',
        'projects' => '<h2>Nos réalisations</h2><p>Nos chantiers en photos, des fondations au jour de l’inauguration.</p>',
        'calculator' => '<h2>Combien cela va-t-il coûter ?</h2><p>Un premier chiffre en une minute. Le prix au mètre carré comprend les matériaux et la main-d’œuvre ; le devis précis suit une visite gratuite sur place.</p>',
        'area' => 'Surface de plancher, m²',
        'work' => 'Type de travaux',
        'works' => "Rénovation légère = :rate_light\nRénovation complète = :rate_full\nConstruction neuve = :rate_new",
        'result' => 'Coût approximatif',
        'team' => '<h2>Les personnes avec qui vous travaillerez</h2>',
        'news' => '<h2>Actualités</h2>',
        'offices' => '<h2>Venez nous voir</h2><p>:address<br>:phone<br>:email</p>',
        'form' => '<h2>Parlez-nous de votre projet</h2><p>Un ingénieur vous rappelle sous un jour ouvré.</p>',
    ],

    'services' => ['Prestations', '<p>Cinq équipes sous un même toit. Nous partons de votre besoin et y affectons les bonnes personnes dès le premier jour.</p>'],

    'kinds' => [
        'design' => ['Conception et permis', 'Relevés, conception architecturale et structurelle, dossiers de permis : tout est établi par nos propres ingénieurs.'],
        'construction' => ['Construction neuve', 'Maisons, écoles et bâtiments tertiaires jusqu’à cinq niveaux, à prix ferme et dans les délais convenus.'],
        'renovation' => ['Rénovation et aménagement', 'Bureaux, commerces et logements rénovés pendant que vous continuez à travailler ou à vivre à côté.'],
        'engineering' => ['Équipements techniques', 'Chauffage, ventilation, plomberie et électricité : conçus, installés et entretenus par nos équipes.'],
        'survey' => ['Diagnostics et expertises', 'L’état d’un bâtiment avant de l’acheter, de le transformer ou de l’agrandir, consigné dans un rapport écrit.'],
    ],

    'about' => ['Qui sommes-nous', '<p>:founder et :partner ont fondé :brand en :founded : une ingénieure et un bâtisseur lassés des plans impossibles à construire et des bâtiments qui ne ressemblaient pas à leurs plans.</p><p>Aujourd’hui, quarante personnes conçoivent et construisent sous un même toit. Chaque projet a un seul responsable qui répond au téléphone, un prix arrêté avant le début des travaux et un reportage photo chaque semaine.</p>'],

    'contacts' => ['Contact', '<p>:address<br>:phone<br>:email</p>'],

    'departments' => [
        'management' => 'Direction',
        'engineers' => 'Ingénieurs et conducteurs de travaux',
    ],

    'people' => [
        'founder' => ['Présidente, ingénieure structure', 'Vingt ans de maisons, d’écoles et de ponts.', '<p>:founder_first a fondé l’entreprise et relit encore chaque note de calcul de structure avant qu’elle ne quitte le bureau. Elle enseigne la construction bois à l’IUT.</p>'],
        'director' => ['Directeur des travaux', 'A livré plus de cent bâtiments.', '<p>:partner_first dirige les chantiers. Il a commencé comme charpentier et connaît chaque corps de métier sur le bout des doigts.</p>'],
        'architect' => ['Architecte principale', 'La lumière, le bois et des bâtiments qui vieillissent bien.'],
        'engineer' => ['Ingénieur fluides', 'Pompes à chaleur, ventilation et factures d’énergie allégées.'],
        'site' => ['Conducteur de travaux', 'Veille à un chantier sûr, propre et dans les temps.'],
        'estimator' => ['Économiste de la construction', 'Transforme les plans en prix sur lesquels vous pouvez compter.'],
    ],

    'projects' => [
        'library' => ['Extension d’une médiathèque', 'Une salle de lecture en bois ajoutée à une bibliothèque des années 1960, avec une façade vitrée sur le parc.', ['La nouvelle salle de lecture vue du parc', 'L’intérieur de la salle de lecture', 'Le montage de l’ossature bois']],
        'house' => ['Maison familiale en bois', 'Une maison à étage pour une famille de cinq personnes, construite en sept mois.', ['La maison vue du jardin', 'Le séjour sous les combles', 'L’ossature sous les échafaudages']],
        'school' => ['Gymnase scolaire', 'Une nouvelle toiture, un nouveau sol et une nouvelle ventilation pour le gymnase d’une école, en un seul été.', ['Le gymnase rénové vu de la cour', 'Le nouveau sol et les fenêtres', 'La toiture en travaux']],
        'workshop' => ['Atelier et bureaux', 'Un atelier éclairé par une toiture en sheds et un immeuble de bureaux de trois niveaux.', ['L’atelier et l’immeuble de bureaux', 'L’intérieur de l’atelier', 'L’immeuble de bureaux en construction']],
    ],

    'news' => [
        'library' => ['L’extension de la médiathèque est ouverte', 'La nouvelle salle de lecture a ouvert ses portes dans les délais et dans le budget.', '<p>Après onze mois de travaux, la médiathèque dispose d’une nouvelle salle de lecture de quarante places, avec une façade vitrée sur le parc. Les lecteurs ont pu rester dans l’ancien bâtiment pendant toute la durée du chantier.</p>'],
        'heat-pumps' => ['Pompe à chaleur : ce qu’il faut vérifier avant de changer', 'L’isolation, les radiateurs et l’alimentation électrique décident de la rentabilité d’une pompe à chaleur.', '<p>Une pompe à chaleur donne le meilleur d’elle-même dans une maison bien isolée, équipée de grands radiateurs ou d’un plancher chauffant. Avant d’en acheter une, demandez un calcul des déperditions thermiques : nous le réalisons dans le cadre d’un diagnostic du bâtiment.</p>'],
        'safety' => ['Un an sans accident avec arrêt', 'Nos chantiers ont passé 365 jours sans un seul accident ayant entraîné un arrêt de travail.', '<p>Un point sécurité chaque matin, des chantiers rangés et le droit pour chacun d’arrêter le travail dès qu’il voit un danger : voilà tout le secret. Merci à toutes nos équipes.</p>'],
        'apprentices' => ['Apprentissage : charpentiers et électriciens', 'Quatre places pour la prochaine rentrée, rémunérées dès le premier jour.', '<p>Nous accueillons quatre apprentis : deux charpentiers et deux électriciens. Ils travaillent sur nos chantiers aux côtés d’un maître d’apprentissage et suivent leur formation au CFA une semaine sur trois.</p>'],
    ],

    'office' => ':brand, :district',
    'hours' => 'Du lundi au vendredi, de 8 h à 17 h',

    'form' => [
        'name' => 'Demande de devis',
        'button' => 'Demander un devis',
        'success' => 'Merci. Un ingénieur vous appellera sous un jour ouvré.',
        'fields' => [
            'name' => 'Votre nom',
            'phone' => 'Téléphone',
            'email' => 'E-mail',
            'service' => 'Prestation',
            'area' => 'Surface de plancher, m²',
            'message' => 'En quelques mots, quel est votre projet ?',
            'consent' => 'J’accepte que mes données soient utilisées pour répondre à cette demande',
        ],
    ],

    'faq' => [
        'name' => 'Tarifs et méthode de travail',
        'code' => 'notre-methode',
        'questions' => [
            ['La visite sur place est-elle gratuite ?', 'Oui. Un ingénieur se rend sur place, prend les mesures et écoute votre besoin ; vous recevez un devis écrit sous une semaine.'],
            ['Combien coûte une étude de conception ?', 'Une étude de conception pour une maison commence à :fee_design. Un diagnostic du bâtiment avec rapport écrit coûte :fee_survey.'],
            ['Le prix est-il ferme ?', 'Oui. Le prix du contrat ne change que si vous modifiez les travaux, et chaque modification fait l’objet d’un accord écrit avant d’être réalisée.'],
            ['Quelles garanties offrez-vous ?', 'Outre la garantie de parfait achèvement d’un an, nous apportons les garanties légales : biennale sur les équipements et décennale sur les ouvrages, couvertes par notre assurance.'],
        ],
    ],

    'reviews' => [
        [':name, directrice d’une médiathèque', 'La médiathèque est restée ouverte tout du long, et la salle de lecture était prête la semaine promise.'],
        [':name, gérant d’un atelier de menuiserie', 'Un seul interlocuteur pour la conception, les permis et le chantier. Nous n’avons jamais eu à relancer qui que ce soit.'],
        [':name et sa famille', 'Notre maison a été terminée en sept mois, au prix prévu dans le contrat.'],
    ],

    'legal' => [
        'mentions-legales' => ['Mentions légales', '<p><strong>Texte d’exemple pour un site de démonstration, sans valeur de conseil juridique.</strong> Faites rédiger les mentions légales de votre propre entreprise.</p><h2>Éditeur du site</h2><p>Conformément à l’article 6 de la loi n° 2004-575 du 21 juin 2004 pour la confiance dans l’économie numérique (LCEN), ce site est édité par :brand, société par actions simplifiée au capital de 50 000 € (fictif).<br>:address</p><p>Téléphone : :phone<br>E-mail : :email</p><p>RCS Lyon 000 000 000 (fictif) – TVA intracommunautaire FR00 000000000 (fictif)</p><p>Directrice de la publication : la présidente de la société.</p><h2>Assurances</h2><p>Conformément à l’article L. 243-2 du code des assurances, l’entreprise est titulaire d’une assurance de responsabilité civile décennale obligatoire (articles L. 241-1 et suivants du même code). Indiquez ici le nom et l’adresse de votre assureur, le numéro du contrat et sa couverture géographique.</p><h2>Médiation de la consommation</h2><p>Conformément aux articles L. 612-1 et suivants du code de la consommation, le client consommateur peut recourir gratuitement à un médiateur de la consommation en vue de la résolution amiable d’un litige. Indiquez ici le nom et les coordonnées du médiateur dont relève votre entreprise.</p><h2>Hébergement</h2><p>Indiquez ici le nom, l’adresse et le numéro de téléphone de votre hébergeur.</p>'],
        'politique-de-confidentialite' => ['Politique de confidentialité', '<p><strong>Texte d’exemple pour un site de démonstration, sans valeur de conseil juridique.</strong> Faites rédiger la politique de confidentialité de votre propre entreprise.</p><h2>Responsable du traitement</h2><p>:brand, :address. Pour toute question sur vos données : :email.</p><h2>Données collectées</h2><p>Lorsque vous envoyez une demande de devis, nous recevons votre nom, votre numéro de téléphone, votre adresse e-mail et la description de votre projet. Ces données servent uniquement à répondre à votre demande et à établir le devis (mesures précontractuelles, article 6.1.b du RGPD). Elles sont conservées au plus trois ans après notre dernier échange si aucun contrat n’est conclu, puis supprimées.</p><h2>Vos droits</h2><p>Vous disposez d’un droit d’accès, de rectification, d’effacement, de limitation, de portabilité et d’opposition, que vous pouvez exercer en écrivant à :email. Vous pouvez également introduire une réclamation auprès de la CNIL.</p><h2>Cartes</h2><p>Les cartes de ce site sont chargées depuis les serveurs d’OpenStreetMap lorsque vous faites défiler la page jusqu’à elles ; votre adresse IP est alors transmise à la Fondation OpenStreetMap.</p><h2>Cookies</h2><p>Ce site n’utilise que les cookies strictement nécessaires à son fonctionnement.</p>'],
    ],
];
