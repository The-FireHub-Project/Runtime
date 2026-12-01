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

namespace FireHub\Runtime\Output;

use FireHub\Core\Boundary\Runtime\NativeRuntime;
use FireHub\Runtime\Output\Buffer\Flag;

use function ob_clean;
use function ob_end_clean;
use function ob_end_flush;
use function ob_flush;
use function ob_get_clean;
use function ob_get_contents;
use function ob_get_flush;
use function ob_get_length;
use function ob_get_level;
use function ob_get_status;
use function ob_list_handlers;
use function ob_start;

/**
 * ### PHP Runtime Output Buffer Utilities
 *
 * Provides low-level wrappers for managing native PHP output buffers and output handlers.
 *
 * Output buffers may be nested, allowing generated output to be captured, processed, discarded, or forwarded through
 * multiple buffering levels.
 *
 * This component preserves native PHP output buffering behavior and does not maintain an independent buffer state.
 * @since 1.0.0
 *
 * @link https://www.php.net/manual/en/ref.outcontrol.php
 */
final readonly class Buffer extends NativeRuntime {

    /**
     * ### Starts output buffering
     *
     * Creates a new output buffer on top of the existing output buffering stack.
     *
     * Generated output is retained in the buffer until it is processed, cleaned, or forwarded.
     * @since 1.0.0
     *
     * @uses self::resolveFlags() To combine the supplied output buffer flags.
     *
     * @param null|callable(string, int):(string|false) $handler [optional] <p>
     * Output handler callback receiving the buffered contents and the native handler phase bitmask.
     *
     * Returning false forwards the original buffer contents without replacement.
     * </p>
     * @param non-negative-int $chunk_size [optional] <p>
     * Buffer size threshold in bytes at which automatic output processing occurs.
     *
     * A value of zero disables threshold-based processing.
     * </p>
     * @param \FireHub\Runtime\Output\Buffer\Flag ...$flags <p>
     * Permitted output buffer operations.
     *
     * If no flags are supplied, the standard buffer operations are enabled.
     * </p>
     *
     * @return bool True if output buffering was started successfully, false otherwise.
     */
    public static function start (?callable $handler = null, int $chunk_size = 0, Flag ...$flags):bool {

        return ob_start($handler, $chunk_size, self::resolveFlags(...$flags));

    }

    /**
     * ### Cleans the active output buffer
     *
     * Discards the current buffer contents without removing the buffer from the output buffering stack.
     * @since 1.0.0
     *
     * @return bool True if the buffer was cleaned successfully, false otherwise.
     */
    public static function clean ():bool {

        return ob_clean();

    }

    /**
     * ### Cleans and removes the active output buffer
     *
     * Discards the active buffer contents and removes the buffer from the output buffering stack.
     * @since 1.0.0
     *
     * @return bool True if the buffer was removed successfully, false otherwise.
     */
    public static function endClean ():bool {

        return ob_end_clean();

    }

    /**
     * ### Flushes the active output buffer
     *
     * Forwards the processed buffer contents to the next output layer while keeping the active buffer available.
     * @since 1.0.0
     *
     * @return bool True if the buffer was flushed successfully, false otherwise.
     */
    public static function flush ():bool {

        return ob_flush();

    }

    /**
     * ### Flushes and removes the active output buffer
     *
     * Forwards the processed buffer contents to the next output layer and removes the active output buffer.
     * @since 1.0.0
     *
     * @return bool True if the buffer was flushed and removed successfully, false otherwise.
     */
    public static function endFlush ():bool {

        return ob_end_flush();

    }

    /**
     * ### Gets the contents of the active output buffer and removes it
     *
     * Retrieves the original buffered contents, discards them from the output pipeline, and removes the buffer.
     * @since 1.0.0
     *
     * @return string|false Original buffer contents, or false if the operation fails.
     */
    public static function getClean ():string|false {

        return ob_get_clean();

    }

    /**
     * ### Gets the contents of the active output buffer
     *
     * Retrieves the current buffered contents without cleaning, flushing, or removing the active buffer.
     * @since 1.0.0
     *
     * @return string|false Current buffer contents, or false if no output buffer is active.
     */
    public static function contents ():string|false {

        return ob_get_contents();

    }

    /**
     * ### Gets, flushes, and removes the active output buffer
     *
     * Retrieves the original buffer contents, forwards the processed output to the next output layer, and removes
     * the active buffer.
     * @since 1.0.0
     *
     * @return string|false Original buffer contents, or false if the operation fails.
     */
    public static function getFlush ():string|false {

        return ob_get_flush();

    }

    /**
     * ### Gets the length of the active output buffer
     *
     * Returns the number of bytes currently stored in the active output buffer.
     * @since 1.0.0
     *
     * @return non-negative-int|false Buffer length in bytes, or false if no output buffer is active.
     */
    public static function length ():int|false {

        /** @var non-negative-int|false */
        return ob_get_length();

    }

    /**
     * ### Gets the current output buffering level
     *
     * Returns the number of active output buffers within the native PHP output buffering stack.
     * @since 1.0.0
     *
     * @return non-negative-int Number of active output buffers.
     */
    public static function level ():int {

        return ob_get_level();

    }

    /**
     * ### Gets output buffer status information
     *
     * Retrieves information about the active output buffer or every buffer within the output buffering stack.
     * @since 1.0.0
     *
     * @param bool $full_status [optional] <p>
     * If true, returns status information for every active output buffer.
     *
     * Otherwise, returns information about the active output buffer only.
     * </p>
     *
     * @return array<array-key, mixed> Native output buffer status information.
     */
    public static function status (bool $full_status = false):array {

        return ob_get_status($full_status);

    }

    /**
     * ### Gets all registered output handlers
     *
     * Returns the names of output handlers associated with the active output buffering stack.
     * @since 1.0.0
     *
     * @return array<array-key, mixed> Registered output handler names.
     */
    public static function handlers ():array {

        return ob_list_handlers();

    }

    /**
     * ### Resolves native output buffer flags
     *
     * Combines the supplied output buffer flags into a native integer bitmask using bitwise OR operations.
     *
     * If no flags are supplied, the standard native output buffer flags are returned.
     * @since 1.0.0
     *
     * @uses \FireHub\Runtime\Output\Buffer\Flag::STANDARD To retrieve the default output buffer configuration.
     *
     * @param \FireHub\Runtime\Output\Buffer\Flag ...$flags <p>
     * Output buffer flags to combine.
     * </p>
     *
     * @return int Combined native output buffer flags.
     */
    private static function resolveFlags (Flag ...$flags):int {

        if ($flags === [])
            return Flag::STANDARD->value;

        $value = 0;

        foreach ($flags as $flag)
            $value |= $flag->value;

        return $value;

    }

}