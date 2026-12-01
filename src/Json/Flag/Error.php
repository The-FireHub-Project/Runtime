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

namespace FireHub\Runtime\Json;

use const JSON_ERROR_CTRL_CHAR;
use const JSON_ERROR_DEPTH;
use const JSON_ERROR_INF_OR_NAN;
use const JSON_ERROR_INVALID_PROPERTY_NAME;
use const JSON_ERROR_NON_BACKED_ENUM;
use const JSON_ERROR_NONE;
use const JSON_ERROR_RECURSION;
use const JSON_ERROR_STATE_MISMATCH;
use const JSON_ERROR_SYNTAX;
use const JSON_ERROR_UNSUPPORTED_TYPE;
use const JSON_ERROR_UTF8;
use const JSON_ERROR_UTF16;

/**
 * ### PHP Runtime JSON Error Codes
 *
 * Represents individual error states reported by native PHP JSON processing functions.
 *
 * Unlike JSON configuration flags, error codes are mutually exclusive values and cannot be combined using
 * bitwise operators.
 * @since 1.0.0
 */
enum Error:int {

    /**
     * ### No error has occurred
     * @since 1.0.0
     */
    case NONE = JSON_ERROR_NONE;

    /**
     * ### The maximum stack depth has been exceeded
     * @since 1.0.0
     */
    case DEPTH = JSON_ERROR_DEPTH;

    /**
     * ### An invalid or mismatched JSON structure was encountered
     * @since 1.0.0
     */
    case STATE_MISMATCH = JSON_ERROR_STATE_MISMATCH;

    /**
     * ### An invalid control character was encountered
     * @since 1.0.0
     */
    case CTRL_CHAR = JSON_ERROR_CTRL_CHAR;

    /**
     * ### A JSON syntax error has occurred
     * @since 1.0.0
     */
    case SYNTAX = JSON_ERROR_SYNTAX;

    /**
     * ### Malformed UTF-8 characters were encountered
     * @since 1.0.0
     */
    case UTF8 = JSON_ERROR_UTF8;

    /**
     * ### A recursive reference was encountered during JSON encoding
     * @since 1.0.0
     */
    case RECURSION = JSON_ERROR_RECURSION;

    /**
     * ### An infinite or NaN floating-point value was encountered during JSON encoding
     * @since 1.0.0
     */
    case INF_OR_NAN = JSON_ERROR_INF_OR_NAN;

    /**
     * ### A value of an unsupported type was encountered during JSON encoding
     * @since 1.0.0
     */
    case UNSUPPORTED_TYPE = JSON_ERROR_UNSUPPORTED_TYPE;

    /**
     * ### An invalid property name was encountered during JSON object decoding
     *
     * The property name begins with a null character.
     * @since 1.0.0
     */
    case INVALID_PROPERTY_NAME = JSON_ERROR_INVALID_PROPERTY_NAME;

    /**
     * ### An unpaired UTF-16 surrogate was encountered in a JSON Unicode escape sequence
     * @since 1.0.0
     */
    case UTF16 = JSON_ERROR_UTF16;

    /**
     * ### A non-backed enum was encountered during JSON encoding
     * @since 1.0.0
     */
    case NON_BACKED_ENUM = JSON_ERROR_NON_BACKED_ENUM;

}