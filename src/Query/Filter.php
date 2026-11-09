<?php

declare(strict_types=1);

namespace OpenEuropa\OpenProjectClient\Query;

/**
 * A single name/operator/values filter triple for collection requests.
 */
final readonly class Filter
{
    /**
     * @var list<string>|null
     */
    public ?array $values;

    /**
     * @param FilterOperator|string $operator
     *   A string is sent as is. Use one only for an operator the enum has no
     *   case for, such as one a plugin registers.
     * @param list<int|bool|string>|null $values
     *   An integer is sent as "5", a boolean as "t" or "f". Null for operators
     *   that take no values (null checks, date keywords).
     */
    public function __construct(
        public string $name,
        public FilterOperator|string $operator,
        ?array $values,
    ) {
        $this->values = $values === null ? null : array_map(
            static fn (int|bool|string $value): string => match ($value) {
                true => 't',
                false => 'f',
                default => (string) $value,
            },
            $values,
        );
    }

    /**
     * Returns the filter as the array shape expected in a filters JSON array.
     *
     * @internal
     *
     * @return array<string, array{operator: string, values: list<string>|null}>
     */
    public function toArray(): array
    {
        $operator = $this->operator instanceof FilterOperator ? $this->operator->value : $this->operator;

        return [$this->name => ['operator' => $operator, 'values' => $this->values]];
    }
}
