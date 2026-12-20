<?php

/**
 * @package     PescWebForm
 * @copyright   (C) 2026 PescWeb - https://pescweb.com
 * @license     GNU General Public License version 2 or later
 */

namespace PescWeb\Component\PescWebForm\Administrator\View\Submission;

\defined('_JEXEC') or die;

use Joomla\CMS\Language\Text;
use Joomla\CMS\MVC\View\HtmlView as BaseHtmlView;
use Joomla\CMS\Router\Route;
use Joomla\CMS\Toolbar\ToolbarHelper;

class HtmlView extends BaseHtmlView
{
    protected $item;
    protected $data = [];

    public function display($tpl = null)
    {
        $model      = $this->getModel();
        $this->item = $model->getItem();

        if (empty($this->item->id)) {
            throw new \RuntimeException(Text::_('COM_PESCWEBFORM_ERROR_NOT_FOUND'), 404);
        }

        $this->data = (array) json_decode((string) $this->item->data, true);

        if (!$this->item->is_read) {
            $model->markRead((int) $this->item->id);
        }

        ToolbarHelper::title(Text::sprintf('COM_PESCWEBFORM_SUBMISSION_TITLE', $this->item->reference), 'envelope');
        ToolbarHelper::back('JTOOLBAR_BACK', Route::_('index.php?option=com_pescwebform&view=submissions', false));

        parent::display($tpl);
    }
}
