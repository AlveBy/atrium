<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Language;

use Atrium\Language\Functions\Functions;
use Atrium\Language\Ir\Call;
use Atrium\Language\Ir\Condition;
use Atrium\Language\Ir\Field;
use Atrium\Language\Ir\Literal;
use Atrium\Language\Ir\Node;
use Atrium\Language\Ir\Operation;
use Atrium\Language\Types\Kind;

/**
 * A formula for the browser, worked out there by resources/js/formula.js: its
 * tree, with fields by their keys and functions by their first names, so that
 * the script matches no names of its own. Only the functions that come with
 * the language run there, over single values: no lists and no related records.
 */
final class Browser
{
    /** The kinds of values the script takes as fields. */
    private const FIELDS = [Kind::Number, Kind::Text, Kind::Boolean, Kind::Date];

    /** The path of the script that works a program out. */
    public static function script(): string
    {
        return dirname(__DIR__).'/resources/js/formula.js';
    }

    /**
     * The formula as the data the script takes.
     *
     * @return array<string,mixed>
     *
     * @throws FormulaError when the check against the schema fails, or the formula uses what the script cannot run
     */
    public static function program(Formula $formula, Schema $schema): array
    {
        $functions = Functions::standard();
        $check = $formula->check(Context::make($schema)->withFunctions($functions));

        if (! $check->passes()) {
            throw new FormulaError($check->problems);
        }

        return self::node($formula->root, $schema, $functions);
    }

    /** @return array<string,mixed> */
    private static function node(Node $node, Schema $schema, Functions $functions): array
    {
        $parts = static fn (array $nodes): array => array_map(
            static fn (Node $part): array => self::node($part, $schema, $functions),
            $nodes,
        );

        return match (true) {
            $node instanceof Literal => array_diff_key($node->toArray(), ['at' => null]),
            $node instanceof Field => self::field($node, $schema),
            $node instanceof Operation => [
                'node' => 'operation',
                'operator' => $node->operator->value,
                'operands' => $parts($node->operands),
            ],
            $node instanceof Call => [
                'node' => 'call',
                'function' => $functions->find($node->function)->name(),
                'arguments' => $parts($node->arguments),
            ],
            $node instanceof Condition => [
                'node' => 'condition',
                ...array_combine(
                    $node->otherwise === null ? ['when', 'then'] : ['when', 'then', 'otherwise'],
                    $parts($node->children()),
                ),
            ],
            // Loops and fields of related records: the script has neither.
            default => throw FormulaError::of('check.browser', $node->at),
        };
    }

    /** @return array{node:string,name:string} */
    private static function field(Field $node, Schema $schema): array
    {
        $field = $schema->find($node->name);

        if (! in_array($field->type->kind, self::FIELDS, true)) {
            throw FormulaError::of('check.browser', $node->at);
        }

        return ['node' => 'field', 'name' => $field->key];
    }
}
