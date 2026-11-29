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
        'name' => 'Product or service',
        'description' => 'A heading with a picture, three benefits, how it works and a button to write to you.',
        'hero' => '<h1>Your product in one clear sentence</h1><p>Say who it is for and what changes for them. Two short sentences are enough.</p>',
        'hero_button' => 'Get in touch',
        'hero_alt' => 'Your product shown on a screen',
        'benefit_1' => '<h2>Saves time</h2><p>Name the task that takes hours today and how long it takes with you.</p>',
        'benefit_2' => '<h2>Easy to start</h2><p>Describe the first step and how soon a customer sees a result.</p>',
        'benefit_3' => '<h2>Support at hand</h2><p>Tell who answers questions, when and how.</p>',
        'steps' => '<h2>How it works</h2><ol><li>You tell us what you need.</li><li>We set everything up with you.</li><li>You use it and see the result.</li></ol>',
        'steps_alt' => 'Three steps from the first message to the result',
        'closing' => '<h2>Ready to try?</h2><p>Write to us: we answer within one working day.</p>',
        'closing_button' => 'Write to us',
    ],
    'event' => [
        'name' => 'Event',
        'description' => 'Date and place, the programme, speakers, a map and a button to register.',
        'hero' => '<h1>The name of your event</h1><p><strong>12 June, 10:00 · City, venue</strong></p><p>Say in two sentences why it is worth coming and who it is for.</p>',
        'hero_button' => 'Register',
        'hero_alt' => 'A speaker on a lit stage before an audience',
        'programme' => '<h2>Programme</h2><ul><li><strong>10:00</strong> — Doors open and coffee</li><li><strong>10:30</strong> — Opening talk</li><li><strong>12:00</strong> — Workshops</li><li><strong>16:00</strong> — Questions and conversation</li></ul>',
        'speakers' => '<h2>Speakers</h2>',
        'speaker_1' => '<h3>First speaker</h3><p>The topic of the talk and what listeners take home.</p>',
        'speaker_2' => '<h3>Second speaker</h3><p>The topic of the talk and what listeners take home.</p>',
        'speaker_3' => '<h3>Third speaker</h3><p>The topic of the talk and what listeners take home.</p>',
        'speaker_alt' => 'Portrait of a speaker',
        'venue' => '<h2>How to find us</h2><p>Say which entrance to use, where to park and which stop is closest.</p>',
        'address' => 'Street and house number, city',
    ],
    'business' => [
        'name' => 'Business card',
        'description' => 'Who you are, what you do, examples of work, opening hours and a map.',
        'hero' => '<h1>Company name</h1><p>What you do and where, in one sentence.</p>',
        'call' => 'Call us',
        'write' => 'Write to us',
        'hero_alt' => 'The front of your shop or office',
        'service_1' => '<h2>First service</h2><p>What it includes and who it helps.</p>',
        'service_2' => '<h2>Second service</h2><p>What it includes and who it helps.</p>',
        'service_3' => '<h2>Third service</h2><p>What it includes and who it helps.</p>',
        'work' => '<h2>Our work</h2>',
        'contacts' => '<h2>Contacts</h2><p>Monday to Friday, 9:00–18:00<br><a href="tel:+15550100">+1 555 0100</a><br><a href="mailto:hello@example.com">hello@example.com</a></p>',
        'address' => 'Street and house number, city',
    ],
    'lead' => [
        'name' => 'Request form',
        'description' => 'An offer beside a form and what happens next. Choose your form before publishing.',
        'offer' => '<h1>Get a free consultation</h1><p>Tell us about your task, and we will suggest what to do first.</p><ul><li>A reply within one working day</li><li>No obligation to buy</li><li>A clear price before the work starts</li></ul>',
        'offer_alt' => 'A message being sent',
        'form_title' => '<h2>Leave a request</h2><p>Fill in the form, and we will get back to you.</p>',
        'step_1' => '<h2>1. You write</h2><p>A few lines about your task are enough.</p>',
        'step_2' => '<h2>2. We call back</h2><p>We ask what we need to know and agree on a time.</p>',
        'step_3' => '<h2>3. You get a plan</h2><p>With the steps, the dates and the price.</p>',
    ],
];
