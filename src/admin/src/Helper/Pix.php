<?php

/**
 * @package     PescWebForm
 * @copyright   (C) 2026 PescWeb - https://pescweb.com
 * @license     GNU General Public License version 2 or later
 */

namespace PescWeb\Component\PescWebForm\Administrator\Helper;

\defined('_JEXEC') or die;

/** Gera o "Pix Copia e Cola" estático (BR Code) a partir da chave. Sem dependência do Joomla. */
final class Pix
{
    public static function crc16(string $data): string
    {
        $crc = 0xFFFF;

        for ($i = 0, $n = \strlen($data); $i < $n; $i++) {
            $crc ^= \ord($data[$i]) << 8;

            for ($b = 0; $b < 8; $b++) {
                $crc = ($crc & 0x8000) ? (($crc << 1) ^ 0x1021) : ($crc << 1);
                $crc &= 0xFFFF;
            }
        }

        return strtoupper(str_pad(dechex($crc), 4, '0', STR_PAD_LEFT));
    }

    private static function ascii(string $s, int $max): string
    {
        $map = ['à' => 'a', 'á' => 'a', 'â' => 'a', 'ã' => 'a', 'ä' => 'a', 'ç' => 'c', 'è' => 'e', 'é' => 'e', 'ê' => 'e', 'ë' => 'e', 'ì' => 'i', 'í' => 'i', 'î' => 'i',
            'ï' => 'i', 'ñ' => 'n', 'ò' => 'o', 'ó' => 'o', 'ô' => 'o', 'õ' => 'o', 'ö' => 'o', 'ù' => 'u', 'ú' => 'u', 'û' => 'u', 'ü' => 'u'];
        $s = strtr(mb_strtolower(trim($s), 'UTF-8'), $map);
        $s = preg_replace('/[^a-z0-9 ]/', '', $s) ?? '';

        return strtoupper(substr($s, 0, $max));
    }

    public static function payload(string $key, string $name, string $city, string $txid = '***'): string
    {
        $f = static fn (string $id, string $v): string => $id . str_pad((string) \strlen($v), 2, '0', STR_PAD_LEFT) . $v;

        $payload = $f('00', '01') . $f('01', '11')
            . $f('26', $f('00', 'br.gov.bcb.pix') . $f('01', $key))
            . $f('52', '0000') . $f('53', '986') . $f('58', 'BR')
            . $f('59', self::ascii($name, 25) ?: 'PESCWEB')
            . $f('60', self::ascii($city, 15) ?: 'BRASIL')
            . $f('62', $f('05', preg_replace('/[^A-Za-z0-9]/', '', $txid) ?: '***'))
            . '6304';

        return $payload . self::crc16($payload);
    }
}
