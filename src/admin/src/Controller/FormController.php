<?php

/**
 * @package     PescWebForm
 * @copyright   (C) 2026 PescWeb - https://pescweb.com
 * @license     GNU General Public License version 2 or later
 */

namespace PescWeb\Component\PescWebForm\Administrator\Controller;

\defined('_JEXEC') or die;

use Joomla\CMS\Language\Text;
use Joomla\CMS\MVC\Controller\FormController as BaseFormController;
use Joomla\CMS\Router\Route;
use PescWeb\Component\PescWebForm\Administrator\Helper\MenuHelper;

class FormController extends BaseFormController
{
    protected $text_prefix = 'COM_PESCWEBFORM_FORM';
    protected $view_list   = 'forms';
    protected $view_item   = 'form';

    /** Cria um item de menu (tipo Formulário PescWebForm) apontando para este formulário. */
    public function createmenu(): bool
    {
        $this->checkToken();

        $id       = $this->input->post->getInt('id');
        $title    = $this->input->post->getString('title', '');
        $menutype = $this->input->post->getCmd('menutype', '');
        $back     = Route::_('index.php?option=com_pescwebform&view=addmenu&id=' . $id, false);

        if (!$this->app->getIdentity()->authorise('core.create', 'com_menus')) {
            $this->setRedirect($back, Text::_('COM_PESCWEBFORM_ERROR_ADDMENU_PERMISSION'), 'error');

            return false;
        }

        $item = $this->getModel('Form')->getItem($id);

        if (empty($item->id) || trim($title) === '') {
            $this->setRedirect($back, Text::_('COM_PESCWEBFORM_ERROR_ADDMENU'), 'error');

            return false;
        }

        if (!MenuHelper::createItem((int) $item->id, $title, $menutype)) {
            $this->setRedirect($back, Text::_('COM_PESCWEBFORM_ERROR_ADDMENU'), 'error');

            return false;
        }

        $this->setRedirect(
            Route::_('index.php?option=com_menus&view=items&menutype=' . $menutype, false),
            Text::sprintf('COM_PESCWEBFORM_ADDMENU_DONE', $title)
        );

        return true;
    }
}
