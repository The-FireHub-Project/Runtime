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

namespace FireHub\Runtime\Compression;

use FireHub\Core\Boundary\Runtime\NativeRuntime;

use function gzdecode;
use function gzencode;

/**
 * ### PHP Runtime GZIP compression utilities
 *
 * Provides direct wrappers around native PHP GZIP compression and decompression functions while preserving
 * their native return values and execution semantics.
 *
 * The supplied data is treated as a sequence of bytes without character encoding conversion.
 *
 * This component requires the PHP Zlib extension.
 * @since 1.0.0
 */
final readonly class Gzip extends NativeRuntime {

    /**
     * ### Compresses data using the GZIP format
     *
     * Creates a GZIP-compressed representation of the supplied data.
     * @since 1.0.0
     *
     * @param string $data <p>
     * Data to compress.
     * </p>
     * @param int<-1, 9> $level [optional] <p>
     * Compression level ranging from 0 for no compression to 9 for maximum compression.
     *
     * A value of -1 uses the default compression level.
     * </p>
     *
     * @return string|false GZIP-compressed data, or false on failure.
     */
    public static function compress (string $data, int $level = -1):string|false {

        return gzencode($data, $level);

    }

    /**
     * ### Decompresses GZIP-compressed data
     *
     * Restores the original data from its GZIP-compressed representation.
     * @since 1.0.0
     *
     * @param string $data <p>
     * GZIP-compressed data.
     * </p>
     * @param non-negative-int $max_length [optional] <p>
     * Maximum length of the decompressed data in bytes.
     *
     * A value of 0 disables the explicit output length limit.
     * </p>
     *
     * @return string|false Decompressed data, or false on failure.
     */
    public static function decompress (string $data, int $max_length = 0):string|false {

        return gzdecode($data, $max_length);

    }

}