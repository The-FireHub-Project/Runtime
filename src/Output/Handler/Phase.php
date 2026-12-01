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

namespace FireHub\Runtime\Output\Handler;

use const PHP_OUTPUT_HANDLER_CLEAN;
use const PHP_OUTPUT_HANDLER_FINAL;
use const PHP_OUTPUT_HANDLER_FLUSH;
use const PHP_OUTPUT_HANDLER_START;
use const PHP_OUTPUT_HANDLER_WRITE;

/**
 * ### Output handler phases
 *
 * Defines native PHP output handler phases passed to output buffering callbacks during their execution.
 *
 * Multiple phases may be represented by a combined integer bitmask.
 * @since 1.0.0
 *
 * @link https://www.php.net/manual/en/outcontrol.constants.php
 */
enum Phase:int {

    /**
     * ### Initial handler invocation
     *
     * Indicates that the output handler is being invoked for the first time.
     * @since 1.0.0
     */
    case START = PHP_OUTPUT_HANDLER_START;

    /**
     * ### Regular buffer processing
     *
     * Represents ordinary processing without additional phase flags.
     * @since 1.0.0
     */
    case WRITE = PHP_OUTPUT_HANDLER_WRITE;

    /**
     * ### Buffer flushing
     *
     * Indicates that buffered output is being explicitly forwarded.
     * @since 1.0.0
     */
    case FLUSH = PHP_OUTPUT_HANDLER_FLUSH;

    /**
     * ### Buffer cleaning
     *
     * Indicates that buffered output is being discarded.
     * @since 1.0.0
     */
    case CLEAN = PHP_OUTPUT_HANDLER_CLEAN;

    /**
     * ### Final handler invocation
     *
     * Indicates that the output handler is being invoked for the final time.
     * @since 1.0.0
     */
    case FINAL = PHP_OUTPUT_HANDLER_FINAL;

    /**
     * ### Determines whether a phase is represented by a native phase value
     *
     * <code>
     * HandlerPhase::START->matches($phase);
     * HandlerPhase::FINAL->matches($phase);
     * </code>
     *
     * @since 1.0.0
     *
     * @param non-negative-int $phase <p>
     * Native output handler phase bitmask.
     * </p>
     *
     * @return bool True if the phase is represented by the supplied value, false otherwise.
     */
    public function matches (int $phase):bool {

        return $this->value === 0
            ? $phase === 0
            : ($phase & $this->value) === $this->value;

    }

}