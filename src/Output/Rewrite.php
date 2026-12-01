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

use function output_add_rewrite_var;
use function output_reset_rewrite_vars;

/**
 * ### PHP Runtime Output Rewrite Utilities
 *
 * Provides low-level wrappers for registering and resetting variables used by the native PHP output URL rewriter.
 *
 * Output rewriting behavior depends on the active PHP URL rewriting configuration.
 * @since 1.0.0
 *
 * @link https://www.php.net/manual/en/ref.outcontrol.php
 */
final readonly class Rewrite extends NativeRuntime {

    /**
     * ### Registers an output rewrite variable
     *
     * Registers a name-value pair with the native PHP output URL rewriter.
     *
     * Registered variables may be appended to supported URLs or inserted into supported HTML forms according to the
     * active PHP URL rewriting configuration.
     * @since 1.0.0
     *
     * @param non-empty-string $name <p>
     * Name of the output rewrite variable.
     * </p>
     * @param string $value <p>
     * Value associated with the output rewrite variable.
     * </p>
     *
     * @return bool True if the rewrite variable was registered successfully, false otherwise.
     *
     * @note Registering the first rewrite variable may activate an additional native output buffer.
     */
    public static function add (string $name, string $value):bool {

        return output_add_rewrite_var($name, $value);

    }

    /**
     * ### Resets registered output rewrite variables
     *
     * Removes previously registered variables from the native PHP output URL rewriter.
     *
     * This operation does not reverse rewriting that has already been applied to generated output.
     * @since 1.0.0
     *
     * @return bool True if the rewrite variables were reset successfully, false otherwise.
     */
    public static function reset ():bool {

        return output_reset_rewrite_vars();

    }

}