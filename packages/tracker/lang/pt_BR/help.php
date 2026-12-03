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
        'tracker' => 'Tarefas para quem trabalha no painel: projetos, um quadro e as listas que descrevem uma tarefa.',
    ],

    'pages' => [
        'tracker_projects' => [
            'summary' => 'Os projetos reúnem tarefas; cada um tem uma chave que numera suas tarefas (SHOP-1, SHOP-2).',
            'about' => 'Um projeto agrupa as tarefas de um trabalho. Ele tem um responsável e membros: quando há membros definidos, suas tarefas só podem ser atribuídas a eles. Um projeto arquivado não aceita novas tarefas, e as antigas permanecem.',
            'steps' => [
                'Crie um projeto e dê a ele uma chave curta em letras maiúsculas, como SHOP.',
                'Escolha o responsável e, se só alguns administradores trabalham nele, os membros.',
                'Abra “Tarefas” e adicione a primeira tarefa ao projeto.',
            ],
            'empty' => 'Os projetos que você criar aparecem aqui. Toda tarefa pertence a um deles, então comece por um projeto.',
            'related' => ['tracker_tasks', 'tracker_statuses'],
        ],
        'tracker_tasks' => [
            'summary' => 'O trabalho em si: quem faz o quê, até quando e em que pé está. Também aparece como quadro.',
            'about' => 'Uma tarefa vive em um projeto e tem tipo, status, prioridade e responsável. A aba “Comentários e histórico” guarda o que foi dito e cada mudança de status, responsável e prioridade. O botão “Minhas tarefas” mostra o que foi atribuído a você e ainda não está concluído.',
            'steps' => [
                'Crie primeiro um projeto, se não houver nenhum.',
                'Adicione uma tarefa: um título, o projeto e quem vai fazê-la.',
                'Mova-a pelos status conforme o trabalho avança, no formulário ou no quadro.',
            ],
            'empty' => 'As tarefas aparecem aqui depois de adicionadas. Cada uma precisa de um projeto, então crie um primeiro.',
            'related' => ['tracker_projects', 'tracker_statuses', 'tracker_issue_types', 'tracker_priorities', 'tracker_resolutions', 'tracker_comments'],
        ],
        'tracker_statuses' => [
            'summary' => 'As etapas por que uma tarefa passa, como “A fazer”, “Em andamento” e “Concluída”. Usadas pelas tarefas e pelo quadro.',
            'about' => 'Toda tarefa está em um status, e o quadro tem uma coluna para cada um. Um status pertence a uma categoria (a fazer, em andamento, concluída): um status da categoria concluída fecha a tarefa, seja qual for o nome dele. O status marcado como “Padrão” é o que uma tarefa nova recebe.',
            'steps' => [
                'Mantenha os quatro status que vêm prontos, ou renomeie-os com as palavras da sua equipe.',
                'Adicione as etapas de que precisar, na ordem em que o trabalho anda, e escolha a categoria de cada uma.',
                'Marque como “Padrão” aquele em que as tarefas novas começam.',
            ],
            'empty' => 'As etapas de uma tarefa aparecem aqui. As tarefas e o quadro precisam de pelo menos um status.',
            'related' => ['tracker_tasks', 'tracker_resolutions'],
        ],
        'tracker_issue_types' => [
            'summary' => 'Tipos de tarefa, como “Tarefa”, “Bug”, “História”, “Épico” e “Subtarefa”. Escolhidos em cada tarefa.',
            'about' => 'Um tipo diz que tipo de trabalho uma tarefa é. Um tipo marcado como “Sem pai” (o épico) fica no topo; um marcado como “Precisa de um pai” (a subtarefa) sempre pertence a outra tarefa. O tipo marcado como “Padrão” é o que uma tarefa nova recebe.',
            'steps' => [
                'Mantenha os tipos que vêm prontos ou renomeie-os.',
                'Adicione seus próprios tipos de trabalho, se os que vêm prontos não bastarem.',
                'Marque o mais comum como “Padrão”.',
            ],
            'empty' => 'Os tipos de tarefa aparecem aqui. Toda tarefa tem um tipo, então mantenha pelo menos um.',
            'related' => ['tracker_tasks'],
        ],
        'tracker_priorities' => [
            'summary' => 'O quanto uma tarefa é urgente, de “Mais baixa” a “Mais alta”, cada uma com sua seta.',
            'about' => 'A prioridade ajuda a equipe a decidir o que fazer primeiro. Cada uma tem um símbolo mostrado antes do nome, para que nunca seja reconhecida só pela cor. A prioridade marcada como “Padrão” é a que uma tarefa nova recebe.',
            'steps' => [
                'Mantenha as cinco prioridades que vêm prontas, ou renomeie-as.',
                'Ordene-as da menos urgente para a mais urgente.',
                'Marque a mais usada como “Padrão”.',
            ],
            'empty' => 'As prioridades aparecem aqui. Toda tarefa tem uma, então mantenha pelo menos uma.',
            'related' => ['tracker_tasks'],
        ],
        'tracker_resolutions' => [
            'summary' => 'Por que uma tarefa foi fechada: concluída, não será feita, duplicada, não reproduzível.',
            'about' => 'Um status diz onde uma tarefa está; uma resolução diz como ela terminou. Ela é escolhida à mão quando a tarefa é fechada, para que a lista de tarefas fechadas separe o trabalho concluído do trabalho abandonado.',
            'steps' => [
                'Mantenha as resoluções que vêm prontas ou renomeie-as.',
                'Adicione os desfechos que a sua equipe usa.',
            ],
            'empty' => 'As formas como uma tarefa pode terminar aparecem aqui.',
            'related' => ['tracker_tasks', 'tracker_statuses'],
        ],
        'tracker_comments' => [
            'summary' => 'Todos os comentários de todas as tarefas, em uma única lista somente leitura.',
            'about' => 'Os comentários são escritos em uma tarefa, na aba “Comentários e histórico”, e não podem ser alterados depois. Esta lista os reúne de todas as tarefas, para encontrar o que foi dito.',
            'steps' => [
                'Abra uma tarefa e escreva em “Novo comentário”, depois salve a tarefa.',
                'Volte aqui para pesquisar os comentários de todas as tarefas.',
            ],
            'empty' => 'Os comentários escritos nas tarefas aparecem aqui.',
            'related' => ['tracker_tasks'],
        ],
    ],
];
