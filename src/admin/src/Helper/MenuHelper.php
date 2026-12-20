<?php

/**
 * @package     PescWebForm
 * @copyright   (C) 2026 PescWeb - https://pescweb.com
 * @license     GNU General Public License version 2 or later
 */

namespace PescWeb\Component\PescWebForm\Administrator\Helper;

\defined('_JEXEC') or die;

use Joomla\CMS\Application\ApplicationHelper;
use Joomla\CMS\Component\ComponentHelper;
use Joomla\CMS\Factory;
use Joomla\CMS\Table\Menu as MenuTable;
use Joomla\Database\DatabaseInterface;
use Joomla\Database\ParameterType;

final class MenuHelper
{
    /** @return array<string,string> menutype => título (menus do site) */
    public static function getMenuTypes(): array
    {
        $db   = Factory::getContainer()->get(DatabaseInterface::class);
        $rows = $db->setQuery(
            $db->getQuery(true)->select([$db->quoteName('menutype'), $db->quoteName('title')])
                ->from($db->quoteName('#__menu_types'))->where($db->quoteName('client_id') . ' = 0')->order($db->quoteName('title'))
        )->loadObjectList();

        $out = [];

        foreach ($rows as $r) {
            $out[$r->menutype] = $r->title;
        }

        return $out;
    }

    /** Cria um item de menu (publicado, acesso Público, todos os idiomas) para o formulário. @return int|false */
    public static function createItem(int $formId, string $title, string $menutype)
    {
        if (!isset(self::getMenuTypes()[$menutype])) {
            return false;
        }

        $db    = Factory::getContainer()->get(DatabaseInterface::class);
        $title = mb_substr(trim(strip_tags($title)), 0, 255);
        $base  = ApplicationHelper::stringURLSafe($title) ?: 'formulario';
        $alias = $base;

        // Alias único entre os itens da raiz do site.
        for ($n = 2; ; $n++) {
            $query = $db->getQuery(true)->select('COUNT(*)')->from($db->quoteName('#__menu'))
                ->where($db->quoteName('alias') . ' = :alias')->where($db->quoteName('parent_id') . ' = 1')
                ->where($db->quoteName('client_id') . ' = 0')->where($db->quoteName('language') . " = '*'")
                ->bind(':alias', $alias);

            if (!(int) $db->setQuery($query)->loadResult()) {
                break;
            }

            $alias = $base . '-' . $n;
        }

        $table = new MenuTable($db);
        $table->setLocation(1, 'last-child');

        $bound = $table->bind([
            'menutype'          => $menutype,
            'title'             => $title !== '' ? $title : 'Formulário',
            'alias'             => $alias,
            'note'              => '',
            'link'              => 'index.php?option=com_pescwebform&view=form&id=' . $formId,
            'type'              => 'component',
            'published'         => 1,
            'parent_id'         => 1,
            'level'             => 1,
            'component_id'      => (int) ComponentHelper::getComponent('com_pescwebform')->id,
            'access'            => 1,
            'template_style_id' => 0,
            'params'            => '{"menu_show":1}',
            'language'          => '*',
            'client_id'         => 0,
            'home'              => 0,
            'browserNav'        => 0,
        ]);

        if (!$bound || !$table->check() || !$table->store()) {
            return false;
        }

        $table->rebuildPath($table->id);

        return (int) $table->id;
    }
}
