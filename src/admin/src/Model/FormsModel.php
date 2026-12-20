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

class FormsModel extends ListModel
{
    public function __construct($config = [], $factory = null)
    {
        if (empty($config['filter_fields'])) {
            $config['filter_fields'] = ['id', 'a.id', 'title', 'a.title', 'state', 'a.state', 'created', 'a.created'];
        }

        parent::__construct($config, $factory);
    }

    protected function populateState($ordering = 'a.title', $direction = 'ASC')
    {
        parent::populateState($ordering, $direction);
    }

    protected function getStoreId($id = '')
    {
        $id .= ':' . $this->getState('filter.search') . ':' . $this->getState('filter.state');

        return parent::getStoreId($id);
    }

    protected function getListQuery(): QueryInterface
    {
        $db  = $this->getDatabase();
        $sub = $db->getQuery(true)
            ->select('COUNT(*)')
            ->from($db->quoteName('#__pescwebform_submissions', 's'))
            ->where($db->quoteName('s.form_id') . ' = ' . $db->quoteName('a.id'));

        $query = $db->getQuery(true)
            ->select('a.*')
            ->select('(' . $sub . ') AS ' . $db->quoteName('submission_count'))
            ->from($db->quoteName('#__pescwebform_forms', 'a'));

        if ($search = trim((string) $this->getState('filter.search'))) {
            $search = '%' . str_replace(' ', '%', $search) . '%';
            $query->where($db->quoteName('a.title') . ' LIKE :search')->bind(':search', $search);
        }

        $state = $this->getState('filter.state');

        if ($state !== '' && $state !== null) {
            $state = (int) $state;
            $query->where($db->quoteName('a.state') . ' = :state')->bind(':state', $state, ParameterType::INTEGER);
        }

        $col = $db->escape($this->getState('list.ordering', 'a.title'));
        $dir = strtoupper((string) $this->getState('list.direction', 'ASC')) === 'DESC' ? 'DESC' : 'ASC';
        $query->order($col . ' ' . $dir);

        return $query;
    }
}
