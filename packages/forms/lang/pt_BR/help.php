<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

// Machine-translated from English; needs review by a native speaker.

/*
 * The built-in help of the forms' pages (see docs/module-help.md).
 */
return [
    'guide' => 'https://atrium.alve-soft.com/docs/forms',

    'groups' => [
        'forms' => 'Formulários que os visitantes preenchem no site, e o que eles enviam.',
    ],

    'pages' => [
        'forms' => [
            'summary' => 'Formulários do site: seus campos, para onde os envios vão por e-mail e um módulo onde podem gravar.',
            'about' => 'Um formulário é montado aqui uma vez e colocado em qualquer página pelo seu código. O que os visitantes enviam por ele fica guardado em “Envios” e vai por e-mail para os endereços em “Enviar os envios para”. Com “Gravar também em um módulo”, cada envio também vira um registro não publicado desse módulo.',
            'steps' => [
                'Clique em “Adicionar item” e dê ao formulário um nome e um código, como contact.',
                'Adicione campos em “Campos”: escolha um tipo e depois defina o rótulo e se é obrigatório.',
                'Preencha “Enviar os envios para” com os endereços que devem receber cada envio.',
                'Coloque o formulário em uma página: com “Inserir formulário ou trecho” no editor de texto, ou com o trecho de código em “No site”.',
            ],
            'empty' => 'Os formulários que você criar aparecem aqui. Um formulário aparece no site depois de ser colocado em uma página.',
            'related' => ['form_submissions', 'pages'],
        ],
        'form_submissions' => [
            'summary' => 'O que os visitantes enviaram pelos formulários do site, os mais recentes primeiro. Somente leitura.',
            'about' => 'Um envio guarda os campos com seus rótulos como estavam no momento do envio, a página de onde veio, o idioma, o endereço IP e o navegador. Quando o formulário grava em um módulo, “Registro” indica o registro criado, ou diz por que não há nenhum.',
            'steps' => [
                'Abra um envio para ler tudo o que foi enviado.',
                'Pesquise pelo nome do formulário para ver os envios de um só formulário.',
                'Para receber os envios por e-mail, preencha “Enviar os envios para” no formulário.',
            ],
            'empty' => 'Os envios aparecem aqui quando os visitantes enviam um formulário no site.',
            'related' => ['forms'],
        ],
    ],
];
