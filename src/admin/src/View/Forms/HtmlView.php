<?php

/**
 * @package     PescWebForm
 * @copyright   (C) 2026 PescWeb - https://pescweb.com
 * @license     GNU General Public License version 2 or later
 */

namespace PescWeb\Component\PescWebForm\Administrator\View\Forms;

\defined('_JEXEC') or die;

use Joomla\CMS\Language\Text;
use Joomla\CMS\MVC\View\GenericDataException;
use Joomla\CMS\MVC\View\HtmlView as BaseHtmlView;
use Joomla\CMS\Toolbar\ToolbarHelper;

class HtmlView extends BaseHtmlView
{
    protected $items;
    protected $pagination;
    protected $state;
    public $filterForm;
    public $activeFilters;

    public function display($tpl = null)
    {
        $model = $this->getModel();

        $this->items         = $model->getItems();
        $this->pagination    = $model->getPagination();
        $this->state         = $model->getState();
        $this->filterForm    = $model->getFilterForm();
        $this->activeFilters = $model->getActiveFilters();

        if (\count($errors = $model->getErrors())) {
            throw new GenericDataException(implode("\n", $errors), 500);
        }

        $user = $this->getCurrentUser();

        ToolbarHelper::title(Text::_('COM_PESCWEBFORM_FORMS'), 'file-alt');

        if ($user->authorise('core.create', 'com_pescwebform')) {
            ToolbarHelper::addNew('form.add');
            ToolbarHelper::custom('forms.duplicate', 'copy', '', 'COM_PESCWEBFORM_DUPLICATE', true);
            ToolbarHelper::custom('forms.importform', 'upload', '', 'COM_PESCWEBFORM_IMPORT', false);
        }

        ToolbarHelper::custom('forms.export', 'download', '', 'COM_PESCWEBFORM_EXPORT', true);

        if ($user->authorise('core.edit.state', 'com_pescwebform')) {
            ToolbarHelper::publish('forms.publish', 'JTOOLBAR_PUBLISH', true);
            ToolbarHelper::unpublish('forms.unpublish', 'JTOOLBAR_UNPUBLISH', true);
        }

        if ($user->authorise('core.delete', 'com_pescwebform')) {
            ToolbarHelper::deleteList('COM_PESCWEBFORM_CONFIRM_DELETE_FORMS', 'forms.delete');
        }

        if ($user->authorise('core.admin', 'com_pescwebform') || $user->authorise('core.options', 'com_pescwebform')) {
            ToolbarHelper::preferences('com_pescwebform');
        }

        parent::display($tpl);
    }
}
