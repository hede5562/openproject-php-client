<?php

declare(strict_types=1);

namespace OpenEuropa\OpenProjectClient\Tests\Unit\Query;

use OpenEuropa\OpenProjectClient\Query\Filter;
use OpenEuropa\OpenProjectClient\Query\FilterOperator;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\UsesClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(Filter::class)]
#[UsesClass(FilterOperator::class)]
final class FilterTest extends TestCase
{
    public function testToArrayWithValues(): void
    {
        $filter = new Filter('status', FilterOperator::EQUAL, ['1', '2']);

        self::assertSame(
            ['status' => ['operator' => '=', 'values' => ['1', '2']]],
            $filter->toArray(),
        );
    }

    public function testToArraySendsAStringOperatorAsIs(): void
    {
        $filter = new Filter('pluginFilter', 'plugin_operator', ['1']);

        self::assertSame(
            ['pluginFilter' => ['operator' => 'plugin_operator', 'values' => ['1']]],
            $filter->toArray(),
        );
    }

    public function testToArrayWithNullValues(): void
    {
        $filter = new Filter('assignee', FilterOperator::IS_NULL, null);

        self::assertSame(
            ['assignee' => ['operator' => '!*', 'values' => null]],
            $filter->toArray(),
        );
    }

    /**
     * @param list<int|bool|string> $values
     * @param list<string> $expected
     */
    #[DataProvider('valuesAndTheirApiStrings')]
    public function testValuesAreNormalizedToTheApisStrings(array $values, array $expected): void
    {
        $filter = new Filter('status', FilterOperator::EQUAL, $values);

        self::assertSame($expected, $filter->values);
        self::assertSame(['status' => ['operator' => '=', 'values' => $expected]], $filter->toArray());
    }

    /**
     * @return iterable<string, array{list<int|bool|string>, list<string>}>
     */
    public static function valuesAndTheirApiStrings(): iterable
    {
        yield 'integers, including the ones PHP loosely equates to booleans' => [[5, 1, 0, -1], ['5', '1', '0', '-1']];
        yield 'true' => [[true], ['t']];
        yield 'false' => [[false], ['f']];
        yield 'strings are left as they are' => [['1', '0', 't', 'true', ''], ['1', '0', 't', 'true', '']];
        yield 'a mix of types' => [[5, true, 'open'], ['5', 't', 'open']];
        yield 'no values' => [[], []];
    }
}
