<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

// The engineering and construction company in Italian, written for Italy; the placeholders are explained in content/en.php.
return [
    'brand' => 'Bianchi Ferraresi Costruzioni S.r.l.',
    'company' => 'bf-costruzioni',

    'catalogue' => [
        'label' => 'Sito aziendale',
        'description' => 'Un’impresa di ingegneria e costruzioni: servizi, lavori realizzati con foto, il team, notizie, sedi sulla mappa, calcolatore dei costi e modulo di richiesta.',
    ],

    'labels' => [
        'atrium-stores::stores.module' => 'Sedi',
        'atrium-gallery::gallery.modules.albums' => 'Progetti',
        'atrium-gallery::gallery.site.title' => 'Progetti',
    ],

    'home' => [
        'name' => 'Home',
        'hero' => '<h1>Progettiamo e costruiamo a :city</h1><p>:brand progetta, costruisce e ristruttura case, scuole e luoghi di lavoro: un solo team dal primo schizzo alla consegna delle chiavi, un prezzo bloccato e tempi da rispettare, nero su bianco.</p>',
        'picture' => 'Disegno di un edificio in costruzione accanto a una gru a torre gialla',
        'estimate' => 'Richiedi un preventivo',
        'services' => 'I nostri servizi',
        'what' => '<h2>Che cosa facciamo</h2><p>La maggior parte dei clienti ha bisogno di due o tre di questi servizi insieme. Lei avrà un solo project manager per tutti.</p>',
        'more' => 'Scopri di più',
        'projects' => '<h2>Lavori realizzati</h2><p>Le foto dei nostri cantieri, dalle fondazioni al giorno dell’inaugurazione.</p>',
        'calculator' => '<h2>Quanto costerà?</h2><p>Una prima cifra in un minuto. Il prezzo al metro quadro comprende materiali e manodopera; il preventivo esatto arriva dopo un sopralluogo gratuito.</p>',
        'area' => 'Superficie, m²',
        'work' => 'Tipo di intervento',
        'works' => "Ristrutturazione leggera = :rate_light\nRistrutturazione completa = :rate_full\nNuova costruzione = :rate_new",
        'result' => 'Costo indicativo',
        'team' => '<h2>Le persone con cui lavorerà</h2>',
        'news' => '<h2>Notizie</h2>',
        'offices' => '<h2>Venga a trovarci</h2><p>:address<br>:phone<br>:email</p>',
        'form' => '<h2>Ci racconti il Suo progetto</h2><p>Un ingegnere La richiamerà entro un giorno lavorativo.</p>',
    ],

    'services' => ['Servizi', '<p>Cinque team sotto lo stesso tetto. Partiamo da ciò di cui ha bisogno e fin dal primo giorno assegniamo al lavoro le persone giuste.</p>'],

    'kinds' => [
        'design' => ['Progettazione e permessi', 'Rilievi, progettazione architettonica e strutturale e pratiche edilizie, curati dai nostri ingegneri.'],
        'construction' => ['Nuove costruzioni', 'Case, scuole ed edifici commerciali fino a cinque piani, a prezzo bloccato e con tempi garantiti.'],
        'renovation' => ['Ristrutturazioni e allestimenti', 'Uffici, negozi e abitazioni ristrutturati mentre Lei continua a lavorare o ad abitare accanto.'],
        'engineering' => ['Impianti', 'Riscaldamento, ventilazione, impianti idraulici ed elettrici: progettati, installati e mantenuti.'],
        'survey' => ['Perizie e verifiche', 'Lo stato di un edificio prima di acquistarlo, ricostruirlo o ampliarlo, in una relazione scritta.'],
    ],

    'about' => ['Chi siamo', '<p>:founder e :partner hanno fondato :brand nel :founded: un’ingegnera e un costruttore stanchi di progetti impossibili da realizzare e di edifici che non somigliavano ai loro progetti.</p><p>Oggi quaranta persone progettano e costruiscono sotto lo stesso tetto. Ogni progetto ha un solo responsabile che risponde al telefono, un prezzo fissato prima dell’inizio dei lavori e un report fotografico ogni settimana.</p>'],

    'contacts' => ['Contatti', '<p>:address<br>:phone<br>:email</p>'],

    'departments' => [
        'management' => 'Direzione',
        'engineers' => 'Ingegneri e capicantiere',
    ],

    'people' => [
        'founder' => ['Amministratrice delegata, ingegnera strutturista', 'Vent’anni di case, scuole e ponti.', '<p>:founder_first ha fondato l’impresa e controlla ancora ogni calcolo strutturale prima che esca dall’ufficio. Insegna costruzioni in legno all’istituto tecnico superiore.</p>'],
        'director' => ['Direttore tecnico di cantiere', 'Ha consegnato più di cento edifici.', '<p>:partner_first guida i cantieri. Ha cominciato come carpentiere e conosce per nome ogni mestiere di un cantiere.</p>'],
        'architect' => ['Architetta capoprogetto', 'Luce, legno ed edifici che invecchiano bene.'],
        'engineer' => ['Ingegnere impiantista', 'Pompe di calore, ventilazione e bollette leggere.'],
        'site' => ['Capocantiere', 'Tiene il cantiere sicuro, in ordine e nei tempi.'],
        'estimator' => ['Responsabile preventivi', 'Trasforma i disegni in prezzi su cui contare.'],
    ],

    'projects' => [
        'library' => ['Ampliamento della biblioteca', 'Una sala di lettura in legno aggiunta a una biblioteca degli anni Sessanta, con una parete vetrata sul parco.', ['La nuova sala di lettura vista dal parco', 'L’interno della sala di lettura', 'Il montaggio della struttura in legno']],
        'house' => ['Casa familiare in legno', 'Una casa su due piani per una famiglia di cinque persone, costruita in sette mesi.', ['La casa vista dal giardino', 'Il soggiorno sotto il tetto', 'La struttura sotto i ponteggi']],
        'school' => ['Palestra scolastica', 'Nuovo tetto, nuovo pavimento e nuova ventilazione per la palestra di una scuola, in una sola estate.', ['La palestra ristrutturata vista dal cortile', 'Il nuovo pavimento e le finestre', 'Il tetto in rifacimento']],
        'workshop' => ['Laboratorio e uffici', 'Un laboratorio illuminato da una copertura a shed e una palazzina uffici di tre piani.', ['Il laboratorio e la palazzina uffici', 'L’interno del laboratorio', 'La palazzina uffici in costruzione']],
    ],

    'news' => [
        'library' => ['L’ampliamento della biblioteca è aperto', 'La nuova sala di lettura è stata aperta al pubblico nei tempi e nel budget previsti.', '<p>Dopo undici mesi di lavori la biblioteca ha una nuova sala di lettura con quaranta posti e una parete vetrata sul parco. Per tutta la durata del cantiere i lettori hanno continuato a usare il vecchio edificio.</p>'],
        'heat-pumps' => ['Pompe di calore: che cosa verificare prima di passare', 'Isolamento, radiatori e potenza elettrica decidono se una pompa di calore conviene.', '<p>Una pompa di calore rende al meglio in una casa ben isolata, con radiatori grandi o riscaldamento a pavimento. Prima di acquistarla chieda un calcolo delle dispersioni termiche: lo eseguiamo nell’ambito di una perizia sull’edificio.</p>'],
        'safety' => ['Un anno senza infortuni', 'I nostri cantieri hanno superato 365 giorni senza un infortunio che abbia tenuto qualcuno lontano dal lavoro.', '<p>Un briefing ogni mattina, cantieri in ordine e il diritto di fermare i lavori per chiunque veda un pericolo: tutto qui il segreto. Grazie a tutte le nostre squadre.</p>'],
        'apprentices' => ['Apprendistato per carpentieri ed elettricisti', 'Quattro posti per il prossimo anno scolastico, retribuiti dal primo giorno.', '<p>Cerchiamo quattro apprendisti: due carpentieri e due elettricisti. Lavoreranno nei nostri cantieri affiancati da un tutor e frequenteranno l’istituto tecnico un giorno alla settimana.</p>'],
    ],

    'office' => ':brand, :district',
    'hours' => 'Dal lunedì al venerdì, dalle 8 alle 17',

    'form' => [
        'name' => 'Richiesta di preventivo',
        'button' => 'Richiedi un preventivo',
        'success' => 'Grazie. Un ingegnere La chiamerà entro un giorno lavorativo.',
        'fields' => [
            'name' => 'Nome e cognome',
            'phone' => 'Telefono',
            'email' => 'E-mail',
            'service' => 'Servizio',
            'area' => 'Superficie, m²',
            'message' => 'In breve, che cosa ha in programma?',
            'consent' => 'Acconsento all’uso dei miei dati per rispondere a questa richiesta',
        ],
    ],

    'faq' => [
        'name' => 'Prezzi e metodo di lavoro',
        'code' => 'come-lavoriamo',
        'questions' => [
            ['Il sopralluogo è gratuito?', 'Sì. Un ingegnere viene sul posto, prende le misure e ascolta le Sue esigenze; entro una settimana riceve un preventivo scritto.'],
            ['Quanto costa un progetto?', 'Il progetto di una casa parte da :fee_design. Una perizia sull’edificio con relazione scritta costa :fee_survey.'],
            ['Il prezzo è bloccato?', 'Sì. Il prezzo del contratto cambia solo se Lei modifica i lavori, e ogni variante viene concordata per iscritto prima di essere eseguita.'],
            ['Date una garanzia?', 'Sì, per iscritto: dieci anni sulle strutture e due anni su finiture e impianti, come prevede il codice civile.'],
        ],
    ],

    'reviews' => [
        [':name, direttrice di una biblioteca comunale', 'La biblioteca è rimasta aperta per tutto il tempo e la sala di lettura era pronta nella settimana promessa.'],
        [':name, titolare di un mobilificio', 'Un solo referente per progetto, permessi e cantiere. Non abbiamo mai dovuto rincorrere nessuno.'],
        [':name e famiglia', 'La nostra casa è stata finita in sette mesi, al prezzo del contratto.'],
    ],

    'legal' => [
        'note-legali' => ['Note legali', '<p><strong>Testo di esempio per un sito dimostrativo, non costituisce consulenza legale.</strong> Le note legali della Sua impresa vanno redatte su misura da un professionista.</p><h2>Titolare del sito</h2><p>Informazioni rese ai sensi dell’art. 7 del d.lgs. 9 aprile 2003, n. 70.</p><p>:brand, società a responsabilità limitata<br>:address</p><p>Telefono: :phone<br>E-mail: :email<br>PEC: indicare qui l’indirizzo di posta elettronica certificata</p><p>Capitale sociale € 50.000 i.v. (fittizio) – Registro delle imprese di Bologna, REA BO-000000 (fittizio) – P.IVA 00000000000 (fittizia)</p><h2>Qualificazione</h2><p>Per i lavori pubblici indicare qui l’eventuale attestazione SOA dell’impresa, con categorie e classifiche, ai sensi del Codice dei contratti pubblici (d.lgs. 31 marzo 2023, n. 36).</p><h2>Garanzie e assicurazione</h2><p>L’impresa risponde delle opere secondo gli artt. 1667 e 1669 del codice civile ed è coperta da polizza di responsabilità civile verso terzi. Indicare qui la compagnia assicuratrice e il numero di polizza.</p>'],
        'privacy' => ['Informativa privacy', '<p><strong>Testo di esempio per un sito dimostrativo, non costituisce consulenza legale.</strong> L’informativa della Sua impresa va redatta su misura da un professionista.</p><h2>Titolare del trattamento</h2><p>:brand, :address. Per qualsiasi domanda sui Suoi dati: :email.</p><h2>Dati trattati e finalità</h2><p>Quando invia la richiesta di preventivo riceviamo nome, numero di telefono, indirizzo e-mail e la descrizione del Suo progetto. Li usiamo esclusivamente per rispondere alla richiesta e preparare il preventivo (misure precontrattuali, art. 6, par. 1, lett. b, del GDPR) e li cancelliamo quando non servono più.</p><h2>I Suoi diritti</h2><p>Può chiedere l’accesso ai Suoi dati, la rettifica, la cancellazione, la limitazione del trattamento e la portabilità, oppure opporsi al trattamento, scrivendo a :email (artt. 15–22 del GDPR). Ha inoltre il diritto di proporre reclamo al Garante per la protezione dei dati personali, secondo il Codice privacy (d.lgs. 196/2003, come modificato dal d.lgs. 101/2018).</p><h2>Mappe</h2><p>Le mappe di questo sito vengono caricate dai server di OpenStreetMap quando Lei scorre la pagina fino a esse; in quel momento il Suo indirizzo IP viene trasmesso alla OpenStreetMap Foundation.</p><h2>Cookie</h2><p>Questo sito utilizza soltanto cookie tecnici, necessari al suo funzionamento.</p>'],
    ],
];
