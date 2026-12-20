<?php

/**
 * @package     PescWebForm
 * @copyright   (C) 2026 PescWeb - https://pescweb.com
 * @license     GNU General Public License version 2 or later
 */

namespace PescWeb\Component\PescWebForm\Administrator\Helper;

\defined('_JEXEC') or die;

/** Pasta de anexos: nomes aleatórios com extensão .dat, entregues só pelo administrador. */
final class UploadHelper
{
    public static function getDir(): string
    {
        return JPATH_ROOT . '/media/com_pescwebform_uploads';
    }

    public static function ensureDir(): bool
    {
        $dir = self::getDir();

        if (!is_dir($dir) && !@mkdir($dir, 0755, true) && !is_dir($dir)) {
            return false;
        }

        if (!is_file($dir . '/.htaccess')) {
            @file_put_contents($dir . '/.htaccess', "Require all denied\n<IfModule !mod_authz_core.c>\nDeny from all\n</IfModule>\n");
        }

        if (!is_file($dir . '/index.html')) {
            @file_put_contents($dir . '/index.html', '<!DOCTYPE html><title></title>');
        }

        return true;
    }

    public static function isValidStoredName(string $name): bool
    {
        return (bool) preg_match('/^[a-f0-9]{32}\.dat$/', $name);
    }

    public static function getPath(string $storedName): string
    {
        return self::isValidStoredName($storedName) ? self::getDir() . '/' . $storedName : '';
    }

    public static function deleteFile(string $storedName): void
    {
        $path = self::getPath($storedName);

        if ($path !== '' && is_file($path)) {
            @unlink($path);
        }
    }

    /** Apaga todos os anexos listados nos dados de um envio. */
    public static function deleteFromData(array $items): void
    {
        foreach ($items as $item) {
            if (!empty($item['file'])) {
                self::deleteFile((string) $item['file']);
            }
        }
    }
}
