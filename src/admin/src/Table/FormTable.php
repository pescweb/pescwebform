<?php

/**
 * @package     PescWebForm
 * @copyright   (C) 2026 PescWeb - https://pescweb.com
 * @license     GNU General Public License version 2 or later
 */

namespace PescWeb\Component\PescWebForm\Administrator\Table;

\defined('_JEXEC') or die;

use Joomla\CMS\Date\Date;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Table\Table;
use Joomla\Database\DatabaseInterface;
use Joomla\Event\DispatcherInterface;

class FormTable extends Table
{
    protected $_jsonEncode = ['params'];

    public function __construct(DatabaseInterface $db, ?DispatcherInterface $dispatcher = null)
    {
        parent::__construct('#__pescwebform_forms', 'id', $db, $dispatcher);
        $this->setColumnAlias('published', 'state');
    }

    public function check()
    {
        if (trim((string) $this->title) === '') {
            $this->setError(Text::_('COM_PESCWEBFORM_ERROR_TITLE_REQUIRED'));

            return false;
        }

        $now = (new Date())->toSql();

        if (!$this->id || empty($this->created)) {
            $this->created = $now;
        }

        $this->modified = $now;

        return true;
    }
}
