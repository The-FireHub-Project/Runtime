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
use FireHub\Core\Type\Str\Encoding;
use FireHub\Runtime\Html\ {
    Flag\Document, Flag\Error, Flag\Quote, TranslationTable
};

use function get_html_translation_table;
use function html_entity_decode;
use function htmlentities;
use function htmlspecialchars;
use function htmlspecialchars_decode;

use const ENT_DISALLOWED;

/**
 * ### PHP Runtime HTML Utilities
 *
 * Provides low-level wrappers for HTML entity encoding, decoding, and character translation using native PHP
 * functions.
 *
 * This component exposes HTML processing capabilities through a consistent FireHub Runtime API while preserving
 * native PHP HTML entity processing semantics.
 * @since 1.0.0
 */
final readonly class Html extends NativeRuntime {

    /**
     * ### Converts special characters to HTML entities
     *
     * Converts characters with special significance in HTML to their corresponding entity representations.
     * @since 1.0.0
     *
     * @param string $value <p>
     * String to encode.
     * </p>
     * @param \FireHub\Runtime\Html\Flag\Quote $quote [optional] <p>
     * Quote handling option.
     * </p>
     * @param \FireHub\Runtime\Html\Flag\Document $document [optional] <p>
     * Document standard used during encoding.
     * </p>
     * @param \FireHub\Runtime\Html\Flag\Error $error [optional] <p>
     * Invalid character sequence handling option.
     * </p>
     * @param null|\FireHub\Core\Type\Str\Encoding $encoding [optional] <p>
     * Character encoding used to interpret the supplied string.
     *
     * If null, the default_charset configuration directive is used.
     * </p>
     * @param bool $double_encode [optional] <p>
     * Whether existing HTML entities should be encoded again.
     * </p>
     * @param bool $disallowed [optional] <p>
     * Whether code points disallowed by the selected document standard should be replaced.
     * </p>
     *
     * @return string HTML encoded string.
     */
    public static function specialChars (string $value, Quote $quote = Quote::QUOTES, Document $document = Document::HTML401, Error $error = Error::SUBSTITUTE, ?Encoding $encoding = null, bool $double_encode = true, bool $disallowed = false):string {

        return htmlspecialchars(
            $value,
            $quote->value | $document->value | $error->value | ($disallowed ? ENT_DISALLOWED : 0),
            $encoding?->value,
            $double_encode
        );

    }

    /**
     * ### Converts special HTML entities back to characters
     *
     * Reverses the conversion performed by htmlspecialchars() for supported special HTML entities.
     * @since 1.0.0
     *
     * @param string $value <p>
     * String containing HTML entities.
     * </p>
     * @param \FireHub\Runtime\Html\Flag\Quote $quote [optional] <p>
     * Quote handling option.
     * </p>
     * @param \FireHub\Runtime\Html\Flag\Document $document [optional] <p>
     * Document standard used during decoding.
     * </p>
     *
     * @return string HTML decoded string.
     */
    public static function specialCharsDecode (string $value, Quote $quote = Quote::QUOTES, Document $document = Document::HTML401):string {

        return htmlspecialchars_decode(
            $value,
            $quote->value | $document->value
        );

    }

    /**
     * ### Converts applicable characters to HTML entities
     *
     * Converts characters that have corresponding HTML entity representations according to the selected document
     * standard and character encoding.
     * @since 1.0.0
     *
     * @param string $value <p>
     * String to encode.
     * </p>
     * @param \FireHub\Runtime\Html\Flag\Quote $quote [optional] <p>
     * Quote handling option.
     * </p>
     * @param \FireHub\Runtime\Html\Flag\Document $document [optional] <p>
     * Document standard used during encoding.
     * </p>
     * @param \FireHub\Runtime\Html\Flag\Error $error [optional] <p>
     * Invalid character sequence handling option.
     * </p>
     * @param null|\FireHub\Core\Type\Str\Encoding $encoding [optional] <p>
     * Character encoding used to interpret the supplied string.
     *
     * If null, the default_charset configuration directive is used.
     * </p>
     * @param bool $double_encode [optional] <p>
     * Whether existing HTML entities should be encoded again.
     * </p>
     * @param bool $disallowed [optional] <p>
     * Whether code points disallowed by the selected document standard should be replaced.
     * </p>
     *
     * @return string HTML encoded string.
     */
    public static function entities (string $value, Quote $quote = Quote::QUOTES, Document $document = Document::HTML401, Error $error = Error::SUBSTITUTE, ?Encoding $encoding = null, bool $double_encode = true, bool $disallowed = false):string {

        return htmlentities(
            $value,
            $quote->value | $document->value | $error->value | ($disallowed ? ENT_DISALLOWED : 0),
            $encoding?->value,
            $double_encode
        );

    }

    /**
     * ### Converts HTML entities to their corresponding characters
     *
     * Decodes supported named and numeric HTML character references according to the selected document standard
     * and character encoding.
     * @since 1.0.0
     *
     * @param string $value <p>
     * String containing HTML entities.
     * </p>
     * @param \FireHub\Runtime\Html\Flag\Quote $quote [optional] <p>
     * Quote handling option.
     * </p>
     * @param \FireHub\Runtime\Html\Flag\Document $document [optional] <p>
     * Document standard used during decoding.
     * </p>
     * @param null|\FireHub\Core\Type\Str\Encoding $encoding [optional] <p>
     * Character encoding used for the decoded string.
     *
     * If null, the default_charset configuration directive is used.
     * </p>
     *
     * @return string HTML decoded string.
     */
    public static function entityDecode (string $value, Quote $quote = Quote::QUOTES, Document $document = Document::HTML401, ?Encoding $encoding = null):string {

        return html_entity_decode(
            $value,
            $quote->value | $document->value | Error::SUBSTITUTE->value,
            $encoding?->value
        );

    }

    /**
     * ### Gets the HTML character translation table
     *
     * Retrieves character-to-entity mappings used by htmlspecialchars() or htmlentities() according to the
     * selected translation table, document standard, and character encoding.
     * @since 1.0.0
     *
     * @param \FireHub\Runtime\Html\TranslationTable $table [optional] <p>
     * HTML translation table to retrieve.
     * </p>
     * @param \FireHub\Runtime\Html\Flag\Quote $quote [optional] <p>
     * Quote handling option.
     * </p>
     * @param \FireHub\Runtime\Html\Flag\Document $document [optional] <p>
     * Document standard used to construct the translation table.
     * </p>
     * @param \FireHub\Core\Type\Str\Encoding $encoding [optional] <p>
     * Character encoding used to construct the translation table.
     * </p>
     *
     * @return array<string, string> Character-to-entity translation table.
     */
    public static function translationTable (TranslationTable $table = TranslationTable::SPECIAL_CHARS, Quote $quote = Quote::QUOTES, Document $document = Document::HTML401, Encoding $encoding = Encoding::UTF_8):array {

        return get_html_translation_table(
            $table->value,
            $quote->value | $document->value,
            $encoding->value
        );

    }

}