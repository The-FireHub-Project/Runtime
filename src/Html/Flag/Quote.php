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

namespace FireHub\Runtime\Html\Flag;

use const ENT_COMPAT;
use const ENT_NOQUOTES;
use const ENT_QUOTES;

/**
 * ### PHP Runtime HTML Quote Flags
 *
 * Provides mutually exclusive quote handling options used during HTML entity encoding and decoding.
 * @since 1.0.0
 */
enum Quote:int {

    /**
     * ### Leaves both single and double quotes unchanged
     * @since 1.0.0
     */
    case NO_QUOTES = ENT_NOQUOTES;

    /**
     * ### Converts double quotes while leaving single quotes unchanged
     * @since 1.0.0
     */
    case COMPAT = ENT_COMPAT;

    /**
     * ### Converts both single and double quotes
     * @since 1.0.0
     */
    case QUOTES = ENT_QUOTES;

}