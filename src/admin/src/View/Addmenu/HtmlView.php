<?php

/**
 * @package     PescWebForm
 * @copyright   (C) 2026 PescWeb - https://pescweb.com
 * @license     GNU General Public License version 2 or later
 */

namespace PescWeb\Component\PescWebForm\Administrator\View\Addmenu;

\defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\Language\Text;
use Joomla\CMS\MVC\View\HtmlView as BaseHtmlView;
use Joomla\CMS\Router\Route;
use Joomla\CMS\Toolbar\ToolbarHelper;
use PescWeb\Component\PescWebForm\Administrator\Helper\MenuHelper;

class HtmlView extends BaseHtmlView
{
    protected $item;
    protected $menus = [];

    public function display($tpl = null)
    {
        $app   = Factory::getApplication();
        $model = $app->bootComponent('com_pescwebform')->getMVCFactory()->createModel('Form', 'Administrator', ['ignore_request' => true]);

        $this->item = $model->getItem($app->getInput()->getInt('id'));

        if (empty($this->item->id)) {
            throw new \RuntimeException(Text::_('COM_PESCWEBFORM_ERROR_NOT_FOUND'), 404);
        }

        $this->menus = MenuHelper::getMenuTypes();

        ToolbarHelper::title(Text::sprintf('COM_PESCWEBFORM_ADDMENU_TITLE', $this->item->title), 'list');
        ToolbarHelper::back('JTOOLBAR_BACK', Route::_('index.php?option=com_pescwebform&view=forms', false));

        parent::display($tpl);
    }
}
