<?php

/**
 * @package     PescWebForm
 * @copyright   (C) 2026 PescWeb - https://pescweb.com
 * @license     GNU General Public License version 2 or later
 */

namespace PescWeb\Component\PescWebForm\Administrator\Model;

\defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\Language\Text;
use Joomla\CMS\MVC\Model\AdminModel;
use Joomla\Database\ParameterType;
use PescWeb\Component\PescWebForm\Administrator\Helper\FormHelper;
use PescWeb\Component\PescWebForm\Administrator\Helper\UploadHelper;

class FormModel extends AdminModel
{
    public function getTable($name = 'Form', $prefix = 'Administrator', $options = [])
    {
        return parent::getTable($name, $prefix, $options);
    }

    public function getForm($data = [], $loadData = true)
    {
        $form = $this->loadForm('com_pescwebform.form', 'form', ['control' => 'jform', 'load_data' => $loadData]);

        return $form ?: false;
    }

    protected function loadFormData()
    {
        $data = Factory::getApplication()->getUserState('com_pescwebform.edit.form.data', []);

        return empty($data) ? $this->getItem() : $data;
    }

    public function getItem($pk = null)
    {
        $item = parent::getItem($pk);

        if ($item && empty($item->fields)) {
            $item->fields = '[]';
        }

        return $item;
    }

    protected function canDelete($record)
    {
        return !empty($record->id) && $this->getCurrentUser()->authorise('core.delete', 'com_pescwebform');
    }

    public function save($data)
    {
        // Tudo que vem do construtor é refeito e limpo aqui, no servidor.
        $data['fields'] = json_encode(FormHelper::sanitizeFields($data['fields'] ?? '[]'), JSON_UNESCAPED_UNICODE) ?: '[]';
        $data['params'] = FormHelper::sanitizeParams((array) ($data['params'] ?? []));

        return parent::save($data);
    }

    /** Remove também os envios e anexos dos formulários apagados. */
    public function delete(&$pks)
    {
        $ids    = array_map('intval', (array) $pks);
        $result = parent::delete($pks);

        if (!$result) {
            return $result;
        }

        $db = $this->getDatabase();

        foreach ($ids as $id) {
            if ($this->getTable()->load($id)) {
                continue; // não foi apagado (sem permissão)
            }

            $query = $db->getQuery(true)->select($db->quoteName('data'))->from($db->quoteName('#__pescwebform_submissions'))
                ->where($db->quoteName('form_id') . ' = :id')->bind(':id', $id, ParameterType::INTEGER);

            foreach ($db->setQuery($query)->loadColumn() as $json) {
                UploadHelper::deleteFromData((array) json_decode((string) $json, true));
            }

            $query = $db->getQuery(true)->delete($db->quoteName('#__pescwebform_submissions'))
                ->where($db->quoteName('form_id') . ' = :id')->bind(':id', $id, ParameterType::INTEGER);
            $db->setQuery($query)->execute();
        }

        return $result;
    }

    public function duplicate(array $pks): int
    {
        if (!$this->getCurrentUser()->authorise('core.create', 'com_pescwebform')) {
            return 0;
        }

        $count = 0;

        foreach ($pks as $pk) {
            $table = $this->getTable();

            if (!$table->load((int) $pk)) {
                continue;
            }

            $table->id      = null;
            $table->title   = Text::sprintf('COM_PESCWEBFORM_COPY_OF', $table->title);
            $table->state   = 0;
            $table->created = null;

            if ($table->check() && $table->store()) {
                $count++;
            }
        }

        return $count;
    }

    /** @param mixed $data conteúdo já decodificado de um arquivo exportado */
    public function importData($data): int
    {
        if (!\is_array($data) || ($data['generator'] ?? '') !== 'pescwebform' || !isset($data['forms']) || !\is_array($data['forms'])) {
            throw new \RuntimeException(Text::_('COM_PESCWEBFORM_ERROR_IMPORT_INVALID'));
        }

        if (!$this->getCurrentUser()->authorise('core.create', 'com_pescwebform')) {
            throw new \RuntimeException(Text::_('JERROR_CORE_CREATE_NOT_PERMITTED'));
        }

        $count = 0;

        foreach (\array_slice($data['forms'], 0, 50) as $f) {
            if (!\is_array($f)) {
                continue;
            }

            $title = mb_substr(trim(strip_tags((string) ($f['title'] ?? ''))), 0, 255);
            $table = $this->getTable();
            $bound = $table->bind([
                'title'  => $title !== '' ? $title : Text::_('COM_PESCWEBFORM_IMPORTED_FORM'),
                'state'  => 0,
                'fields' => json_encode(FormHelper::sanitizeFields($f['fields'] ?? []), JSON_UNESCAPED_UNICODE) ?: '[]',
                'params' => FormHelper::sanitizeParams((array) ($f['params'] ?? [])),
            ]);

            if ($bound && $table->check() && $table->store()) {
                $count++;
            }
        }

        if ($count === 0) {
            throw new \RuntimeException(Text::_('COM_PESCWEBFORM_ERROR_IMPORT_INVALID'));
        }

        return $count;
    }
}
