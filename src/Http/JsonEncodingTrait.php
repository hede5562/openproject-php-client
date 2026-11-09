<?php

declare(strict_types=1);

namespace OpenEuropa\OpenProjectClient\Http;

use OpenEuropa\OpenProjectClient\Exception\InvalidRequestException;

/**
 * Encodes request data as JSON, raising the library's exception on failure.
 *
 * @internal
 */
trait JsonEncodingTrait
{
    /**
     * Encodes a value as JSON.
     *
     * @param string $description
     *   What is being encoded, for the exception message, e.g. "the filters".
     *
     * @throws \OpenEuropa\OpenProjectClient\Exception\InvalidRequestException
     *   When the value cannot be encoded.
     */
    private function encodeJson(mixed $value, string $description): string
    {
        try {
            return json_encode($value, JSON_THROW_ON_ERROR);
        } catch (\JsonException $exception) {
            throw new InvalidRequestException(
                sprintf('Could not encode %s as JSON: %s', $description, $exception->getMessage()),
                0,
                $exception,
            );
        }
    }
}
