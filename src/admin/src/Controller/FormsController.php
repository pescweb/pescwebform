<?php

/**
 * @package     PescWebForm
 * @copyright   (C) 2026 PescWeb - https://pescweb.com
 * @license     GNU General Public License version 2 or later
 */

namespace PescWeb\Component\PescWebForm\Administrator\Controller;

\defined('_JEXEC') or die;

use Joomla\CMS\Language\Text;
use Joomla\CMS\MVC\Controller\AdminController;
use Joomla\CMS\Router\Route;
use Joomla\Utilities\ArrayHelper;
use PescWeb\Component\PescWebForm\Administrator\Helper\FormHelper;

class FormsController extends AdminController
{
    protected $text_prefix = 'COM_PESCWEBFORM_FORMS';
    protected $view_list   = 'forms';

    private const IMPORT_MAX_BYTES = 2097152;

    public function getModel($name = 'Form', $prefix = 'Administrator', $config = ['ignore_request' => true])
    {
        return parent::getModel($name, $prefix, $config);
    }

    private function listUrl(string $extra = ''): string
    {
        return Route::_('index.php?option=com_pescwebform&view=forms' . $extra, false);
    }

    public function duplicate(): void
    {
        $this->checkToken();

        $cid = ArrayHelper::toInteger((array) $this->input->get('cid', [], 'array'));

        if (!$cid) {
            $this->setRedirect($this->listUrl(), Text::_('JLIB_HTML_PLEASE_MAKE_A_SELECTION_FROM_THE_LIST'), 'warning');

            return;
        }

        $n = $this->getModel()->duplicate($cid);
        $this->setRedirect($this->listUrl(), Text::sprintf('COM_PESCWEBFORM_N_FORMS_DUPLICATED', $n));
    }

    /** Exporta os formulários escolhidos em um arquivo JSON (sem os e-mails de destino). */
    public function export(): void
    {
        $this->checkToken();

        $cid = ArrayHelper::toInteger((array) $this->input->get('cid', [], 'array'));

        if (!$cid) {
            $this->setRedirect($this->listUrl(), Text::_('JLIB_HTML_PLEASE_MAKE_A_SELECTION_FROM_THE_LIST'), 'warning');

            return;
        }

        $model = $this->getModel();
        $forms = [];

        foreach ($cid as $id) {
            $item = $model->getItem($id);

            if (!$item || empty($item->id)) {
                continue;
            }

            $params = FormHelper::sanitizeParams((array) $item->params);

            // Privacidade: destinatários não vão no arquivo.
            unset($params['email_to'], $params['email_cc'], $params['email_bcc']);

            $forms[] = ['title' => $item->title, 'fields' => FormHelper::decodeFields($item->fields), 'params' => $params];
        }

        $payload = [
            'generator' => 'pescwebform',
            'version'   => 1,
            'exported'  => gmdate('c'),
            'forms'     => $forms,
        ];

        $this->app->setHeader('Content-Type', 'application/json; charset=utf-8', true);
        $this->app->setHeader('Content-Disposition', 'attachment; filename="pescwebform-' . gmdate('Ymd-His') . '.json"', true);
        $this->app->setHeader('Cache-Control', 'no-store', true);
        $this->app->sendHeaders();

        echo json_encode($payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        $this->app->close();
    }

    public function importform(): void
    {
        $this->setRedirect(Route::_('index.php?option=com_pescwebform&view=import', false));
    }

    public function import(): void
    {
        $this->checkToken();

        $back = Route::_('index.php?option=com_pescwebform&view=import', false);
        $file = $this->input->files->get('import_file', [], 'array');

        if (empty($file['tmp_name']) || (int) ($file['error'] ?? 1) !== UPLOAD_ERR_OK || !is_uploaded_file($file['tmp_name'])) {
            $this->setRedirect($back, Text::_('COM_PESCWEBFORM_ERROR_IMPORT_FILE'), 'error');

            return;
        }

        if ((int) $file['size'] > self::IMPORT_MAX_BYTES || strtolower(pathinfo((string) $file['name'], PATHINFO_EXTENSION)) !== 'json') {
            $this->setRedirect($back, Text::_('COM_PESCWEBFORM_ERROR_IMPORT_FILE'), 'error');

            return;
        }

        $data = json_decode((string) file_get_contents($file['tmp_name']), true);

        try {
            $n = $this->getModel()->importData($data);
        } catch (\RuntimeException $e) {
            $this->setRedirect($back, $e->getMessage(), 'error');

            return;
        }

        $this->setRedirect($this->listUrl(), Text::sprintf('COM_PESCWEBFORM_N_FORMS_IMPORTED', $n));
    }
}
