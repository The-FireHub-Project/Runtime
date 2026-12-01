<?php declare(strict_types = 1);

/**
 * This file is part of the FireHub Project ecosystem
 *
 * @author Danijel Galić <danijel.galic@outlook.com>
 * @copyright 2026-present The FireHub Project - All rights reserved
 * @license https://opensource.org/license/Apache-2-0 Apache License, Version 2.0
 *
 * @php-version >=8.2
 * @package Runtime
 */

namespace FireHub\Runtime;

use FireHub\Core\Boundary\Runtime\NativeRuntime;

use function flush;
use function ob_implicit_flush;

/**
 * ### PHP Runtime Output Utilities
 *
 * Provides low-level wrappers for controlling native PHP system-level output flushing behavior.
 *
 * This component does not manage individual user-level output buffers and does not maintain an independent output state.
 * @since 1.0.0
 *
 * @link https://www.php.net/manual/en/ref.outcontrol.php
 */
final readonly class Output extends NativeRuntime {

    /**
     * ### Flushes system-level output
     *
     * Requests that pending system-level output be forwarded to the underlying server or execution environment.
     *
     * This operation does not flush user-level output buffers.
     * @since 1.0.0
     *
     * @return void
     *
     * @note External buffering mechanisms may prevent output from being immediately delivered to the client.
     * @warning Flushing system-level output may cause pending HTTP headers to be sent.
     */
    public static function flush ():void {

        flush();

    }

    /**
     * ### Configures implicit output flushing
     *
     * Controls whether PHP automatically requests system-level output flushing after producing output.
     *
     * Implicit flushing does not automatically flush user-level output buffers.
     * @since 1.0.0
     *
     * @param bool $enabled [optional] <p>
     * Whether implicit system-level output flushing should be enabled.
     * </p>
     *
     * @return void
     */
    public static function implicitFlush (bool $enabled = true):void {

        ob_implicit_flush($enabled);

    }

}