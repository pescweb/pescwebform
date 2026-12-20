<?php

/**
 * @package     PescWebForm
 * @copyright   (C) 2026 PescWeb - https://pescweb.com
 * @license     GNU General Public License version 2 or later
 */

namespace PescWeb\Component\PescWebForm\Administrator\View\Preview;

\defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\Language\Text;
use Joomla\CMS\MVC\View\HtmlView as BaseHtmlView;
use Joomla\CMS\Router\Route;
use Joomla\CMS\Toolbar\ToolbarHelper;
use Joomla\Registry\Registry;
use PescWeb\Component\PescWebForm\Administrator\Helper\FormHelper;

class HtmlView extends BaseHtmlView
{
    protected $item;
    protected $fields = [];
    protected $params;

    public function display($tpl = null)
    {
        $app   = Factory::getApplication();
        $id    = $app->getInput()->getInt('id');
        $model = $app->bootComponent('com_pescwebform')->getMVCFactory()->createModel('Form', 'Administrator', ['ignore_request' => true]);

        $this->item = $model->getItem($id);

        if (empty($this->item->id)) {
            throw new \RuntimeException(Text::_('COM_PESCWEBFORM_ERROR_NOT_FOUND'), 404);
        }

        $this->fields = FormHelper::decodeFields((string) $this->item->fields);
        $this->params = new Registry(FormHelper::sanitizeParams((array) $this->item->params));

        ToolbarHelper::title(Text::sprintf('COM_PESCWEBFORM_PREVIEW_TITLE', $this->item->title), 'eye');
        ToolbarHelper::back('COM_PESCWEBFORM_FORM_EDIT', Route::_('index.php?option=com_pescwebform&task=form.edit&id=' . (int) $this->item->id, false));

        parent::display($tpl);
    }
}
