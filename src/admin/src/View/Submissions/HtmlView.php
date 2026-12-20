<?php

/**
 * @package     PescWebForm
 * @copyright   (C) 2026 PescWeb - https://pescweb.com
 * @license     GNU General Public License version 2 or later
 */

namespace PescWeb\Component\PescWebForm\Administrator\View\Submissions;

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

        ToolbarHelper::title(Text::_('COM_PESCWEBFORM_SUBMISSIONS'), 'envelope');

        if ($user->authorise('core.delete', 'com_pescwebform')) {
            ToolbarHelper::deleteList('COM_PESCWEBFORM_CONFIRM_DELETE', 'submissions.delete');
        }

        ToolbarHelper::custom('submissions.export', 'download', '', 'COM_PESCWEBFORM_EXPORT_CSV', false);

        if ($user->authorise('core.admin', 'com_pescwebform') || $user->authorise('core.options', 'com_pescwebform')) {
            ToolbarHelper::preferences('com_pescwebform');
        }

        parent::display($tpl);
    }
}
