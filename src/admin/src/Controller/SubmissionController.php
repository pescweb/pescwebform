<?php

/**
 * @package     PescWebForm
 * @copyright   (C) 2026 PescWeb - https://pescweb.com
 * @license     GNU General Public License version 2 or later
 */

namespace PescWeb\Component\PescWebForm\Administrator\Controller;

\defined('_JEXEC') or die;

use Joomla\CMS\Language\Text;
use Joomla\CMS\MVC\Controller\BaseController;
use PescWeb\Component\PescWebForm\Administrator\Helper\UploadHelper;

class SubmissionController extends BaseController
{
    /** Entrega o anexo sempre como download, só para quem tem acesso ao componente. */
    public function download(): void
    {
        $this->checkToken('get');

        if (!$this->app->getIdentity()->authorise('core.manage', 'com_pescwebform')) {
            throw new \RuntimeException(Text::_('JERROR_ALERTNOAUTHOR'), 403);
        }

        $item  = $this->getModel('Submission')->getItem($this->input->getInt('id'));
        $index = $this->input->getInt('i');
        $data  = $item && !empty($item->id) ? (array) json_decode((string) $item->data, true) : [];
        $entry = $data[$index] ?? null;
        $path  = $entry && !empty($entry['file']) ? UploadHelper::getPath((string) $entry['file']) : '';

        if ($path === '' || !is_file($path)) {
            throw new \RuntimeException(Text::_('COM_PESCWEBFORM_ERROR_FILE_NOT_FOUND'), 404);
        }

        $filename = preg_replace('/[^\w.\- ]+/u', '_', (string) ($entry['value'] ?? '')) ?: 'anexo';

        $this->app->setHeader('Content-Type', 'application/octet-stream', true);
        $this->app->setHeader('X-Content-Type-Options', 'nosniff', true);
        $this->app->setHeader('Content-Length', (string) filesize($path), true);
        $this->app->setHeader('Content-Disposition', 'attachment; filename="' . $filename . '"; filename*=UTF-8\'\'' . rawurlencode($filename), true);
        $this->app->sendHeaders();

        readfile($path);
        $this->app->close();
    }
}
