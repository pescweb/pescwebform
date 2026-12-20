<?php

/**
 * @package     PescWebForm
 * @copyright   (C) 2026 PescWeb - https://pescweb.com
 * @license     GNU General Public License version 2 or later
 */

namespace PescWeb\Component\PescWebForm\Site\Controller;

\defined('_JEXEC') or die;

use Joomla\CMS\MVC\Controller\BaseController;

class DisplayController extends BaseController
{
    protected $default_view = 'form';

    /** Formulário com token/captcha nunca deve ir para o cache. */
    public function display($cachable = false, $urlparams = [])
    {
        return parent::display(false, $urlparams);
    }
}
