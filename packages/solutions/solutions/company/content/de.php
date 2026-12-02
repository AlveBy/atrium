<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

// The engineering and construction company in German, written for Germany;
// content/en.php explains the placeholders.
return [
    'brand' => 'Brandt und Vogler Bau GmbH',
    'company' => 'brandt-vogler-bau',

    'catalogue' => [
        'label' => 'Unternehmenswebsite',
        'description' => 'Ein Ingenieur- und Bauunternehmen: Leistungen, fertige Projekte mit Fotos, das Team, Neuigkeiten, Standorte auf der Karte, ein Kostenrechner und ein Anfrageformular.',
    ],

    'labels' => [
        'atrium-stores::stores.module' => 'Standorte',
        'atrium-gallery::gallery.modules.albums' => 'Projekte',
        'atrium-gallery::gallery.site.title' => 'Projekte',
    ],

    'home' => [
        'name' => 'Startseite',
        'hero' => '<h1>Wir planen und bauen in :city</h1><p>:brand plant, baut und saniert Wohnhäuser, Schulen und Arbeitsstätten: ein Team vom ersten Entwurf bis zur Schlüsselübergabe, ein Festpreis und ein Zeitplan, auf den Sie sich verlassen können.</p>',
        'picture' => 'Zeichnung eines Rohbaus neben einem gelben Turmdrehkran',
        'estimate' => 'Angebot anfordern',
        'services' => 'Unsere Leistungen',
        'what' => '<h2>Was wir tun</h2><p>Die meisten Bauherren brauchen zwei oder drei dieser Leistungen zugleich. Sie haben für alles eine Projektleitung.</p>',
        'more' => 'Mehr erfahren',
        'projects' => '<h2>Fertige Projekte</h2><p>Fotos unserer Arbeit, vom Fundament bis zur Eröffnung.</p>',
        'calculator' => '<h2>Was wird es kosten?</h2><p>Eine erste Zahl in einer Minute. Der Preis pro Quadratmeter enthält Material und Arbeit; das genaue Angebot folgt nach einem kostenlosen Termin vor Ort.</p>',
        'area' => 'Fläche, m²',
        'work' => 'Art der Arbeiten',
        'works' => "Renovierung = :rate_light\nKomplettsanierung = :rate_full\nNeubau = :rate_new",
        'result' => 'Ungefähre Kosten',
        'team' => '<h2>Mit diesen Menschen arbeiten Sie zusammen</h2>',
        'news' => '<h2>Neuigkeiten</h2>',
        'offices' => '<h2>Besuchen Sie uns</h2><p>:address<br>:phone<br>:email</p>',
        'form' => '<h2>Erzählen Sie uns von Ihrem Vorhaben</h2><p>Eine Ingenieurin oder ein Ingenieur ruft Sie innerhalb eines Werktags zurück.</p>',
    ],

    'services' => ['Leistungen', '<p>Fünf Teams unter einem Dach. Wir fangen bei dem an, was Sie brauchen, und setzen vom ersten Tag an die richtigen Leute darauf an.</p>'],

    'kinds' => [
        'design' => ['Planung und Genehmigung', 'Bestandsaufnahme, Entwurfs- und Tragwerksplanung sowie der Bauantrag, erstellt von unseren eigenen Ingenieuren.'],
        'construction' => ['Neubau', 'Wohnhäuser, Schulen und Gewerbebauten mit bis zu fünf Geschossen, zum Festpreis und Festtermin gebaut.'],
        'renovation' => ['Sanierung und Innenausbau', 'Büros, Läden und Wohnungen, saniert, während Sie nebenan weiterarbeiten oder weiterwohnen.'],
        'engineering' => ['Gebäudetechnik', 'Heizung, Lüftung, Sanitär und Elektro: geplant, eingebaut und gewartet.'],
        'survey' => ['Gutachten und Prüfungen', 'Der Zustand eines Gebäudes, bevor Sie es kaufen, umbauen oder erweitern, in einem schriftlichen Bericht.'],
    ],

    'about' => ['Über uns', '<p>:founder und :partner haben :brand :founded gegründet: eine Ingenieurin und ein Bauleiter, die genug hatten von Plänen, die sich nicht bauen ließen, und von Bauten, die nicht zu ihren Plänen passten.</p><p>Heute planen und bauen vierzig Menschen unter einem Dach. Jedes Projekt hat eine Projektleitung, die selbst ans Telefon geht, einen Preis, der vor Baubeginn feststeht, und jede Woche einen Fotobericht.</p>'],

    'contacts' => ['Kontakt', '<p>:address<br>:phone<br>:email</p>'],

    'departments' => [
        'management' => 'Geschäftsführung',
        'engineers' => 'Ingenieure und Bauleitung',
    ],

    'people' => [
        'founder' => ['Geschäftsführerin, Tragwerksplanerin', 'Zwanzig Jahre Wohnhäuser, Schulen und Brücken.', '<p>:founder_first hat das Unternehmen gegründet und prüft bis heute jede statische Berechnung, bevor sie das Büro verlässt. Sie unterrichtet Holzbau an der Technischen Hochschule.</p>'],
        'director' => ['Technischer Leiter Bau', 'Hat mehr als hundert Gebäude übergeben.', '<p>:partner_first leitet die Baustellen. Er hat als Zimmermann angefangen und kennt jedes Gewerk auf dem Bau beim Namen.</p>'],
        'architect' => ['Leitende Architektin', 'Licht, Holz und Gebäude, die gut altern.'],
        'engineer' => ['Ingenieur für Gebäudetechnik', 'Wärmepumpen, Lüftung und niedrige Energiekosten.'],
        'site' => ['Bauleiter', 'Hält die Baustelle sicher, ordentlich und im Zeitplan.'],
        'estimator' => ['Kalkulatorin', 'Macht aus Plänen Preise, auf die Sie sich verlassen können.'],
    ],

    'projects' => [
        'library' => ['Erweiterung einer Bibliothek', 'Ein Lesesaal in Holzbauweise für eine Bibliothek aus den 1960er-Jahren, mit einer Glaswand zum Park.', ['Der neue Lesesaal vom Park aus', 'Im Lesesaal', 'Das Holztragwerk wird aufgerichtet']],
        'house' => ['Einfamilienhaus in Holzbauweise', 'Ein zweigeschossiges Haus für eine fünfköpfige Familie, gebaut in sieben Monaten.', ['Das Haus vom Garten aus', 'Das Wohnzimmer unter dem Dach', 'Der Rohbau im Gerüst']],
        'school' => ['Schulsporthalle', 'Neues Dach, neuer Boden und neue Lüftung für eine Schulsporthalle, alles in einem Sommer.', ['Die sanierte Halle vom Schulhof aus', 'Der neue Boden und die Fenster', 'Das Dach während der Sanierung']],
        'workshop' => ['Werkstatt und Büros', 'Eine Werkstatt mit Tageslicht durch ein Sheddach und ein dreigeschossiges Bürogebäude.', ['Die Werkstatt und das Bürogebäude', 'In der Werkstatt', 'Das Bürogebäude im Rohbau']],
    ],

    'news' => [
        'library' => ['Die Bibliothekserweiterung ist eröffnet', 'Der neue Lesesaal wurde pünktlich und im Budget an die Leserinnen und Leser übergeben.', '<p>Nach elf Monaten Bauzeit hat die Bibliothek einen neuen Lesesaal mit vierzig Plätzen und einer Glaswand zum Park. Der Betrieb im alten Gebäude lief die ganze Zeit weiter.</p>'],
        'heat-pumps' => ['Wärmepumpe: Was Sie vor dem Umstieg prüfen sollten', 'Dämmung, Heizkörper und Stromanschluss entscheiden, ob sich eine Wärmepumpe lohnt.', '<p>Eine Wärmepumpe arbeitet am besten in einem gut gedämmten Haus mit großen Heizkörpern oder Fußbodenheizung. Lassen Sie vor dem Kauf eine Heizlastberechnung erstellen: Wir machen sie im Rahmen eines Gebäudegutachtens.</p>'],
        'safety' => ['Ein Jahr ohne Arbeitsunfall mit Ausfallzeit', 'Auf unseren Baustellen gab es 365 Tage lang keinen Unfall, nach dem jemand ausfallen musste.', '<p>Tägliche Einweisungen, aufgeräumte Baustellen und das Recht für alle, die Arbeit zu stoppen, wenn sie eine Gefahr sehen: Das ist das ganze Geheimnis. Danke an jede einzelne Kolonne.</p>'],
        'apprentices' => ['Ausbildungsplätze für Zimmerer und Elektroniker', 'Vier Plätze zum nächsten Ausbildungsjahr, vom ersten Tag an vergütet.', '<p>Wir stellen vier Auszubildende ein: zwei Zimmerer und zwei Elektroniker. Sie arbeiten mit einer Patin oder einem Paten auf unseren Baustellen und gehen an einem Tag pro Woche zur Berufsschule.</p>'],
    ],

    'office' => ':brand, :district',
    'hours' => 'Montag bis Freitag, 8 bis 17 Uhr',

    'form' => [
        'name' => 'Angebotsanfrage',
        'button' => 'Angebot anfordern',
        'success' => 'Vielen Dank. Wir rufen Sie innerhalb eines Werktags zurück.',
        'fields' => [
            'name' => 'Ihr Name',
            'phone' => 'Telefon',
            'email' => 'E-Mail',
            'service' => 'Leistung',
            'area' => 'Fläche, m²',
            'message' => 'Kurz gesagt: Was haben Sie vor?',
            'consent' => 'Ich bin einverstanden, dass meine Angaben zur Beantwortung dieser Anfrage verwendet werden',
        ],
    ],

    'faq' => [
        'name' => 'Preise und Ablauf',
        'code' => 'so-arbeiten-wir',
        'questions' => [
            ['Ist der Termin vor Ort kostenlos?', 'Ja. Eine Ingenieurin oder ein Ingenieur kommt zu Ihnen, misst auf und hört sich an, was Sie brauchen; innerhalb einer Woche erhalten Sie ein schriftliches Angebot.'],
            ['Was kostet eine Planung?', 'Die Planung eines Einfamilienhauses beginnt bei :fee_design. Ein Gebäudegutachten mit schriftlichem Bericht kostet :fee_survey.'],
            ['Ist der Preis fest?', 'Ja. Der Preis im Vertrag ändert sich nur, wenn Sie die Leistung ändern, und jede Änderung wird vorher schriftlich vereinbart.'],
            ['Geben Sie eine Gewährleistung?', 'Fünf Jahre auf Tragwerk und Rohbau, zwei Jahre auf Ausbau und Gebäudetechnik, schriftlich.'],
        ],
    ],

    'reviews' => [
        [':name, Leiterin einer Stadtbibliothek', 'Die Bibliothek blieb die ganze Zeit geöffnet, und der Lesesaal war in der versprochenen Woche fertig.'],
        [':name, Inhaber einer Möbeltischlerei', 'Eine Ansprechperson für Planung, Genehmigung und Bau. Wir mussten nie jemandem hinterhertelefonieren.'],
        [':name und Familie', 'Unser Haus war nach sieben Monaten fertig, zum Preis im Vertrag.'],
    ],

    'legal' => [
        'impressum' => ['Impressum', '<p><strong>Mustertext für eine Demo-Website, keine Rechtsberatung.</strong> Lassen Sie Ihr Impressum für Ihr Unternehmen erstellen.</p><h2>Angaben gemäß § 5 DDG</h2><p>:brand<br>:address</p><p>Telefon: :phone<br>E-Mail: :email</p><p>Geschäftsführerin: :founder</p><p>Handelsregister: Amtsgericht Charlottenburg, HRB 000000 B (fiktiv)<br>Umsatzsteuer-Identifikationsnummer gemäß § 27a UStG: DE000000000 (fiktiv)</p><h2>Berufsrechtliche Angaben</h2><p>Die im Unternehmen tätigen Ingenieurinnen und Ingenieure sind Mitglieder der Baukammer Berlin. Es gelten das Berliner Architekten- und Baukammergesetz und die Berufsordnung der Baukammer Berlin.</p><h2>Verbraucherstreitbeilegung</h2><p>Wir sind nicht bereit und nicht verpflichtet, an Streitbeilegungsverfahren vor einer Verbraucherschlichtungsstelle teilzunehmen.</p>'],
        'datenschutz' => ['Datenschutzerklärung', '<p><strong>Mustertext für eine Demo-Website, keine Rechtsberatung.</strong> Lassen Sie Ihre Datenschutzerklärung für Ihr Unternehmen erstellen.</p><h2>Verantwortlicher</h2><p>:brand, :address, :email</p><h2>Angebotsanfrage</h2><p>Wenn Sie uns über das Formular schreiben, verarbeiten wir Name, Telefonnummer, E-Mail-Adresse und Ihre Angaben zum Bauvorhaben, um Ihre Anfrage zu beantworten und ein Angebot zu erstellen (Art. 6 Abs. 1 lit. b DSGVO). Wir löschen die Daten, wenn sie dafür nicht mehr erforderlich sind und keine gesetzliche Aufbewahrungspflicht besteht.</p><h2>Ihre Rechte</h2><p>Sie haben das Recht auf Auskunft, Berichtigung, Löschung, Einschränkung der Verarbeitung, Datenübertragbarkeit und Widerspruch sowie das Recht, sich bei einer Datenschutzaufsichtsbehörde zu beschweren, etwa bei der Berliner Beauftragten für Datenschutz und Informationsfreiheit.</p><h2>Karten</h2><p>Die Karten auf dieser Website werden von OpenStreetMap geladen, sobald Sie zu ihnen scrollen. Dabei wird Ihre IP-Adresse an die Server von OpenStreetMap übermittelt (Art. 6 Abs. 1 lit. f DSGVO).</p><h2>Cookies</h2><p>Diese Website setzt nur technisch notwendige Cookies.</p>'],
    ],
];
