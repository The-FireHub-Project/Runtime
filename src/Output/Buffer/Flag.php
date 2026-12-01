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

namespace FireHub\Runtime\Output\Buffer;

use const PHP_OUTPUT_HANDLER_CLEANABLE;
use const PHP_OUTPUT_HANDLER_FLUSHABLE;
use const PHP_OUTPUT_HANDLER_REMOVABLE;
use const PHP_OUTPUT_HANDLER_STDFLAGS;

/**
 * ### Output buffer flags
 *
 * Defines native PHP output buffering flags used to control the operations permitted on an active output buffer.
 *
 * Multiple flags can be combined using bitwise operators on their underlying integer values.
 * @since 1.0.0
 *
 * @link https://www.php.net/manual/en/outcontrol.constants.php
 */
enum Flag:int {

    /**
     * ### No permitted buffer operations
     *
     * Disables explicit cleaning, flushing, and removal operations controlled by buffer flags.
     * @since 1.0.0
     */
    case NONE = 0;

    /**
     * ### Cleanable buffer
     *
     * Allows the contents of the output buffer to be explicitly discarded without removing the buffer.
     * @since 1.0.0
     */
    case CLEANABLE = PHP_OUTPUT_HANDLER_CLEANABLE;

    /**
     * ### Flushable buffer
     *
     * Allows the contents of the output buffer to be explicitly forwarded without removing the buffer.
     * @since 1.0.0
     */
    case FLUSHABLE = PHP_OUTPUT_HANDLER_FLUSHABLE;

    /**
     * ### Removable buffer
     *
     * Allows the output buffer to be explicitly removed.
     * @since 1.0.0
     */
    case REMOVABLE = PHP_OUTPUT_HANDLER_REMOVABLE;

    /**
     * ### Standard buffer operations
     *
     * Enables the standard cleaning, flushing, and removal operations.
     * @since 1.0.0
     */
    case STANDARD = PHP_OUTPUT_HANDLER_STDFLAGS;

    /**
     * ### Determines whether the buffer flag is present
     *
     * <code>
     * BufferFlag::CLEANABLE->matches(BufferFlag::STANDARD->value); // true
     * BufferFlag::NONE->matches(0); // true
     * </code>
     *
     * @since 1.0.0
     *
     * @param non-negative-int $flags <p>
     * Native output buffer flag bitmask.
     * </p>
     *
     * @return bool True if the buffer flag matches the supplied bitmask, false otherwise.
     */
    public function matches (int $flags):bool {

        return $this->value === 0
            ? ($flags & self::STANDARD->value) === 0
            : ($flags & $this->value) === $this->value;


    }

}