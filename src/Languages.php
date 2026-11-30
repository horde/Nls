<?php

declare(strict_types=1);

/**
 * Copyright 1999-2026 Horde LLC (http://www.horde.org/)
 *
 * See the enclosed file LICENSE for license information (LGPL). If you
 * did not receive this file, see http://www.horde.org/licenses/lgpl21.
 *
 * @category  Horde
 * @license   http://www.horde.org/licenses/lgpl21 LGPL 2.1
 * @package   Nls
 */

namespace Horde\Nls;

use ArrayIterator;
use Countable;
use IteratorAggregate;
use LogicException;
use ArrayAccess;

/**
 * ISO-639-1 language codes.
 *
 * Provides array-like read-only access. Translation is an explicit action
 * via the translated() method.
 *
 * @category  Horde
 * @license   http://www.horde.org/licenses/lgpl21 LGPL 2.1
 * @package   Nls
 *
 * @implements IteratorAggregate<string, string>
 */
class Languages implements IteratorAggregate, ArrayAccess, Countable
{
    private ?array $data = null;

    private ?array $translated = null;

    /**
     * Returns all data entries (English).
     *
     * @return array<string, string>
     */
    public function all(): array
    {
        if ($this->data === null) {
            $this->data = [
                'aa' => 'Afar',
                'ab' => 'Abkhaz',
                'ae' => 'Avestan',
                'af' => 'Afrikaans',
                'ak' => 'Akan',
                'am' => 'Amharic',
                'an' => 'Aragonese',
                'ar' => 'Arabic',
                'as' => 'Assamese',
                'av' => 'Avaric',
                'ay' => 'Aymara',
                'az' => 'Azerbaijani',
                'ba' => 'Bashkir',
                'be' => 'Belarusian',
                'bg' => 'Bulgarian',
                'bh' => 'Bihari',
                'bi' => 'Bislama',
                'bm' => 'Bambara',
                'bn' => 'Bengali',
                'bo' => 'Tibetan Standard, Tibetan, Central',
                'br' => 'Breton',
                'bs' => 'Bosnian',
                'ca' => 'Catalan; Valencian',
                'ce' => 'Chechen',
                'ch' => 'Chamorro',
                'co' => 'Corsican',
                'cr' => 'Cree',
                'cs' => 'Czech',
                'cu' => 'Old Church Slavonic, Church Slavic, Church Slavonic, Old Bulgarian, Old Slavonic',
                'cv' => 'Chuvash',
                'cy' => 'Welsh',
                'da' => 'Danish',
                'de' => 'German',
                'dv' => 'Divehi; Dhivehi; Maldivian;',
                'dz' => 'Dzongkha',
                'ee' => 'Ewe',
                'el' => 'Greek, Modern',
                'en' => 'English',
                'eo' => 'Esperanto',
                'es' => 'Spanish; Castilian',
                'et' => 'Estonian',
                'eu' => 'Basque',
                'fa' => 'Persian',
                'ff' => 'Fula; Fulah; Pulaar; Pular',
                'fi' => 'Finnish',
                'fj' => 'Fijian',
                'fo' => 'Faroese',
                'fr' => 'French',
                'fy' => 'Western Frisian',
                'ga' => 'Irish',
                'gd' => 'Scottish Gaelic; Gaelic',
                'gl' => 'Galician',
                'gn' => 'Guarani',
                'gu' => 'Gujarati',
                'gv' => 'Manx',
                'ha' => 'Hausa',
                'he' => 'Hebrew (modern)',
                'hi' => 'Hindi',
                'ho' => 'Hiri Motu',
                'hr' => 'Croatian',
                'ht' => 'Haitian; Haitian Creole',
                'hu' => 'Hungarian',
                'hy' => 'Armenian',
                'hz' => 'Herero',
                'ia' => 'Interlingua',
                'id' => 'Indonesian',
                'ie' => 'Interlingue',
                'ig' => 'Igbo',
                'ii' => 'Nuosu',
                'ik' => 'Inupiaq',
                'io' => 'Ido',
                'is' => 'Icelandic',
                'it' => 'Italian',
                'iu' => 'Inuktitut',
                'ja' => 'Japanese',
                'jv' => 'Javanese',
                'ka' => 'Georgian',
                'kg' => 'Kongo',
                'ki' => 'Kikuyu, Gikuyu',
                'kj' => 'Kwanyama, Kuanyama',
                'kk' => 'Kazakh',
                'kl' => 'Kalaallisut, Greenlandic',
                'km' => 'Khmer',
                'kn' => 'Kannada',
                'ko' => 'Korean',
                'kr' => 'Kanuri',
                'ks' => 'Kashmiri',
                'ku' => 'Kurdish',
                'kv' => 'Komi',
                'kw' => 'Cornish',
                'ky' => 'Kirghiz, Kyrgyz',
                'la' => 'Latin',
                'lb' => 'Luxembourgish, Letzeburgesch',
                'lg' => 'Luganda',
                'li' => 'Limburgish, Limburgan, Limburger',
                'ln' => 'Lingala',
                'lo' => 'Lao',
                'lt' => 'Lithuanian',
                'lu' => 'Luba-Katanga',
                'lv' => 'Latvian',
                'mg' => 'Malagasy',
                'mh' => 'Marshallese',
                'mi' => 'Maori',
                'mk' => 'Macedonian',
                'ml' => 'Malayalam',
                'mn' => 'Mongolian',
                'mr' => 'Marathi',
                'ms' => 'Malay',
                'mt' => 'Maltese',
                'my' => 'Burmese',
                'na' => 'Nauru',
                'nb' => 'Norwegian Bokmål',
                'nd' => 'North Ndebele',
                'ne' => 'Nepali',
                'ng' => 'Ndonga',
                'nl' => 'Dutch',
                'nn' => 'Norwegian Nynorsk',
                'no' => 'Norwegian',
                'nr' => 'South Ndebele',
                'nv' => 'Navajo, Navaho',
                'ny' => 'Chichewa; Chewa; Nyanja',
                'oc' => 'Occitan',
                'oj' => 'Ojibwe, Ojibwa',
                'om' => 'Oromo',
                'or' => 'Oriya',
                'os' => 'Ossetian, Ossetic',
                'pa' => 'Panjabi, Punjabi',
                'pi' => 'Pali',
                'pl' => 'Polish',
                'ps' => 'Pashto, Pushto',
                'pt' => 'Portuguese',
                'qu' => 'Quechua',
                'rm' => 'Romansh',
                'rn' => 'Kirundi',
                'ro' => 'Romanian, Moldavian, Moldovan',
                'ru' => 'Russian',
                'rw' => 'Kinyarwanda',
                'sa' => 'Sanskrit',
                'sc' => 'Sardinian',
                'sd' => 'Sindhi',
                'se' => 'Northern Sami',
                'sg' => 'Sango',
                'si' => 'Sinhala, Sinhalese',
                'sk' => 'Slovak',
                'sl' => 'Slovene',
                'sm' => 'Samoan',
                'sn' => 'Shona',
                'so' => 'Somali',
                'sq' => 'Albanian',
                'sr' => 'Serbian',
                'ss' => 'Swati',
                'st' => 'Southern Sotho',
                'su' => 'Sundanese',
                'sv' => 'Swedish',
                'sw' => 'Swahili',
                'ta' => 'Tamil',
                'te' => 'Telugu',
                'tg' => 'Tajik',
                'th' => 'Thai',
                'ti' => 'Tigrinya',
                'tk' => 'Turkmen',
                'tl' => 'Tagalog',
                'tn' => 'Tswana',
                'to' => 'Tonga (Tonga Islands)',
                'tr' => 'Turkish',
                'ts' => 'Tsonga',
                'tt' => 'Tatar',
                'tw' => 'Twi',
                'ty' => 'Tahitian',
                'ug' => 'Uighur, Uyghur',
                'uk' => 'Ukrainian',
                'ur' => 'Urdu',
                'uz' => 'Uzbek',
                've' => 'Venda',
                'vi' => 'Vietnamese',
                'vo' => 'Volapük',
                'wa' => 'Walloon',
                'wo' => 'Wolof',
                'xh' => 'Xhosa',
                'yi' => 'Yiddish',
                'yo' => 'Yoruba',
                'za' => 'Zhuang, Chuang',
                'zh' => 'Chinese',
                'zu' => 'Zulu',
            ];
        }

        return $this->data;
    }

    /**
     * Returns translated data, sorted by locale.
     *
     * @return array<string, string>
     */
    public function translated(): array
    {
        if ($this->translated === null) {
            $this->translated = array_map(
                static fn(string $name): string => Translation::t($name),
                $this->all(),
            );
            \Horde\Util\Collation::asort($this->translated);
        }

        return $this->translated;
    }
    /**
     * Lookup a single entry by code.
     */
    public function get(string $code): ?string
    {
        return $this->all()[strtolower($code)] ?? null;
    }

    public function getIterator(): ArrayIterator
    {
        return new ArrayIterator($this->all());
    }

    public function offsetExists(mixed $offset): bool
    {
        return isset($this->all()[strtolower((string) $offset)]);
    }

    public function offsetGet(mixed $offset): mixed
    {
        return $this->get((string) $offset);
    }

    public function offsetSet(mixed $offset, mixed $value): void
    {
        throw new LogicException('Languages is read-only.');
    }

    public function offsetUnset(mixed $offset): void
    {
        throw new LogicException('Languages is read-only.');
    }

    public function count(): int
    {
        return count($this->all());
    }
}
