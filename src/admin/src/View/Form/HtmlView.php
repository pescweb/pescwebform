<?php

/**
 * @package     PescWebForm
 * @copyright   (C) 2026 PescWeb - https://pescweb.com
 * @license     GNU General Public License version 2 or later
 */

namespace PescWeb\Component\PescWebForm\Administrator\View\Form;

\defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\Language\Text;
use Joomla\CMS\MVC\View\GenericDataException;
use Joomla\CMS\MVC\View\HtmlView as BaseHtmlView;
use Joomla\CMS\Toolbar\ToolbarHelper;
use PescWeb\Component\PescWebForm\Administrator\Helper\FormHelper;

class HtmlView extends BaseHtmlView
{
    protected $form;
    protected $item;

    public function display($tpl = null)
    {
        $model      = $this->getModel();
        $this->form = $model->getForm();
        $this->item = $model->getItem();

        if (\count($errors = $model->getErrors())) {
            throw new GenericDataException(implode("\n", $errors), 500);
        }

        Factory::getApplication()->getInput()->set('hidemainmenu', true);

        $isNew = empty($this->item->id);
        ToolbarHelper::title(Text::_($isNew ? 'COM_PESCWEBFORM_FORM_NEW' : 'COM_PESCWEBFORM_FORM_EDIT'), 'file-alt');
        ToolbarHelper::apply('form.apply');
        ToolbarHelper::save('form.save');
        ToolbarHelper::cancel('form.cancel', $isNew ? 'JTOOLBAR_CANCEL' : 'JTOOLBAR_CLOSE');

        // Dados e textos para o construtor (JavaScript).
        $types = [];

        foreach (FormHelper::TYPES as $type) {
            $types[$type] = [
                'label'   => Text::_('COM_PESCWEBFORM_TYPE_' . strtoupper($type)),
                'options' => \in_array($type, FormHelper::OPTION_TYPES, true),
                'content' => $type === 'content',
            ];
        }

        $groups = [];

        foreach (['BASIC' => ['text', 'textarea', 'select', 'checkboxes', 'radio', 'date', 'number', 'file', 'content'], 'CONTACT' => ['email', 'tel'], 'BRAZIL' => ['cpf', 'cnpj', 'cep']] as $key => $list) {
            $groups[] = ['label' => Text::_('COM_PESCWEBFORM_BUILDER_GROUP_' . $key), 'types' => $list];
        }

        $keys = ['PALETTE', 'CLICK_TO_ADD', 'ADD', 'ADD_TYPE', 'LABEL', 'NAME', 'NAME_DESC', 'REQUIRED', 'PLACEHOLDER', 'HELP', 'OPTIONS', 'OPTIONS_DESC', 'CONTENT', 'UP', 'DOWN', 'REMOVE', 'EDIT', 'CLOSE', 'EMPTY', 'CONFIRM_REMOVE', 'NEW_LABEL', 'OPTION_1', 'OPTION_2'];
        $i18n = [];

        foreach ($keys as $key) {
            $i18n[$key] = Text::_('COM_PESCWEBFORM_BUILDER_' . $key);
        }

        $this->getDocument()->addScriptOptions('com_pescwebform.builder', ['types' => $types, 'groups' => $groups, 'i18n' => $i18n]);

        parent::display($tpl);
    }
}
