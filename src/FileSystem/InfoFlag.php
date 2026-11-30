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

namespace FireHub\Runtime\FileSystem;

use const FILEINFO_APPLE;
use const FILEINFO_CONTINUE;
use const FILEINFO_DEVICES;
use const FILEINFO_EXTENSION;
use const FILEINFO_MIME;
use const FILEINFO_MIME_ENCODING;
use const FILEINFO_MIME_TYPE;
use const FILEINFO_NONE;
use const FILEINFO_PRESERVE_ATIME;
use const FILEINFO_RAW;
use const FILEINFO_SYMLINK;

/**
 * ### File information flags
 *
 * Defines native PHP Fileinfo flags used to control content inspection, information retrieval, and result formatting.
 *
 * Multiple flags can be combined using bitwise operators on their underlying integer values.
 * @since 1.0.0
 *
 * @link https://www.php.net/manual/en/fileinfo.constants.php
 */
enum InfoFlag:int {

    /**
     * ### Default inspection
     *
     * Performs standard content inspection without additional options.
     * @since 1.0.0
     */
    case NONE = FILEINFO_NONE;

    /**
     * ### Follow symbolic links
     *
     * Inspects the target referenced by a symbolic link.
     * @since 1.0.0
     */
    case SYMLINK = FILEINFO_SYMLINK;

    /**
     * ### MIME type
     *
     * Returns the detected media type without encoding information.
     * @since 1.0.0
     */
    case MIME_TYPE = FILEINFO_MIME_TYPE;

    /**
     * ### MIME encoding
     *
     * Returns the detected encoding of the inspected contents.
     * @since 1.0.0
     */
    case MIME_ENCODING = FILEINFO_MIME_ENCODING;

    /**
     * ### MIME type and encoding
     *
     * Returns both the detected media type and its encoding.
     * @since 1.0.0
     */
    case MIME = FILEINFO_MIME;

    /**
     * ### Inspect special devices
     *
     * Enables content inspection of block devices and character devices.
     * @since 1.0.0
     *
     * @warning Inspecting special devices may cause blocking operations.
     */
    case DEVICES = FILEINFO_DEVICES;

    /**
     * ### Continue inspection
     *
     * Includes later matching results instead of stopping after the initial match.
     * @since 1.0.0
     */
    case CONTINUE = FILEINFO_CONTINUE;

    /**
     * ### Preserve access time
     *
     * Attempts to retain the original file access timestamp during content inspection.
     * @since 1.0.0
     */
    case PRESERVE_ATIME = FILEINFO_PRESERVE_ATIME;

    /**
     * ### Raw output
     *
     * Preserves non-printable characters without converting them into escaped octal sequences.
     * @since 1.0.0
     */
    case RAW = FILEINFO_RAW;

    /**
     * ### Filename extensions
     *
     * Returns filename extensions associated with the detected content type.
     *
     * Forward slashes separate multiple recognized extensions.
     *
     * Unrecognized content types may produce a question mark placeholder.
     * @since 1.0.0
     */
    case EXTENSION = FILEINFO_EXTENSION;

    /**
     * ### Apple file information
     *
     * Returns Apple-specific file creator and type identifiers.
     * @since 1.0.0
     */
    case APPLE = FILEINFO_APPLE;

}