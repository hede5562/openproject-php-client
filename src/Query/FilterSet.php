<?php

declare(strict_types=1);

namespace OpenEuropa\OpenProjectClient\Query;

use OpenEuropa\OpenProjectClient\Http\JsonEncodingTrait;

/**
 * An ordered set of ANDed filters, serialized to the "filters" query param.
 */
final readonly class FilterSet
{
    use JsonEncodingTrait;

    /** @var list<Filter> */
    private array $filters;

    public function __construct(Filter ...$filters)
    {
        $this->filters = array_values($filters);
    }

    /**
     * Returns the filters as a JSON-encoded array for the "filters" query param.
     *
     * An empty set serializes to "[]".
     *
     * @internal
     *
     * @throws \OpenEuropa\OpenProjectClient\Exception\OpenProjectException
     */
    public function toJson(): string
    {
        return $this->encodeJson(array_map(static fn(Filter $f) => $f->toArray(), $this->filters), 'the filters');
    }
}
