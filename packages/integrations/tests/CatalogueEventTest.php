<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Integrations\Tests;

use Atrium\Admin\Extensions\Events;
use Atrium\Admin\Extensions\Occurrence;
use Atrium\Admin\Facades\Hook;
use Atrium\Integrations\Enums\Status;
use Atrium\Integrations\Exchange;
use Atrium\Integrations\Models\ExchangeLog;
use Illuminate\Support\Facades\Mail;

final class CatalogueEventTest extends TestCase
{
    public function test_a_connector_that_gives_up_is_an_event_of_the_catalogue(): void
    {
        Mail::fake();
        $event = app(Events::class)->all()['integrations.exchange.failed'];
        $this->assertSame('An integration gave up', $event->labelText());
        $this->assertSame(ExchangeLog::class, $event->subjectModel());

        /** @var list<Occurrence> $heard */
        $heard = [];
        Hook::on('atrium.event.occurred', static function (Occurrence $occurrence) use (&$heard): void {
            $heard[] = $occurrence;
        });
        app(Events::class)->listen();

        app(Exchange::class)->record('bitrix24', 'lead.add', Status::Failed, subject: 'Form submission #12', error: 'Timeout', attempt: 5);

        $this->assertCount(1, $heard);
        $this->assertSame('integrations.exchange.failed', $heard[0]->event);
        $this->assertSame(['integration' => 'bitrix24', 'action' => 'lead.add', 'subject' => 'Form submission #12', 'error' => 'Timeout', 'attempt' => 5], $heard[0]->data);
        $this->assertTrue($heard[0]->subject?->is(ExchangeLog::query()->sole()));
    }
}
