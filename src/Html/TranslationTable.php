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

namespace FireHub\Runtime\Html;

use const HTML_ENTITIES;
use const HTML_SPECIALCHARS;

/**
 * ### PHP Runtime HTML Translation Table
 *
 * Identifies the character translation table used during HTML entity encoding.
 * @since 1.0.0
 */
enum TranslationTable:int {

    /**
     * ### HTML special character translation table
     *
     * Contains the character mappings used by htmlspecialchars().
     * @since 1.0.0
     */
    case SPECIAL_CHARS = HTML_SPECIALCHARS;

    /**
     * ### HTML entity translation table
     *
     * Contains the character mappings used by htmlentities().
     * @since 1.0.0
     */
    case ENTITIES = HTML_ENTITIES;

}