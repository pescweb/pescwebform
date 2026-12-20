<?php

/**
 * @package     PescWebForm
 * @copyright   (C) 2026 PescWeb - https://pescweb.com
 * @license     GNU General Public License version 2 or later
 */

namespace PescWeb\Component\PescWebForm\Administrator\Helper;

\defined('_JEXEC') or die;

/** Validações brasileiras e gerais, sem dependência do Joomla (facilita testes). */
final class Validators
{
    public static function digits(string $v): string
    {
        return preg_replace('/\D+/', '', $v) ?? '';
    }

    public static function cpf(string $v): bool
    {
        $d = self::digits($v);

        if (\strlen($d) !== 11 || preg_match('/^(\d)\1{10}$/', $d)) {
            return false;
        }

        for ($t = 9; $t < 11; $t++) {
            $sum = 0;

            for ($c = 0; $c < $t; $c++) {
                $sum += (int) $d[$c] * (($t + 1) - $c);
            }

            if ((int) $d[$t] !== (((10 * $sum) % 11) % 10)) {
                return false;
            }
        }

        return true;
    }

    public static function cnpj(string $v): bool
    {
        $d = self::digits($v);

        if (\strlen($d) !== 14 || preg_match('/^(\d)\1{13}$/', $d)) {
            return false;
        }

        $weights = [[5, 4, 3, 2, 9, 8, 7, 6, 5, 4, 3, 2], [6, 5, 4, 3, 2, 9, 8, 7, 6, 5, 4, 3, 2]];

        foreach ($weights as $n => $w) {
            $sum = 0;

            foreach ($w as $i => $weight) {
                $sum += (int) $d[$i] * $weight;
            }

            $r  = $sum % 11;
            $dv = $r < 2 ? 0 : 11 - $r;

            if ((int) $d[12 + $n] !== $dv) {
                return false;
            }
        }

        return true;
    }

    public static function cep(string $v): bool
    {
        return \strlen(self::digits($v)) === 8;
    }

    /** Telefone: 8 a 15 dígitos, aceitando +, parênteses, espaços e hífens. */
    public static function phone(string $v): bool
    {
        if (!preg_match('/^[0-9 ()+.\-]+$/', $v)) {
            return false;
        }

        $n = \strlen(self::digits($v));

        return $n >= 8 && $n <= 15;
    }

    public static function date(string $v): bool
    {
        $d = \DateTime::createFromFormat('Y-m-d', $v);

        return $d !== false && $d->format('Y-m-d') === $v;
    }

    /** Remove acentos e deixa só [a-z0-9_]. */
    public static function slug(string $s, int $max = 40): string
    {
        $map = ['à' => 'a', 'á' => 'a', 'â' => 'a', 'ã' => 'a', 'ä' => 'a', 'å' => 'a', 'ç' => 'c', 'è' => 'e', 'é' => 'e', 'ê' => 'e', 'ë' => 'e',
            'ì' => 'i', 'í' => 'i', 'î' => 'i', 'ï' => 'i', 'ñ' => 'n', 'ò' => 'o', 'ó' => 'o', 'ô' => 'o', 'õ' => 'o', 'ö' => 'o',
            'ù' => 'u', 'ú' => 'u', 'û' => 'u', 'ü' => 'u', 'ý' => 'y', 'ÿ' => 'y'];
        $s = strtr(mb_strtolower(trim($s), 'UTF-8'), $map);
        $s = trim(preg_replace('/[^a-z0-9]+/', '_', $s) ?? '', '_');

        return substr($s, 0, $max);
    }
}
