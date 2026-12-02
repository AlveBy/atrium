<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

/*
 * The engineering and construction company in English, written for the
 * United States.
 *
 * When English is the installer's language, the company is an American one:
 * `brand` and `company` name it, and `legal` gives its privacy page. In any
 * other installation these texts are the English version of that country's
 * company, so they speak of it through placeholders the seeder fills in:
 *
 *   :brand        the company's name        :city      its city
 *   :founder      the managing director     :founder_first
 *   :partner      the construction director :partner_first
 *   :founded      the year it was founded   :phone, :email, :address
 *   :fee_design   a design project, from    :fee_survey  a building survey
 *   :rate_light, :rate_full, :rate_new      the calculator's prices of a
 *                                           square metre, as plain numbers
 *
 * Prices are amounts of the country's currency, written its way.
 */
return [
    'brand' => 'Corbel and Joist Builders',
    'company' => 'corbeljoist',

    'catalogue' => [
        'label' => 'Company website',
        'description' => 'An engineering and construction company: services, finished projects with photos, the team, news, offices on the map, a cost calculator and a request form.',
    ],

    'labels' => [
        'atrium-stores::stores.module' => 'Offices',
        'atrium-gallery::gallery.modules.albums' => 'Projects',
        'atrium-gallery::gallery.site.title' => 'Projects',
    ],

    'home' => [
        'name' => 'Home',
        'hero' => '<h1>We design and build in :city</h1><p>:brand plans, builds and renovates homes, schools and workplaces: one team from the first sketch to the keys, a fixed price and a schedule you can hold us to.</p>',
        'picture' => 'A drawing of a building going up next to a yellow tower crane',
        'estimate' => 'Request an estimate',
        'services' => 'Our services',
        'what' => '<h2>What we do</h2><p>Most clients need two or three of these at once. You get one project manager for all of them.</p>',
        'more' => 'Read more',
        'projects' => '<h2>Finished projects</h2><p>Photos of our work, from the foundations to the opening day.</p>',
        'calculator' => '<h2>What will it cost?</h2><p>A first figure in a minute. The price per square metre includes materials and labour; the exact estimate follows a free visit to the site.</p>',
        'area' => 'Floor area, m²',
        'work' => 'Kind of work',
        'works' => "Light renovation = :rate_light\nFull renovation = :rate_full\nNew building = :rate_new",
        'result' => 'Approximate cost',
        'team' => '<h2>People you will work with</h2>',
        'news' => '<h2>News</h2>',
        'offices' => '<h2>Visit us</h2><p>:address<br>:phone<br>:email</p>',
        'form' => '<h2>Tell us about your project</h2><p>An engineer will call you back within one business day.</p>',
    ],

    'services' => ['Services', '<p>Five teams under one roof. We start with what you need and put the right people on it from the first day.</p>'],

    'kinds' => [
        'design' => ['Design and permits', 'Surveys, architectural and structural design, and the permits, drawn up by our own engineers.'],
        'construction' => ['New construction', 'Houses, schools and commercial buildings up to five floors, built to a fixed price and schedule.'],
        'renovation' => ['Renovation and fit-out', 'Offices, shops and homes renovated while you keep working or living nearby.'],
        'engineering' => ['Building services', 'Heating, ventilation, plumbing and electrical systems: designed, installed and maintained.'],
        'survey' => ['Surveys and inspections', 'The state of a building before you buy, rebuild or extend it, in a written report.'],
    ],

    'about' => ['About us', '<p>:founder and :partner founded :brand in :founded: an engineer and a builder who were tired of drawings that could not be built and buildings that did not match their drawings.</p><p>Today forty people design and build under one roof. Every project has one manager who answers the phone, a price fixed before work starts, and a weekly photo report.</p>'],

    'contacts' => ['Contacts', '<p>:address<br>:phone<br>:email</p>'],

    'departments' => [
        'management' => 'Management',
        'engineers' => 'Engineers and site managers',
    ],

    'people' => [
        'founder' => ['Managing director, structural engineer', 'Twenty years of houses, schools and bridges.', '<p>:founder_first founded the company and still checks every structural calculation before it leaves the office. She teaches timber engineering at the technical college.</p>'],
        'director' => ['Construction director', 'Has handed over more than a hundred buildings.', '<p>:partner_first runs the sites. He started as a carpenter and knows every trade on a building by name.</p>'],
        'architect' => ['Lead architect', 'Light, timber and buildings that age well.'],
        'engineer' => ['Building services engineer', 'Heat pumps, ventilation and low energy bills.'],
        'site' => ['Site manager', 'Keeps the site safe, tidy and on schedule.'],
        'estimator' => ['Estimator', 'Turns drawings into prices you can rely on.'],
    ],

    'projects' => [
        'library' => ['Library extension', 'A timber reading room added to a 1960s library, with a glass wall onto the park.', ['The new reading room from the park', 'Inside the reading room', 'The timber frame going up']],
        'house' => ['Timber family house', 'A two-storey house for a family of five, built in seven months.', ['The house from the garden', 'The living room under the roof', 'The frame under scaffolding']],
        'school' => ['School sports hall', 'A new roof, floor and ventilation for a school sports hall, done over one summer.', ['The renovated hall from the school yard', 'The new floor and windows', 'The roof under repair']],
        'workshop' => ['Workshop and offices', 'A workshop with daylight from a saw-tooth roof and a three-storey office block.', ['The workshop and the office block', 'Inside the workshop', 'The office block under construction']],
    ],

    'news' => [
        'library' => ['The library extension is open', 'The new reading room opened to readers on time and on budget.', '<p>After eleven months of work the library has a new reading room with forty seats and a glass wall onto the park. Readers stayed in the old building the whole time.</p>'],
        'heat-pumps' => ['Heat pumps: what to check before you switch', 'Insulation, radiators and the electricity supply decide whether a heat pump pays off.', '<p>A heat pump works best in a well-insulated house with large radiators or underfloor heating. Before you buy one, ask for a heat loss calculation: we do it as part of a building survey.</p>'],
        'safety' => ['A year without a lost-time injury', 'Our sites have gone 365 days without an accident that kept anyone off work.', '<p>Daily briefings, tidy sites and the right to stop work for anyone who sees a danger: that is the whole secret. Thank you to every crew.</p>'],
        'apprentices' => ['Apprenticeships for carpenters and electricians', 'Four places for the next school year, paid from the first day.', '<p>We are taking four apprentices: two carpenters and two electricians. They work on our sites with a mentor and study at the technical college one day a week.</p>'],
    ],

    'office' => ':brand, :district',
    'hours' => 'Monday to Friday, 8 am to 5 pm',

    'form' => [
        'name' => 'Estimate request',
        'button' => 'Request an estimate',
        'success' => 'Thank you. An engineer will call you within one business day.',
        'fields' => [
            'name' => 'Your name',
            'phone' => 'Phone',
            'email' => 'Email',
            'service' => 'Service',
            'area' => 'Floor area, m²',
            'message' => 'Briefly, what are you planning?',
            'consent' => 'I agree that my details are used to answer this request',
        ],
    ],

    'faq' => [
        'name' => 'Prices and how we work',
        'code' => 'how-we-work',
        'questions' => [
            ['Is the visit to the site free?', 'Yes. An engineer comes to the site, measures it and listens to what you need; you get a written estimate within a week.'],
            ['What does a design project cost?', 'A design project for a house starts at :fee_design. A building survey with a written report costs :fee_survey.'],
            ['Is the price fixed?', 'Yes. The price in the contract changes only if you change the work, and every change is agreed in writing before it is done.'],
            ['Do you give a warranty?', 'Five years on structures and two years on finishes and building services, in writing.'],
        ],
    ],

    'reviews' => [
        [':name, head of a public library', 'The library stayed open the whole time, and the reading room was ready the week they promised.'],
        [':name, owner of a furniture workshop', 'One manager for design, permits and the build. We never had to chase anyone.'],
        [':name and family', 'Our house was finished in seven months, for the price in the contract.'],
    ],

    'legal' => [
        'privacy' => ['Privacy policy', '<p><strong>A sample text for a demo site, not legal advice.</strong> Have your own policy written for your business.</p><h2>Who we are</h2><p>:brand, :address. Questions about your data: :email.</p><h2>What we collect</h2><p>When you send the estimate request we receive your name, phone number, email address and what you write about your project. We use them only to answer your request and to prepare the estimate, and delete them when they are no longer needed.</p><h2>Your choices</h2><p>You may ask us what we hold about you, to correct it or to delete it. California residents have the rights the CCPA gives them; we do not sell personal information.</p><h2>Maps</h2><p>The maps on this site are loaded from OpenStreetMap when you scroll to them.</p><h2>Cookies</h2><p>This site sets only the cookies it needs to work.</p>'],
    ],
];
