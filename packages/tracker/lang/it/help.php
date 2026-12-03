<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

// Machine-translated from English; needs review by a native speaker.

/*
 * The built-in help of the tracker's pages (see docs/module-help.md).
 */
return [
    'guide' => 'https://atrium.alve-soft.com/docs/tracker',

    'groups' => [
        'tracker' => 'Attività per chi lavora nel pannello: progetti, una board e gli elenchi che descrivono un’attività.',
    ],

    'pages' => [
        'tracker_projects' => [
            'summary' => 'I progetti contengono le attività; ognuno ha una chiave che numera le sue attività (SHOP-1, SHOP-2).',
            'about' => 'Un progetto raggruppa le attività di un lavoro. Ha un responsabile e dei membri: se i membri sono indicati, le sue attività possono essere assegnate solo a loro. Un progetto archiviato non accetta nuove attività, e quelle vecchie restano.',
            'steps' => [
                'Crea un progetto e dagli una chiave breve in lettere maiuscole, come SHOP.',
                'Scegli il responsabile e, se ci lavorano solo alcuni amministratori, i membri.',
                'Apri «Attività» e aggiungi la prima attività al progetto.',
            ],
            'empty' => 'I progetti che crei compaiono qui. Ogni attività appartiene a uno di essi, quindi inizia da un progetto.',
            'related' => ['tracker_tasks', 'tracker_statuses'],
        ],
        'tracker_tasks' => [
            'summary' => 'Il lavoro vero e proprio: chi fa cosa, entro quando e a che punto è. Si vede anche come board.',
            'about' => 'Un’attività vive in un progetto e ha un tipo, uno stato, una priorità e un assegnatario. La sua scheda «Commenti e cronologia» conserva ciò che è stato detto e ogni cambio di stato, assegnatario e priorità. Il pulsante «Le mie attività» mostra ciò che è assegnato a te e non è ancora fatto.',
            'steps' => [
                'Crea prima un progetto, se non ce n’è nessuno.',
                'Aggiungi un’attività: un titolo, il progetto e chi la svolge.',
                'Spostala tra gli stati man mano che il lavoro procede, nel modulo di modifica o sulla board.',
            ],
            'empty' => 'Le attività compaiono qui dopo averle aggiunte. Ognuna richiede un progetto, quindi creane prima uno.',
            'related' => ['tracker_projects', 'tracker_statuses', 'tracker_issue_types', 'tracker_priorities', 'tracker_resolutions', 'tracker_comments'],
        ],
        'tracker_statuses' => [
            'summary' => 'Le fasi che attraversa un’attività, come «Da fare», «In corso» e «Fatto». Usate dalle attività e dalla board.',
            'about' => 'Ogni attività si trova in uno stato, e la board ha una colonna per ciascuno. Uno stato appartiene a una categoria (da fare, in corso, fatto): uno della categoria «fatto» chiude l’attività, qualunque sia il suo nome. Lo stato segnato come «Predefinito» è quello che riceve una nuova attività.',
            'steps' => [
                'Tieni i quattro stati predefiniti, o rinominali con le parole del tuo team.',
                'Aggiungi le fasi che ti servono, nell’ordine in cui procede il lavoro, e scegli la categoria di ciascuna.',
                'Segna come «Predefinito» quello da cui partono le nuove attività.',
            ],
            'empty' => 'Qui compaiono le fasi di un’attività. Le attività e la board richiedono almeno uno stato.',
            'related' => ['tracker_tasks', 'tracker_resolutions'],
        ],
        'tracker_issue_types' => [
            'summary' => 'Tipi di attività, come «Attività», «Bug», «Storia», «Epic» e «Sottoattività». Si sceglie su ogni attività.',
            'about' => 'Un tipo dice che genere di lavoro è un’attività. Un tipo segnato «Senza padre» (l’epic) sta in cima; uno segnato «Serve un padre» (la sottoattività) appartiene sempre a un’altra attività. Il tipo segnato «Predefinito» è quello che riceve una nuova attività.',
            'steps' => [
                'Tieni i tipi predefiniti o rinominali.',
                'Aggiungi i tuoi tipi di lavoro, se quelli predefiniti non bastano.',
                'Segna il più comune come «Predefinito».',
            ],
            'empty' => 'Qui compaiono i tipi di attività. Ogni attività ha un tipo, quindi tienine almeno uno.',
            'related' => ['tracker_tasks'],
        ],
        'tracker_priorities' => [
            'summary' => 'Quanto è urgente un’attività, da «Più bassa» a «Più alta», ognuna con la sua freccia.',
            'about' => 'La priorità aiuta il team a decidere cosa fare prima. Ognuna ha un simbolo mostrato prima del nome, così non si distingue mai solo dal colore. La priorità segnata «Predefinito» è quella che riceve una nuova attività.',
            'steps' => [
                'Tieni le cinque priorità predefinite, o rinominale.',
                'Ordinale dalla meno urgente alla più urgente.',
                'Segna quella abituale come «Predefinito».',
            ],
            'empty' => 'Qui compaiono le priorità. Ogni attività ne ha una, quindi tienine almeno una.',
            'related' => ['tracker_tasks'],
        ],
        'tracker_resolutions' => [
            'summary' => 'Perché un’attività è stata chiusa: fatta, non verrà fatta, duplicata, non riproducibile.',
            'about' => 'Uno stato dice dove si trova un’attività; una risoluzione dice come è finita. Si sceglie a mano quando un’attività viene chiusa, così l’elenco delle attività chiuse distingue il lavoro finito da quello abbandonato.',
            'steps' => [
                'Tieni le risoluzioni predefinite o rinominale.',
                'Aggiungi gli esiti che usa il tuo team.',
            ],
            'empty' => 'Qui compaiono i modi in cui un’attività può finire.',
            'related' => ['tracker_tasks', 'tracker_statuses'],
        ],
        'tracker_comments' => [
            'summary' => 'Tutti i commenti di tutte le attività, in un unico elenco in sola lettura.',
            'about' => 'I commenti si scrivono su un’attività, nella sua scheda «Commenti e cronologia», e non si possono modificare in seguito. Questo elenco li raccoglie da tutte le attività, per ritrovare ciò che è stato detto.',
            'steps' => [
                'Apri un’attività e scrivi in «Nuovo commento», poi salva l’attività.',
                'Torna qui per cercare nei commenti di tutte le attività.',
            ],
            'empty' => 'Qui compaiono i commenti scritti sulle attività.',
            'related' => ['tracker_tasks'],
        ],
    ],
];
