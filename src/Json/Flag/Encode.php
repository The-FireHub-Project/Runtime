<?php declare(strict_types = 1);

/**
 * This file is part of the FireHub Project ecosystem
 *
 * @author Danijel Galić <danijel.galic@outlook.com>
 * @copyright 2026-present The FireHub Project - All rights reserved
 * @license https://opensource.org/license/Apache-2-0 Apache License, Version 2.0
 *
 * @php-version >=8.1
 * @package Runtime
 */

namespace FireHub\Runtime\Json\Flag;

use const JSON_FORCE_OBJECT;
use const JSON_HEX_AMP;
use const JSON_HEX_APOS;
use const JSON_HEX_QUOT;
use const JSON_HEX_TAG;
use const JSON_NUMERIC_CHECK;
use const JSON_PARTIAL_OUTPUT_ON_ERROR;
use const JSON_PRESERVE_ZERO_FRACTION;
use const JSON_PRETTY_PRINT;
use const JSON_UNESCAPED_LINE_TERMINATORS;
use const JSON_UNESCAPED_SLASHES;
use const JSON_UNESCAPED_UNICODE;

/**
 * ### PHP Runtime JSON Encoding Flags
 *
 * Provides JSON encoding flags used by the native PHP json_encode() function while preserving native runtime behavior.
 *
 * This enum exposes JSON serialization configuration options through a consistent FireHub Runtime API without
 * altering PHP JSON encoding semantics.
 * @since 1.0.0
 */
enum Encode:int {

    /**
     * ### All < and > are converted to \u003C and \u003E
     * @since 1.0.0
     */
    case HEX_TAG = JSON_HEX_TAG;

    /**
     * ### All & are converted to \u0026
     * @since 1.0.0
     */
    case HEX_AMP = JSON_HEX_AMP;

    /**
     * ### All ' are converted to \u0027
     * @since 1.0.0
     */
    case HEX_APOS = JSON_HEX_APOS;

    /**
     * ### All " are converted to \u0022
     * @since 1.0.0
     */
    case HEX_QUOT = JSON_HEX_QUOT;

    /**
     * ### Outputs an object rather than an array when a non-associative array is used
     * @since 1.0.0
     */
    case FORCE_OBJECT = JSON_FORCE_OBJECT;

    /**
     * ### Encodes numeric strings as numbers
     * @since 1.0.0
     */
    case NUMERIC_CHECK = JSON_NUMERIC_CHECK;

    /**
     * ### Does not escape forward slashes
     * @since 1.0.0
     */
    case UNESCAPED_SLASHES = JSON_UNESCAPED_SLASHES;

    /**
     * ### Uses whitespace in returned data to format it
     * @since 1.0.0
     */
    case PRETTY_PRINT = JSON_PRETTY_PRINT;

    /**
     * ### Encodes multibyte Unicode characters literally instead of escaping them as \uXXXX
     * @since 1.0.0
     */
    case UNESCAPED_UNICODE = JSON_UNESCAPED_UNICODE;

    /**
     * ### Substitutes some unencodable values instead of failing
     *
     * Takes precedence over the THROW_ON_ERROR flag.
     * @since 1.0.0
     */
    case PARTIAL_OUTPUT_ON_ERROR = JSON_PARTIAL_OUTPUT_ON_ERROR;

    /**
     * ### Preserves the fractional part of floating-point values
     * @since 1.0.0
     */
    case PRESERVE_ZERO_FRACTION = JSON_PRESERVE_ZERO_FRACTION;

    /**
     * ### Keeps line terminators unescaped when UNESCAPED_UNICODE is supplied
     * @since 1.0.0
     */
    case UNESCAPED_LINE_TERMINATORS = JSON_UNESCAPED_LINE_TERMINATORS;

}