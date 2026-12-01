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

use const JSON_INVALID_UTF8_IGNORE;
use const JSON_INVALID_UTF8_SUBSTITUTE;
use const JSON_THROW_ON_ERROR;

/**
 * ### PHP Runtime JSON Flags
 *
 * Provides common JSON flags shared across native PHP JSON encoding and decoding functions.
 *
 * This enum exposes reusable JSON configuration flags through a consistent FireHub Runtime API without altering PHP
 * JSON semantics.
 * @since 1.0.0
 */
enum Flag:int {

    /**
     * ### Ignores invalid UTF-8 characters
     * @since 1.0.0
     */
    case INVALID_UTF8_IGNORE = JSON_INVALID_UTF8_IGNORE;

    /**
     * ### Replaces invalid UTF-8 characters with the Unicode replacement character U+FFFD
     * @since 1.0.0
     */
    case INVALID_UTF8_SUBSTITUTE = JSON_INVALID_UTF8_SUBSTITUTE;

    /**
     * ### Throws JsonException instead of setting the global JSON error state
     * @since 1.0.0
     */
    case THROW_ON_ERROR = JSON_THROW_ON_ERROR;

}