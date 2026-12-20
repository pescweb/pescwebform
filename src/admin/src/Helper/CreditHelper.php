<?php

/**
 * @package     PescWebForm
 * @copyright   (C) 2026 PescWeb - https://pescweb.com
 * @license     GNU General Public License version 2 or later
 */

namespace PescWeb\Component\PescWebForm\Administrator\Helper;

\defined('_JEXEC') or die;

use Joomla\CMS\Language\Text;

/**
 * Crédito exibido no painel do administrador. Regra do JED: links na área administrativa são livres;
 * no site público só é permitido um link, para o site do desenvolvedor, e o usuário pode desligá-lo.
 */
final class CreditHelper
{
    public const SITE_URL   = 'https://pescweb.com';
    public const CLAUDE_URL = 'https://claude.ai';

    public static function render(): string
    {
        $pesc   = '<a href="' . self::SITE_URL . '" target="_blank" rel="noopener">PescWeb</a>';
        $claude = '<a href="' . self::CLAUDE_URL . '" target="_blank" rel="noopener">Claude IA</a>';

        return '<div class="text-center small text-muted my-4">' . sprintf(Text::_('COM_PESCWEBFORM_CREDIT'), $pesc, $claude) . '</div>';
    }
}
