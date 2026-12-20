<?php

/**
 * @package     PescWebForm
 * @copyright   (C) 2026 PescWeb - https://pescweb.com
 * @license     GNU General Public License version 2 or later
 */

namespace PescWeb\Component\PescWebForm\Administrator\Model;

\defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\MVC\Model\AdminModel;
use Joomla\Database\ParameterType;
use PescWeb\Component\PescWebForm\Administrator\Helper\UploadHelper;

class SubmissionModel extends AdminModel
{
    public function getTable($name = 'Submission', $prefix = 'Administrator', $options = [])
    {
        return parent::getTable($name, $prefix, $options);
    }

    /** Envios são somente leitura no painel. */
    public function getForm($data = [], $loadData = true)
    {
        return false;
    }

    protected function populateState()
    {
        $this->setState($this->getName() . '.id', Factory::getApplication()->getInput()->getInt('id'));
    }

    protected function canDelete($record)
    {
        return !empty($record->id) && $this->getCurrentUser()->authorise('core.delete', 'com_pescwebform');
    }

    public function markRead(int $id): void
    {
        $db    = $this->getDatabase();
        $query = $db->getQuery(true)
            ->update($db->quoteName('#__pescwebform_submissions'))
            ->set($db->quoteName('is_read') . ' = 1')
            ->where($db->quoteName('id') . ' = :id')
            ->bind(':id', $id, ParameterType::INTEGER);

        $db->setQuery($query)->execute();
    }

    public function delete(&$pks)
    {
        $table = $this->getTable();

        foreach ((array) $pks as $pk) {
            if ($table->load($pk) && $this->canDelete($table)) {
                UploadHelper::deleteFromData((array) json_decode((string) $table->data, true));
            }
        }

        return parent::delete($pks);
    }
}
