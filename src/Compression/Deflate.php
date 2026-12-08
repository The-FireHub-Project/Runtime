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

namespace FireHub\Runtime\Compression;

use FireHub\Core\Boundary\Runtime\NativeRuntime;
use FireHub\Runtime\Exception\ {
    CompressionException, CompressionUnavailableException, DecompressionException,
    DecompressionUnavailableException, InvalidCompressionLevelException, InvalidDecompressionLengthException
};
use FireHub\Runtime\Func;
use FireHub\Runtime\Str\SB\Inspection;
use ValueError;

use function gzdeflate;
use function gzinflate;

/**
 * ### PHP Runtime raw DEFLATE compression utilities
 *
 * Provides validated wrappers around native PHP raw DEFLATE compression and decompression functions.
 *
 * The supplied data is treated as a sequence of bytes without character-encoding conversion.
 *
 * Compression and decompression availability are evaluated independently.
 *
 * This component requires the PHP Zlib extension.
 * @since 1.0.0
 */
final readonly class Deflate extends NativeRuntime {

    /**
     * ### Compresses data using the raw DEFLATE format
     *
     * Creates a raw DEFLATE-compressed representation of the supplied data.
     * @since 1.0.0
     *
     * @uses \FireHub\Runtime\Func::isFunction() To check if the native DEFLATE compression function is available.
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
     * @throws \FireHub\Runtime\Exception\CompressionUnavailableException If the native DEFLATE compression function
     * is unavailable.
     * @throws \FireHub\Runtime\Exception\InvalidCompressionLevelException If the compression level is invalid.
     * @throws \FireHub\Runtime\Exception\CompressionException If DEFLATE compression fails.
     *
     * @return string Raw DEFLATE-compressed binary data.
     */
    public static function compress (string $data, int $level = -1):string {

        if (!Func::isFunction('gzdeflate'))
            throw new CompressionUnavailableException;

        if ($level < -1 || $level > 9)
            throw new InvalidCompressionLevelException(
                context: [
                    'level' => $level
                ]
            );

        try {

            $compressed = gzdeflate($data, $level);

        } catch (ValueError $error) {

            throw new CompressionException(
                previous: $error
            );

        }

        if ($compressed === false)
            throw new CompressionException;

        return $compressed;

    }

    /**
     * ### Decompresses raw DEFLATE-compressed data
     *
     * Restores the original data from its raw DEFLATE-compressed representation.
     * @since 1.0.0
     *
     * @uses \FireHub\Runtime\Func::isFunction() To check if the native DEFLATE decompression function is available.
     * @uses \FireHub\Runtime\Str\SB\Inspection::length() To check the length of the decompressed data.
     *
     * @param string $data <p>
     * Raw DEFLATE-compressed data.
     * </p>
     * @param non-negative-int $max_length [optional] <p>
     * Maximum length of the decompressed data in bytes.
     *
     * A value of 0 disables the explicit output length limit.
     * </p>
     *
     * @throws \FireHub\Runtime\Exception\DecompressionUnavailableException If the native DEFLATE decompression
     * function is unavailable.
     * @throws \FireHub\Runtime\Exception\InvalidDecompressionLengthException If the maximum output length is negative.
     * @throws \FireHub\Runtime\Exception\DecompressionException If DEFLATE decompression fails or exceeds the
     * configured output limit.
     *
     * @return string Decompressed binary data.
     */
    public static function decompress (string $data, int $max_length = 0):string {

        if (!Func::isFunction('gzinflate'))
            throw new DecompressionUnavailableException;

        if ($max_length < 0)
            throw new InvalidDecompressionLengthException(
                context: [
                    'max_length' => $max_length
                ]
            );

        try {

            $decompressed = gzinflate($data, $max_length);

        } catch (ValueError $error) {

            throw new DecompressionException(
                previous: $error
            );

        }

        if ($decompressed === false)
            throw new DecompressionException;

        if ($max_length > 0 && Inspection::length($decompressed) > $max_length)
            throw new DecompressionException(
                context: ['max_length' => $max_length]
            );

        return $decompressed;

    }

}