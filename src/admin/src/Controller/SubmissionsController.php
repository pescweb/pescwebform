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
use PescWeb\Component\PescWebForm\Administrator\Helper\FormHelper;

class SubmissionsController extends AdminController
{
    protected $text_prefix = 'COM_PESCWEBFORM_SUBMISSIONS';
    protected $view_list   = 'submissions';

    public function getModel($name = 'Submission', $prefix = 'Administrator', $config = ['ignore_request' => true])
    {
        return parent::getModel($name, $prefix, $config);
    }

    /** Exporta em CSV os envios do formulário escolhido no filtro (separador ";" e BOM, para o Excel). */
    public function export(): void
    {
        $this->checkToken();

        $filter = (array) $this->input->get('filter', [], 'array');
        $formId = (int) ($filter['form_id'] ?? 0);

        if ($formId <= 0) {
            $this->setRedirect(Route::_('index.php?option=com_pescwebform&view=submissions', false), Text::_('COM_PESCWEBFORM_EXPORT_SELECT_FORM'), 'warning');

            return;
        }

        $db   = \Joomla\CMS\Factory::getContainer()->get(\Joomla\Database\DatabaseInterface::class);
        $form = $db->setQuery($db->getQuery(true)->select('fields')->from($db->quoteName('#__pescwebform_forms'))->where($db->quoteName('id') . ' = :id')->bind(':id', $formId, \Joomla\Database\ParameterType::INTEGER))->loadResult();

        // Colunas: os campos do formulário (na ordem) e, depois, qualquer campo antigo que ainda exista nos envios.
        $columns = [];

        foreach (FormHelper::decodeFields((string) $form) as $f) {
            if ($f['type'] !== 'content') {
                $columns[$f['name']] = $f['label'];
            }
        }

        $rows = $db->setQuery(
            $db->getQuery(true)->select('*')->from($db->quoteName('#__pescwebform_submissions'))
                ->where($db->quoteName('form_id') . ' = :id')->order($db->quoteName('created') . ' ASC')
                ->bind(':id', $formId, \Joomla\Database\ParameterType::INTEGER)
        )->loadObjectList();

        $parsed = [];

        foreach ($rows as $r) {
            $values = [];

            foreach ((array) json_decode((string) $r->data, true) as $item) {
                $values[$item['name']] = (string) ($item['value'] ?? '');
                $columns[$item['name']] = $columns[$item['name']] ?? ($item['label'] ?? $item['name']);
            }

            $parsed[$r->id] = $values;
        }

        $this->app->setHeader('Content-Type', 'text/csv; charset=utf-8', true);
        $this->app->setHeader('Content-Disposition', 'attachment; filename="envios-' . $formId . '-' . date('Ymd-His') . '.csv"', true);
        $this->app->setHeader('Cache-Control', 'no-store', true);
        $this->app->sendHeaders();

        $safe = static function ($value): string {
            $value = (string) $value;

            // Evita injeção de fórmulas ao abrir no Excel/Calc.
            return ($value !== '' && strpbrk($value[0], "=+-@\t\r") !== false) ? "'" . $value : $value;
        };

        echo "\xEF\xBB\xBF";
        $out = fopen('php://output', 'w');

        fputcsv($out, array_merge([Text::_('COM_PESCWEBFORM_COL_REFERENCE'), Text::_('COM_PESCWEBFORM_COL_DATE')], array_values($columns), [Text::_('COM_PESCWEBFORM_COL_IP')]), ';', '"', '\\');

        foreach ($rows as $r) {
            $line = [$r->reference, $r->created];

            foreach (array_keys($columns) as $name) {
                $line[] = $parsed[$r->id][$name] ?? '';
            }

            $line[] = $r->ip;
            fputcsv($out, array_map($safe, $line), ';', '"', '\\');
        }

        fclose($out);
        $this->app->close();
    }
}
