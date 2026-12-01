<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Forms\Targets;

use RuntimeException;

/**
 * The record of a submission could not be made, and nothing the visitor
 * typed would change that: the module is gone, or it needs something the
 * form does not give. The message is for the site's staff.
 */
final class NotSaved extends RuntimeException {}
