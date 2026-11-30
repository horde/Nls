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
 * ISO-3166 country codes.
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
class Countries implements IteratorAggregate, ArrayAccess, Countable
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
                'AD' => 'Andorra',
                'AE' => 'United Arab Emirates',
                'AF' => 'Afghanistan',
                'AG' => 'Antigua and Barbuda',
                'AI' => 'Anguilla',
                'AL' => 'Albania',
                'AM' => 'Armenia',
                'AO' => 'Angola',
                'AQ' => 'Antarctica',
                'AR' => 'Argentina',
                'AS' => 'American Samoa',
                'AT' => 'Austria',
                'AU' => 'Australia',
                'AW' => 'Aruba',
                'AX' => 'Åland Islands',
                'AZ' => 'Azerbaijan',
                'BA' => 'Bosnia and Herzegovina',
                'BB' => 'Barbados',
                'BD' => 'Bangladesh',
                'BE' => 'Belgium',
                'BF' => 'Burkina Faso',
                'BG' => 'Bulgaria',
                'BH' => 'Bahrain',
                'BI' => 'Burundi',
                'BJ' => 'Benin',
                'BL' => 'Saint Barthélemy',
                'BM' => 'Bermuda',
                'BN' => 'Brunei Darussalam',
                'BO' => 'Bolivia, Plurinational State of',
                'BQ' => 'Bonaire, Sint Eustatius and Saba',
                'BR' => 'Brazil',
                'BS' => 'Bahamas',
                'BT' => 'Bhutan',
                'BV' => 'Bouvet Island',
                'BW' => 'Botswana',
                'BY' => 'Belarus',
                'BZ' => 'Belize',
                'CA' => 'Canada',
                'CC' => 'Cocos (Keeling) Islands',
                'CD' => 'Congo, the Democratic Republic of the',
                'CF' => 'Central African Republic',
                'CG' => 'Congo',
                'CH' => 'Switzerland',
                'CI' => 'Côte d\'Ivoire',
                'CK' => 'Cook Islands',
                'CL' => 'Chile',
                'CM' => 'Cameroon',
                'CN' => 'China',
                'CO' => 'Colombia',
                'CR' => 'Costa Rica',
                'CU' => 'Cuba',
                'CV' => 'Cabo Verde',
                'CW' => 'Curaçao',
                'CX' => 'Christmas Island',
                'CY' => 'Cyprus',
                'CZ' => 'Czechia',
                'DE' => 'Germany',
                'DJ' => 'Djibouti',
                'DK' => 'Denmark',
                'DM' => 'Dominica',
                'DO' => 'Dominican Republic',
                'DZ' => 'Algeria',
                'EC' => 'Ecuador',
                'EE' => 'Estonia',
                'EG' => 'Egypt',
                'EH' => 'Western Sahara',
                'ER' => 'Eritrea',
                'ES' => 'Spain',
                'ET' => 'Ethiopia',
                'FI' => 'Finland',
                'FJ' => 'Fiji',
                'FK' => 'Falkland Islands (Malvinas)',
                'FM' => 'Micronesia, Federated States of',
                'FO' => 'Faroe Islands',
                'FR' => 'France',
                'GA' => 'Gabon',
                'GB' => 'United Kingdom',
                'GD' => 'Grenada',
                'GE' => 'Georgia',
                'GF' => 'French Guiana',
                'GG' => 'Guernsey',
                'GH' => 'Ghana',
                'GI' => 'Gibraltar',
                'GL' => 'Greenland',
                'GM' => 'Gambia',
                'GN' => 'Guinea',
                'GP' => 'Guadeloupe',
                'GQ' => 'Equatorial Guinea',
                'GR' => 'Greece',
                'GS' => 'South Georgia and the South Sandwich Islands',
                'GT' => 'Guatemala',
                'GU' => 'Guam',
                'GW' => 'Guinea-Bissau',
                'GY' => 'Guyana',
                'HK' => 'Hong Kong',
                'HM' => 'Heard Island and McDonald Islands',
                'HN' => 'Honduras',
                'HR' => 'Croatia',
                'HT' => 'Haiti',
                'HU' => 'Hungary',
                'ID' => 'Indonesia',
                'IE' => 'Ireland',
                'IL' => 'Israel',
                'IM' => 'Isle of Man',
                'IN' => 'India',
                'IO' => 'British Indian Ocean Territory',
                'IQ' => 'Iraq',
                'IR' => 'Iran, Islamic Republic of',
                'IS' => 'Iceland',
                'IT' => 'Italy',
                'JE' => 'Jersey',
                'JM' => 'Jamaica',
                'JO' => 'Jordan',
                'JP' => 'Japan',
                'KE' => 'Kenya',
                'KG' => 'Kyrgyzstan',
                'KH' => 'Cambodia',
                'KI' => 'Kiribati',
                'KM' => 'Comoros',
                'KN' => 'Saint Kitts and Nevis',
                'KP' => 'Korea, Democratic People\'s Republic of',
                'KR' => 'Korea, Republic of',
                'KW' => 'Kuwait',
                'KY' => 'Cayman Islands',
                'KZ' => 'Kazakhstan',
                'LA' => 'Lao People\'s Democratic Republic',
                'LB' => 'Lebanon',
                'LC' => 'Saint Lucia',
                'LI' => 'Liechtenstein',
                'LK' => 'Sri Lanka',
                'LR' => 'Liberia',
                'LS' => 'Lesotho',
                'LT' => 'Lithuania',
                'LU' => 'Luxembourg',
                'LV' => 'Latvia',
                'LY' => 'Libya',
                'MA' => 'Morocco',
                'MC' => 'Monaco',
                'MD' => 'Moldova, Republic of',
                'ME' => 'Montenegro',
                'MF' => 'Saint Martin (French part)',
                'MG' => 'Madagascar',
                'MH' => 'Marshall Islands',
                'MK' => 'North Macedonia',
                'ML' => 'Mali',
                'MM' => 'Myanmar',
                'MN' => 'Mongolia',
                'MO' => 'Macao',
                'MP' => 'Northern Mariana Islands',
                'MQ' => 'Martinique',
                'MR' => 'Mauritania',
                'MS' => 'Montserrat',
                'MT' => 'Malta',
                'MU' => 'Mauritius',
                'MV' => 'Maldives',
                'MW' => 'Malawi',
                'MX' => 'Mexico',
                'MY' => 'Malaysia',
                'MZ' => 'Mozambique',
                'NA' => 'Namibia',
                'NC' => 'New Caledonia',
                'NE' => 'Niger',
                'NF' => 'Norfolk Island',
                'NG' => 'Nigeria',
                'NI' => 'Nicaragua',
                'NL' => 'Netherlands',
                'NO' => 'Norway',
                'NP' => 'Nepal',
                'NR' => 'Nauru',
                'NU' => 'Niue',
                'NZ' => 'New Zealand',
                'OM' => 'Oman',
                'PA' => 'Panama',
                'PE' => 'Peru',
                'PF' => 'French Polynesia',
                'PG' => 'Papua New Guinea',
                'PH' => 'Philippines',
                'PK' => 'Pakistan',
                'PL' => 'Poland',
                'PM' => 'Saint Pierre and Miquelon',
                'PN' => 'Pitcairn',
                'PR' => 'Puerto Rico',
                'PS' => 'Palestine, State of',
                'PT' => 'Portugal',
                'PW' => 'Palau',
                'PY' => 'Paraguay',
                'QA' => 'Qatar',
                'RE' => 'Réunion',
                'RO' => 'Romania',
                'RS' => 'Serbia',
                'RU' => 'Russian Federation',
                'RW' => 'Rwanda',
                'SA' => 'Saudi Arabia',
                'SB' => 'Solomon Islands',
                'SC' => 'Seychelles',
                'SD' => 'Sudan',
                'SE' => 'Sweden',
                'SG' => 'Singapore',
                'SH' => 'Saint Helena, Ascension and Tristan da Cunha',
                'SI' => 'Slovenia',
                'SJ' => 'Svalbard and Jan Mayen',
                'SK' => 'Slovakia',
                'SL' => 'Sierra Leone',
                'SM' => 'San Marino',
                'SN' => 'Senegal',
                'SO' => 'Somalia',
                'SR' => 'Suriname',
                'SS' => 'South Sudan',
                'ST' => 'Sao Tome and Principe',
                'SV' => 'El Salvador',
                'SX' => 'Sint Maarten (Dutch part)',
                'SY' => 'Syrian Arab Republic',
                'SZ' => 'Eswatini',
                'TC' => 'Turks and Caicos Islands',
                'TD' => 'Chad',
                'TF' => 'French Southern Territories',
                'TG' => 'Togo',
                'TH' => 'Thailand',
                'TJ' => 'Tajikistan',
                'TK' => 'Tokelau',
                'TL' => 'Timor-Leste',
                'TM' => 'Turkmenistan',
                'TN' => 'Tunisia',
                'TO' => 'Tonga',
                'TR' => 'Türkiye',
                'TT' => 'Trinidad and Tobago',
                'TV' => 'Tuvalu',
                'TW' => 'Taiwan, Province of China',
                'TZ' => 'Tanzania, United Republic of',
                'UA' => 'Ukraine',
                'UG' => 'Uganda',
                'UM' => 'United States Minor Outlying Islands',
                'US' => 'United States',
                'UY' => 'Uruguay',
                'UZ' => 'Uzbekistan',
                'VA' => 'Holy See (Vatican City State)',
                'VC' => 'Saint Vincent and the Grenadines',
                'VE' => 'Venezuela, Bolivarian Republic of',
                'VG' => 'Virgin Islands, British',
                'VI' => 'Virgin Islands, U.S.',
                'VN' => 'Viet Nam',
                'VU' => 'Vanuatu',
                'WF' => 'Wallis and Futuna',
                'WS' => 'Samoa',
                'YE' => 'Yemen',
                'YT' => 'Mayotte',
                'ZA' => 'South Africa',
                'ZM' => 'Zambia',
                'ZW' => 'Zimbabwe',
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
        return $this->all()[strtoupper($code)] ?? null;
    }

    public function getIterator(): ArrayIterator
    {
        return new ArrayIterator($this->all());
    }

    public function offsetExists(mixed $offset): bool
    {
        return isset($this->all()[strtoupper((string) $offset)]);
    }

    public function offsetGet(mixed $offset): mixed
    {
        return $this->get((string) $offset);
    }

    public function offsetSet(mixed $offset, mixed $value): void
    {
        throw new LogicException('Countries is read-only.');
    }

    public function offsetUnset(mixed $offset): void
    {
        throw new LogicException('Countries is read-only.');
    }

    public function count(): int
    {
        return count($this->all());
    }
}
