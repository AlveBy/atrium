<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

// The engineering and construction company in Portuguese, written for Brazil; the placeholders are explained in content/en.php.
return [
    'brand' => 'Viga e Baldrame Engenharia e Construções Ltda.',
    'company' => 'vigabaldrame',

    'catalogue' => [
        'label' => 'Site institucional',
        'description' => 'Uma empresa de engenharia e construção: serviços, obras concluídas com fotos, a equipe, notícias, escritórios no mapa, uma calculadora de custos e um formulário de orçamento.',
    ],

    'labels' => [
        'atrium-stores::stores.module' => 'Escritórios',
        'atrium-gallery::gallery.modules.albums' => 'Obras',
        'atrium-gallery::gallery.site.title' => 'Obras',
    ],

    'home' => [
        'name' => 'Início',
        'hero' => '<h1>Projetamos e construímos em :city</h1><p>A :brand projeta, constrói e reforma casas, escolas e locais de trabalho: uma única equipe do primeiro esboço à entrega das chaves, com preço fechado e um prazo que você pode cobrar.</p>',
        'picture' => 'Desenho de um prédio em construção ao lado de uma grua amarela',
        'estimate' => 'Pedir orçamento',
        'services' => 'Nossos serviços',
        'what' => '<h2>O que fazemos</h2><p>A maioria dos clientes precisa de dois ou três desses serviços ao mesmo tempo. Você tem um único gerente de projeto para todos eles.</p>',
        'more' => 'Saiba mais',
        'projects' => '<h2>Obras concluídas</h2><p>Fotos do nosso trabalho, da fundação ao dia da inauguração.</p>',
        'calculator' => '<h2>Quanto vai custar?</h2><p>Um primeiro valor em um minuto. O preço por metro quadrado inclui material e mão de obra; o orçamento exato vem depois de uma visita gratuita ao local.</p>',
        'area' => 'Área construída, m²',
        'work' => 'Tipo de obra',
        'works' => "Reforma leve = :rate_light\nReforma completa = :rate_full\nConstrução nova = :rate_new",
        'result' => 'Custo aproximado',
        'team' => '<h2>As pessoas com quem você vai trabalhar</h2>',
        'news' => '<h2>Notícias</h2>',
        'offices' => '<h2>Venha nos visitar</h2><p>:address<br>:phone<br>:email</p>',
        'form' => '<h2>Conte-nos sobre o seu projeto</h2><p>Um engenheiro retorna sua ligação em até um dia útil.</p>',
    ],

    'services' => ['Serviços', '<p>Cinco equipes sob o mesmo teto. Partimos do que você precisa e colocamos as pessoas certas no seu projeto desde o primeiro dia.</p>'],

    'kinds' => [
        'design' => ['Projetos e alvarás', 'Levantamentos, projeto arquitetônico e estrutural e a aprovação na prefeitura, feitos pelos nossos próprios engenheiros.'],
        'construction' => ['Construção nova', 'Casas, escolas e prédios comerciais de até cinco andares, com preço e prazo fechados.'],
        'renovation' => ['Reformas e acabamentos', 'Escritórios, lojas e residências reformados enquanto você continua trabalhando ou morando por perto.'],
        'engineering' => ['Instalações prediais', 'Climatização, ventilação, hidráulica e elétrica: projetadas, instaladas e mantidas.'],
        'survey' => ['Vistorias e laudos', 'O estado de um imóvel antes de comprar, reconstruir ou ampliar, em um laudo por escrito.'],
    ],

    'about' => ['Quem somos', '<p>:founder e :partner fundaram a :brand em :founded: uma engenheira e um construtor cansados de projetos que não podiam ser construídos e de obras que não correspondiam aos projetos.</p><p>Hoje são quarenta pessoas projetando e construindo sob o mesmo teto. Cada obra tem um responsável que atende o telefone, um preço fechado antes do início e um relatório com fotos toda semana.</p>'],

    'contacts' => ['Contato', '<p>:address<br>:phone<br>:email</p>'],

    'departments' => [
        'management' => 'Diretoria',
        'engineers' => 'Engenheiros e mestres de obras',
    ],

    'people' => [
        'founder' => ['Diretora-geral, engenheira de estruturas', 'Vinte anos de casas, escolas e pontes.', '<p>:founder_first fundou a empresa e ainda confere cada cálculo estrutural antes que ele saia do escritório. Ela dá aulas de estruturas de madeira na escola técnica.</p>'],
        'director' => ['Diretor de obras', 'Já entregou mais de cem edificações.', '<p>:partner_first comanda os canteiros. Ele começou como carpinteiro e conhece pelo nome cada ofício de uma obra.</p>'],
        'architect' => ['Arquiteta responsável', 'Luz, madeira e construções que envelhecem bem.'],
        'engineer' => ['Engenheiro de instalações', 'Bombas de calor, ventilação e contas de energia mais baixas.'],
        'site' => ['Mestre de obras', 'Mantém o canteiro seguro, organizado e dentro do prazo.'],
        'estimator' => ['Orçamentista', 'Transforma projetos em preços em que você pode confiar.'],
    ],

    'projects' => [
        'library' => ['Ampliação de biblioteca', 'Uma sala de leitura em madeira acrescentada a uma biblioteca dos anos 1960, com uma parede de vidro voltada para o parque.', ['A nova sala de leitura vista do parque', 'O interior da sala de leitura', 'A montagem da estrutura de madeira']],
        'house' => ['Casa de madeira para uma família', 'Um sobrado para uma família de cinco pessoas, construído em sete meses.', ['A casa vista do jardim', 'A sala de estar sob o telhado', 'A estrutura entre andaimes']],
        'school' => ['Ginásio de uma escola', 'Cobertura, piso e ventilação novos para o ginásio de uma escola, feitos durante as férias.', ['O ginásio reformado visto do pátio', 'O piso novo e as janelas', 'A cobertura em reforma']],
        'workshop' => ['Oficina e escritórios', 'Uma oficina iluminada por um telhado em shed e um prédio de escritórios de três andares.', ['A oficina e o prédio de escritórios', 'O interior da oficina', 'O prédio de escritórios em construção']],
    ],

    'news' => [
        'library' => ['A ampliação da biblioteca foi inaugurada', 'A nova sala de leitura abriu para o público no prazo e dentro do orçamento.', '<p>Depois de onze meses de obra, a biblioteca ganhou uma sala de leitura com quarenta lugares e uma parede de vidro voltada para o parque. Os leitores continuaram usando o prédio antigo durante todo esse tempo.</p>'],
        'heat-pumps' => ['Bomba de calor: o que verificar antes de trocar', 'O isolamento, os radiadores e a entrada de energia decidem se uma bomba de calor compensa.', '<p>Uma bomba de calor funciona melhor em uma casa bem isolada, com radiadores grandes ou piso aquecido. Antes de comprar, peça um cálculo de perdas térmicas: fazemos isso como parte da vistoria do imóvel.</p>'],
        'safety' => ['Um ano sem acidentes com afastamento', 'Nossos canteiros completaram 365 dias sem nenhum acidente que afastasse alguém do trabalho.', '<p>Diálogos de segurança todos os dias, canteiros organizados e o direito de qualquer pessoa parar o serviço ao ver um risco: esse é todo o segredo. Obrigado a cada uma das nossas equipes.</p>'],
        'apprentices' => ['Vagas de aprendiz para carpinteiros e eletricistas', 'Quatro vagas para o próximo ano letivo, remuneradas desde o primeiro dia.', '<p>Vamos contratar quatro aprendizes: dois carpinteiros e dois eletricistas. Eles trabalham nas nossas obras com um tutor e estudam na escola técnica um dia por semana.</p>'],
    ],

    'office' => ':brand, :district',
    'hours' => 'De segunda a sexta, das 8h às 17h',

    'form' => [
        'name' => 'Pedido de orçamento',
        'button' => 'Pedir orçamento',
        'success' => 'Obrigado. Um engenheiro vai ligar para você em até um dia útil.',
        'fields' => [
            'name' => 'Seu nome',
            'phone' => 'Telefone',
            'email' => 'E-mail',
            'service' => 'Serviço',
            'area' => 'Área construída, m²',
            'message' => 'Em poucas palavras, o que você está planejando?',
            'consent' => 'Concordo com o uso dos meus dados para responder a este pedido',
        ],
    ],

    'faq' => [
        'name' => 'Preços e como trabalhamos',
        'code' => 'como-trabalhamos',
        'questions' => [
            ['A visita ao local é gratuita?', 'Sim. Um engenheiro vai até o local, faz as medições e ouve o que você precisa; você recebe um orçamento por escrito em até uma semana.'],
            ['Quanto custa um projeto?', 'O projeto de uma casa custa a partir de :fee_design. Uma vistoria do imóvel com laudo por escrito custa :fee_survey.'],
            ['O preço é fechado?', 'Sim. O preço do contrato só muda se você mudar a obra, e cada alteração é combinada por escrito antes de ser feita.'],
            ['Vocês dão garantia?', 'Cinco anos para a estrutura e dois anos para acabamentos e instalações, por escrito.'],
        ],
    ],

    'reviews' => [
        [':name, diretora de uma biblioteca pública', 'A biblioteca ficou aberta o tempo todo, e a sala de leitura ficou pronta na semana prometida.'],
        [':name, dono de uma marcenaria', 'Um único responsável pelo projeto, pelas licenças e pela obra. Nunca precisamos correr atrás de ninguém.'],
        [':name e família', 'Nossa casa ficou pronta em sete meses, pelo preço do contrato.'],
    ],

    'legal' => [
        'politica-de-privacidade' => ['Política de Privacidade', '<p><strong>Texto de exemplo para um site de demonstração; não é orientação jurídica.</strong> Peça a um profissional a política de privacidade da sua própria empresa.</p><h2>Quem somos</h2><p>:brand, CNPJ 00.000.000/0001-00 (fictício), empresa registrada no CREA-PR sob o n.º 00000 (fictício), com sede em :address. Telefone: :phone.</p><h2>Encarregado de dados</h2><p>Dúvidas sobre o tratamento dos seus dados pessoais podem ser enviadas ao nosso encarregado pelo e-mail :email.</p><h2>Quais dados coletamos e por quê</h2><p>Quando você envia o pedido de orçamento, recebemos seu nome, telefone, e-mail e o que você escreveu sobre o seu projeto. Usamos esses dados apenas para responder ao seu pedido e preparar o orçamento, com base no art. 7º, inciso V, da Lei Geral de Proteção de Dados Pessoais (Lei n.º 13.709/2018 – LGPD). Se não fecharmos contrato, os dados são eliminados quando deixam de ser necessários; se fecharmos, eles são guardados pelo prazo exigido por lei.</p><h2>Seus direitos</h2><p>Você pode pedir a confirmação de que tratamos seus dados, o acesso a eles, a correção, a anonimização, a portabilidade e a eliminação, além de informações sobre com quem eles são compartilhados (art. 18 da LGPD). Também pode apresentar reclamação à Autoridade Nacional de Proteção de Dados (ANPD).</p><h2>Mapas</h2><p>Os mapas deste site são carregados do OpenStreetMap quando você rola a página até eles; nesse momento, o seu navegador informa o seu endereço IP aos servidores do OpenStreetMap.</p><h2>Cookies</h2><p>Este site usa apenas os cookies necessários para funcionar.</p>'],
    ],
];
