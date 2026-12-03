<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

// Machine-translated from English; needs review by a native speaker.

/*
 * The built-in help of the FAQ's pages (see docs/module-help.md).
 */
return [
    'guide' => 'https://atrium.alve-soft.com/docs/modules/faq',

    'groups' => [
        'faq' => 'Perguntas e respostas para os visitantes, agrupadas por tema, com uma página de FAQ no site.',
    ],

    'pages' => [
        'faq_categories' => [
            'summary' => 'Os temas em que as perguntas são agrupadas, como Entrega ou Pagamento. Cada um tem sua página.',
            'about' => 'Uma categoria reúne perguntas e tem uma página própria no site, no endereço do seu código. A página de FAQ lista todas as categorias ativas com suas perguntas, na ordem definida em “Ordem”.',
            'steps' => [
                'Adicione uma categoria com um nome, como Entrega.',
                'Defina a ordem em que as categorias aparecem.',
                'Abra “Perguntas do FAQ” e adicione as perguntas desta categoria.',
            ],
            'empty' => 'As categorias que você adicionar aparecem aqui. Toda pergunta pertence a uma, então comece por uma categoria.',
            'related' => ['faq_questions'],
        ],
        'faq_questions' => [
            'summary' => 'As perguntas e suas respostas, cada uma em uma categoria, mostradas nas páginas de FAQ do site.',
            'about' => 'Uma pergunta aparece no site quando ela e a sua categoria estão ativas, e em um idioma quando a pergunta e a resposta estão escritas nele. A visualização “Kanban” mostra uma coluna para cada categoria: arraste um cartão para mover a pergunta.',
            'steps' => [
                'Crie primeiro uma categoria, se não houver nenhuma.',
                'Adicione uma pergunta: a pergunta, a resposta e a categoria.',
                'Defina a ordem das perguntas dentro de uma categoria.',
            ],
            'empty' => 'As perguntas aparecem aqui depois de adicionadas. Cada uma precisa de uma categoria, então crie uma primeiro.',
            'related' => ['faq_categories'],
        ],
    ],
];
