<?php

/**
 * @package     PescWebForm
 * @copyright   (C) 2026 PescWeb - https://pescweb.com
 * @license     GNU General Public License version 2 or later
 */

namespace PescWeb\Component\PescWebForm\Administrator\Model;

\defined('_JEXEC') or die;

use Joomla\CMS\MVC\Model\ListModel;
use Joomla\Database\ParameterType;
use Joomla\Database\QueryInterface;

class SubmissionsModel extends ListModel
{
    public function __construct($config = [], $factory = null)
    {
        if (empty($config['filter_fields'])) {
            $config['filter_fields'] = ['id', 'a.id', 'created', 'a.created', 'form_id', 'a.form_id', 'is_read', 'a.is_read'];
        }

        parent::__construct($config, $factory);
    }

    protected function populateState($ordering = 'a.created', $direction = 'DESC')
    {
        parent::populateState($ordering, $direction);
    }

    protected function getStoreId($id = '')
    {
        foreach (['filter.search', 'filter.form_id', 'filter.is_read'] as $key) {
            $id .= ':' . $this->getState($key);
        }

        return parent::getStoreId($id);
    }

    protected function getListQuery(): QueryInterface
    {
        $db    = $this->getDatabase();
        $query = $db->getQuery(true)
            ->select('a.*')
            ->select($db->quoteName('f.title', 'form_title'))
            ->from($db->quoteName('#__pescwebform_submissions', 'a'))
            ->join('LEFT', $db->quoteName('#__pescwebform_forms', 'f') . ' ON ' . $db->quoteName('f.id') . ' = ' . $db->quoteName('a.form_id'));

        if ($search = trim((string) $this->getState('filter.search'))) {
            $search = '%' . str_replace(' ', '%', $search) . '%';
            $query->where('(' . $db->quoteName('a.reference') . ' LIKE :s1 OR ' . $db->quoteName('a.data') . ' LIKE :s2 OR ' . $db->quoteName('a.ip') . ' LIKE :s3)')
                ->bind([':s1', ':s2', ':s3'], $search);
        }

        if ($formId = (int) $this->getState('filter.form_id')) {
            $query->where($db->quoteName('a.form_id') . ' = :form')->bind(':form', $formId, ParameterType::INTEGER);
        }

        $read = $this->getState('filter.is_read');

        if ($read !== '' && $read !== null) {
            $read = (int) $read;
            $query->where($db->quoteName('a.is_read') . ' = :read')->bind(':read', $read, ParameterType::INTEGER);
        }

        $col = $db->escape($this->getState('list.ordering', 'a.created'));
        $dir = strtoupper((string) $this->getState('list.direction', 'DESC')) === 'ASC' ? 'ASC' : 'DESC';
        $query->order($col . ' ' . $dir);

        return $query;
    }
}
