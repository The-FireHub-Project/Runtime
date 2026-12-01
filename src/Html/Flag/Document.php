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

use const ENT_HTML401;
use const ENT_HTML5;
use const ENT_XHTML;
use const ENT_XML1;

/**
 * ### PHP Runtime HTML Document Flags
 *
 * Provides mutually exclusive document standards used during HTML entity encoding and decoding.
 * @since 1.0.0
 */
enum Document:int {

    /**
     * ### Handles code as HTML 4.01
     * @since 1.0.0
     */
    case HTML401 = ENT_HTML401;

    /**
     * ### Handles code as HTML5
     * @since 1.0.0
     */
    case HTML5 = ENT_HTML5;

    /**
     * ### Handles code as XHTML
     * @since 1.0.0
     */
    case XHTML = ENT_XHTML;

    /**
     * ### Handles code as XML 1.0
     * @since 1.0.0
     */
    case XML1 = ENT_XML1;

}