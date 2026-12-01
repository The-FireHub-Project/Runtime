<?php declare(strict_types = 1);

/**
 * This file is part of the FireHub Project ecosystem
 *
 * @author Danijel Galić <danijel.galic@outlook.com>
 * @copyright 2026-present The FireHub Project - All rights reserved
 * @license https://opensource.org/license/Apache-2-0 Apache License, Version 2.0
 *
 * @php-version >=8.4
 * @package Runtime
 */

namespace FireHub\Runtime\Output\Handler;

use const PHP_OUTPUT_HANDLER_DISABLED;
use const PHP_OUTPUT_HANDLER_PROCESSED;
use const PHP_OUTPUT_HANDLER_STARTED;

/**
 * ### Output handler status flags
 *
 * Defines native PHP flags describing the execution state of an output handler.
 *
 * These flags may be combined within the status bitmask returned by the native output buffering mechanism.
 * @since 1.0.0
 *
 * @link https://www.php.net/manual/en/outcontrol.constants.php
 */
enum Status:int {

    /**
     * ### Started output handler
     *
     * Identifies an output handler that has already been invoked.
     * @since 1.0.0
     */
    case STARTED = PHP_OUTPUT_HANDLER_STARTED;

    /**
     * ### Disabled output handler
     *
     * Identifies an output handler that returned false or encountered a processing failure.
     * @since 1.0.0
     */
    case DISABLED = PHP_OUTPUT_HANDLER_DISABLED;

    /**
     * ### Processed output handler
     *
     * Identifies an output handler that has successfully processed buffered output.
     * @since 1.0.0
     */
    case PROCESSED = PHP_OUTPUT_HANDLER_PROCESSED;

    /**
     * ### Determines whether the status flag is present
     *
     * <code>
     * Status::STARTED->matches(Status::STARTED->value | Status::PROCESSED->value); // true
     * Status::DISABLED->matches(Status::STARTED->value); // false
     * </code>
     *
     * @since 1.0.0
     *
     * @param non-negative-int $flags <p>
     * Native output handler status bitmask.
     * </p>
     *
     * @return bool True if the status flag is present, false otherwise.
     */
    public function matches (int $flags):bool {

        return ($flags & $this->value) === $this->value;

    }

}