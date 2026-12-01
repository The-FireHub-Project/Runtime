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

use const ENT_IGNORE;
use const ENT_SUBSTITUTE;

/**
 * ### PHP Runtime HTML Error Flags
 *
 * Provides configuration flags controlling the handling of invalid character sequences and disallowed code points
 * during HTML entity processing.
 * @since 1.0.0
 */
enum Error:int {

    /**
     * ### No additional error handling flags
     * @since 1.0.0
     */
    case NONE = 0;

    /**
     * ### Silently discards invalid character sequences
     *
     * Using this flag is discouraged because discarding invalid character sequences may have security implications.
     * @since 1.0.0
     */
    case IGNORE = ENT_IGNORE;

    /**
     * ### Replaces invalid character sequences
     *
     * Replaces invalid character sequences with the Unicode replacement character U+FFFD or its corresponding
     * numeric character reference, depending on the selected encoding.
     * @since 1.0.0
     */
    case SUBSTITUTE = ENT_SUBSTITUTE;

}