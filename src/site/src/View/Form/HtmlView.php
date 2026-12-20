<?php

/**
 * @package     PescWebForm
 * @copyright   (C) 2026 PescWeb - https://pescweb.com
 * @license     GNU General Public License version 2 or later
 */

namespace PescWeb\Component\PescWebForm\Site\View\Form;

\defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\Language\Text;
use Joomla\CMS\MVC\View\HtmlView as BaseHtmlView;

class HtmlView extends BaseHtmlView
{
    protected $form;
    protected $menuParams;
    protected $values = [];
    protected $reference = '';

    public function display($tpl = null)
    {
        $app = Factory::getApplication();
        $id  = $app->getInput()->getInt('id');

        $this->menuParams = $app->getParams();
        $this->form       = $this->getModel()->getForm($id);

        if (!$this->form) {
            throw new \RuntimeException(Text::_('COM_PESCWEBFORM_ERROR_FORM_NOT_FOUND'), 404);
        }

        if ($this->getLayout() === 'thankyou') {
            $this->reference = (string) $app->getUserState('com_pescwebform.reference', '');
        } else {
            $this->values = (array) $app->getUserState('com_pescwebform.form.' . $id . '.data', []);
        }

        $this->getDocument()->setTitle($this->menuParams->get('page_title') ?: $this->form->title);

        parent::display($tpl);
    }
}
