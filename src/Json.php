<?php declare(strict_types = 1);

/**
 * This file is part of the FireHub Project ecosystem
 *
 * @author Danijel Galić <danijel.galic@outlook.com>
 * @copyright 2026-present The FireHub Project - All rights reserved
 * @license https://opensource.org/license/Apache-2-0 Apache License, Version 2.0
 *
 * @php-version >=8.3
 * @package Runtime
 */

namespace FireHub\Runtime;

use FireHub\Core\Boundary\Runtime\NativeRuntime;
use FireHub\Runtime\Exception\ {
    JsonDecodeException, JsonEncodeException
};
use FireHub\Runtime\Json\ {
    Error, Flag, Flag\Decode, Flag\Encode, Flag\Validate
};
use JsonException;

use function json_decode;
use function json_encode;
use function json_last_error;
use function json_last_error_msg;
use function json_validate;

/**
 * ### PHP Runtime JSON Utilities
 *
 * Provides low-level wrappers for encoding, decoding, and validating JSON data using native PHP JSON functions.
 *
 * This component exposes JSON processing capabilities through a consistent FireHub Runtime API while preserving
 * native PHP JSON semantics and translating native JSON exceptions into FireHub exceptions.
 * @since 1.0.0
 */
final readonly class Json extends NativeRuntime {

    /**
     * ### JSON representation of a value
     *
     * Returns a string containing the JSON representation of the supplied value.
     *
     * Arrays and objects are serialized recursively.
     *
     * By default, only publicly visible object properties are included. Objects implementing JsonSerializable
     * may customize their JSON representation.
     *
     * The encoding of floating-point values depends on the serialize_precision configuration directive.
     * @since 1.0.0
     *
     * @param mixed $value <p>
     * Value to encode.
     * </p>
     * @param positive-int $depth [optional] <p>
     * Maximum nesting depth.
     * </p>
     * @param \FireHub\Runtime\Json\Flag|\FireHub\Runtime\Json\Flag\Encode ...$flags <p>
     * JSON encoding flags.
     * </p>
     *
     * @throws \FireHub\Runtime\Exception\JsonEncodeException If JSON encoding fails.
     *
     * @return non-empty-string JSON encoded string.
     *
     * @note All string data must be UTF-8 encoded.
     * @note This method always enables Flag::THROW_ON_ERROR internally.
     * @note Encode::PARTIAL_OUTPUT_ON_ERROR takes precedence over Flag::THROW_ON_ERROR.
     */
    public static function encode (mixed $value, int $depth = 512, Flag|Encode ...$flags):string {

        $options = Flag::THROW_ON_ERROR->value;

        foreach ($flags as $flag)
            $options |= $flag->value;

        try {

            $encoded = json_encode($value, $options, $depth);

            if ($encoded === false)
                throw new JsonEncodeException('Failed to encode JSON.');

            return $encoded;

        } catch (JsonException $error) {

            throw new JsonEncodeException(previous: $error);

        }

    }

    /**
     * ### Decodes a JSON string
     *
     * Converts a JSON-encoded string into its corresponding PHP value.
     * @since 1.0.0
     *
     * @param string $json <p>
     * JSON string to decode.
     * </p>
     * @param null|bool $as_array [optional] <p>
     * Determines how JSON objects are decoded.
     *
     * If true, JSON objects are decoded as associative arrays.
     * If false, JSON objects are decoded as objects.
     * If null, the Decode::OBJECT_AS_ARRAY flag determines the behavior.
     * </p>
     * @param positive-int $depth [optional] <p>
     * Maximum nesting depth.
     * </p>
     * @param \FireHub\Runtime\Json\Flag|\FireHub\Runtime\Json\Flag\Decode ...$flags <p>
     * JSON decoding flags.
     * </p>
     *
     * @throws \FireHub\Runtime\Exception\JsonDecodeException If JSON decoding fails.
     *
     * @return mixed Decoded JSON value.
     *
     * @note All string data must be UTF-8 encoded.
     * @note This method always enables Flag::THROW_ON_ERROR internally.
     * @tip Calling Json::validate() immediately before decoding unnecessarily parses the JSON string twice.
     */
    public static function decode (string $json, null|bool $as_array = null, int $depth = 512, Flag|Decode ...$flags):mixed {

        $options = Flag::THROW_ON_ERROR->value;

        foreach ($flags as $flag)
            $options |= $flag->value;

        try {

            return json_decode($json, $as_array, $depth, $options);

        } catch (JsonException $error) {

            throw new JsonDecodeException(previous: $error);

        }

    }

    /**
     * ### Checks if a string contains valid JSON
     *
     * Validates JSON syntax without constructing the corresponding PHP value.
     *
     * This method uses less memory than decoding when the decoded value is not required.
     * @since 1.0.0
     *
     * @param string $json <p>
     * JSON string to validate.
     * </p>
     * @param positive-int $depth [optional] <p>
     * Maximum nesting depth.
     * </p>
     * @param \FireHub\Runtime\Json\Flag\Validate ...$flags <p>
     * JSON validation flags.
     * </p>
     *
     * @return bool True if the supplied string contains valid JSON, false otherwise.
     *
     * @caution Calling this method immediately before Json::decode() unnecessarily parses the JSON string twice.
     */
    public static function validate (string $json, int $depth = 512, Validate ...$flags):bool {

        $options = 0;

        foreach ($flags as $flag)
            $options = $flag->value;

        return json_validate($json, $depth, $options);

    }

    /**
     * ### Gets the last JSON error
     *
     * Returns the error state reported by the most recent native JSON operation that updates the global JSON
     * error state.
     * @since 1.0.0
     *
     * @return \FireHub\Runtime\Json\Error Last JSON error state.
     *
     * @note JSON operations using Flag::THROW_ON_ERROR generally do not update the global JSON error state.
     */
    public static function lastError ():Error {

        return Error::from(json_last_error());

    }

    /**
     * ### Gets the last JSON error message
     *
     * Returns the message associated with the current global JSON error state.
     * @since 1.0.0
     *
     * @return string Last JSON error message.
     *
     * @note JSON operations using Flag::THROW_ON_ERROR generally do not update the global JSON error state.
     */
    public static function lastErrorMessage ():string {

        return json_last_error_msg();

    }

}