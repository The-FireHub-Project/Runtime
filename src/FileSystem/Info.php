<?php declare(strict_types = 1);

/**
 * This file is part of the FireHub Project ecosystem
 *
 * @author Danijel Galić <danijel.galic@outlook.com>
 * @copyright 2026-present The FireHub Project - All rights reserved
 * @license https://opensource.org/license/Apache-2-0 Apache License, Version 2.0
 *
 * @php-version >=8.5
 * @package Runtime
 */

namespace FireHub\Runtime\FileSystem;

use FireHub\Runtime\Exception\ {
    FileInfoBufferException, FileInfoFileException, FileInfoOpenException
};
use finfo, Throwable;

/**
 * ### PHP Runtime File Information
 *
 * Provides an object-oriented wrapper around the native PHP Fileinfo extension for retrieving content-based
 * information about files and binary buffers.
 *
 * Each instance maintains its own native Fileinfo object and inspection configuration.
 *
 * Multiple inspection flags can be combined to control content detection and result formatting.
 *
 * The native Fileinfo object is automatically released when it is no longer referenced.
 *
 * <code>
 * $info = new Info([
 *     InfoFlag::MIME_TYPE,
 *     InfoFlag::PRESERVE_ATIME
 * ]);
 * </code>
 *
 * @since 1.0.0
 *
 * @link https://www.php.net/manual/en/class.finfo.php
 */
final readonly class Info {

    /**
     * ### Native Fileinfo instance
     * @since 1.0.0
     */
    private finfo $native;

    /**
     * ### Constructor
     * @since 1.0.0
     *
     * @uses self::resolveFlags() To combine the supplied inspection flags.
     *
     * @param list<\FireHub\Runtime\FileSystem\InfoFlag> $flags [optional] <p>
     * File information flags used to configure content inspection.
     * </p>
     * @param null|non-empty-string $magic_database [optional] <p>
     * Path to a custom magic database.
     *
     * If null, the native PHP Fileinfo extension determines the default magic database.
     * </p>
     *
     * @throws \FireHub\Runtime\Exception\FileInfoOpenException If the native Fileinfo object cannot be initialized.
     */
    public function __construct (array $flags = [], ?string $magic_database = null) {

        $resolved_flags = self::resolveFlags(...$flags);

        try {

            $this->native = new finfo($resolved_flags, $magic_database);

        } catch (Throwable $exception) {

            throw new FileInfoOpenException(
                previous: $exception
            );

        }

    }

    /**
     * ### Retrieves information about a binary buffer
     *
     * Inspects the specified binary-safe string using the configured magic database.
     *
     * Inspection flags supplied to this method temporarily override the configured instance flags.
     *
     * <code>
     * $info = new FileInfo([Flag::MIME_TYPE]);
     *
     * $info->buffer('The FireHub Project');
     * // 'text/plain'
     *
     * $info->buffer('The FireHub Project', [Flag::MIME_ENCODING]);
     * // 'us-ascii'
     * </code>
     * @since 1.0.0
     *
     * @uses self::resolveFlags() To combine the supplied inspection flags.
     *
     * @param string $contents <p>
     * Binary-safe contents to inspect.
     * </p>
     * @param list<\FireHub\Runtime\FileSystem\InfoFlag> $flags [optional] <p>
     * File information flags used for the current inspection.
     *
     * If empty, the currently configured instance flags are used.
     * </p>
     *
     * @throws \FireHub\Runtime\Exception\FileInfoBufferException If the buffer information cannot be retrieved.
     *
     * @return string Detected buffer information.
     */
    public function buffer (string $contents, array $flags = []):string {

        return ($information = $this->native->buffer(
            $contents,
            self::resolveFlags(...$flags)
        )) !== false
            ? $information
            : throw new FileInfoBufferException;

    }

    /**
     * ### Retrieves information about a file
     *
     * Inspects the contents of the specified file using the configured magic database.
     *
     * Inspection flags supplied to this method temporarily override the configured instance flags.
     *
     * <code>
     * $info = new FileInfo([Flag::MIME_TYPE]);
     *
     * $info->file('/storage/document.pdf');
     * // 'application/pdf'
     * </code>
     * @since 1.0.0
     *
     * @uses self::resolveFlags() To combine the supplied inspection flags.
     *
     * @param non-empty-string $path <p>
     * Path to the file to inspect.
     * </p>
     * @param list<\FireHub\Runtime\FileSystem\InfoFlag> $flags [optional] <p>
     * File information flags used for the current inspection.
     *
     * If empty, the currently configured instance flags are used.
     * </p>
     * @param null|resource $context [optional] <p>
     * Stream context used when accessing the specified file.
     * </p>
     *
     * @throws \FireHub\Runtime\Exception\FileInfoFileException If the file information cannot be retrieved.
     *
     * @return string Detected file information.
     */
    public function file (string $path, array $flags = [], mixed $context = null):string {

        return ($information = $this->native->file(
            $path,
            self::resolveFlags(...$flags),
            $context
        )) !== false
            ? $information
            : throw new FileInfoFileException;

    }

    /**
     * ### Sets file information flags
     *
     * Replaces the currently configured inspection flags of the native Fileinfo object.
     *
     * The updated flags are used by later inspection operations unless temporarily overridden.
     *
     * <code>
     * $info = new FileInfo([Flag::MIME_TYPE]);
     *
     * $info->setFlags([
     *     Flag::MIME_TYPE,
     *     Flag::MIME_ENCODING
     * ]);
     *
     * $info->buffer('The FireHub Project');
     * // 'text/plain; charset=us-ascii'
     * </code>
     *
     * @since 1.0.0
     *
     * @uses self::resolveFlags() To combine the supplied inspection flags.
     *
     * @param list<\FireHub\Runtime\FileSystem\InfoFlag> $flags <p>
     * File information flags used to replace the current inspection configuration.
     *
     * An empty list resets the configuration to the default inspection mode.
     * </p>
     *
     * @return true True on success.
     */
    public function setFlags (array $flags):true {

        /** @var true */
        return $this->native->set_flags(
            self::resolveFlags(...$flags)
        );

    }

    /**
     * ### Resolves native file information flags
     *
     * Combines the supplied file information flags into a native integer bitmask using bitwise OR operations.
     *
     * If no flags are supplied, the default native flag value is returned.
     *
     * Repeated flags do not affect the resulting bitmask.
     * @since 1.0.0
     *
     * @uses \FireHub\Runtime\FileSystem\InfoFlag::NONE To initialize the default bitmask.
     *
     * @param \FireHub\Runtime\FileSystem\InfoFlag ...$flags <p>
     * File information flags to combine.
     * </p>
     *
     * @return int Combined native file information flags.
     */
    private static function resolveFlags (InfoFlag ...$flags):int {

        $value = InfoFlag::NONE->value;

        foreach ($flags as $flag)
            $value |= $flag->value;

        return $value;

    }

}