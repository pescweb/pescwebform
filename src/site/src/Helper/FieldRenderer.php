<?php

/**
 * @package     PescWebForm
 * @copyright   (C) 2026 PescWeb - https://pescweb.com
 * @license     GNU General Public License version 2 or later
 */

namespace PescWeb\Component\PescWebForm\Site\Helper;

\defined('_JEXEC') or die;

use Joomla\CMS\Language\Text;

/** Desenha cada campo do formulário em HTML (classes do Bootstrap 5 usado pelos templates do Joomla). */
final class FieldRenderer
{
    private static function e($v): string
    {
        return htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');
    }

    /** @param mixed $value valor anterior (string ou array para caixas de seleção) */
    public static function render(array $f, $value = null): string
    {
        $type = $f['type'];

        if ($type === 'content') {
            return '<div class="pwf-field pwf-type-content mb-3">' . $f['text'] . '</div>';
        }

        $id    = 'pwf-' . self::e($f['name']);
        $name  = 'pwf[' . self::e($f['name']) . ']';
        $req   = !empty($f['required']);
        $reqAt = $req ? ' required' : '';
        $ph    = $f['placeholder'] !== '' ? ' placeholder="' . self::e($f['placeholder']) . '"' : '';
        $val   = \is_array($value) ? '' : (string) $value;
        $help  = $f['help'] !== '' ? '<div class="form-text" id="' . $id . '-help">' . self::e($f['help']) . '</div>' : '';
        $desc  = $f['help'] !== '' ? ' aria-describedby="' . $id . '-help"' : '';
        $star  = $req ? ' <span class="text-danger" aria-hidden="true">*</span><span class="visually-hidden">' . self::e(Text::_('COM_PESCWEBFORM_REQUIRED')) . '</span>' : '';

        $html = '<div class="pwf-field pwf-type-' . self::e($type) . ' mb-3">';

        $inputTypes = ['text' => 'text', 'email' => 'email', 'tel' => 'tel', 'number' => 'number', 'date' => 'date', 'cpf' => 'text', 'cnpj' => 'text', 'cep' => 'text'];

        if (isset($inputTypes[$type])) {
            $extra = match ($type) {
                'tel'  => ' inputmode="tel" autocomplete="tel"',
                'cpf'  => ' inputmode="numeric" maxlength="14"',
                'cnpj' => ' inputmode="numeric" maxlength="18"',
                'cep'  => ' inputmode="numeric" maxlength="9" autocomplete="postal-code"',
                'email' => ' autocomplete="email"',
                'number' => ' step="any"',
                default => ' maxlength="500"',
            };

            $html .= '<label class="form-label" for="' . $id . '">' . self::e($f['label']) . $star . '</label>'
                . '<input class="form-control" type="' . $inputTypes[$type] . '" id="' . $id . '" name="' . $name . '" value="' . self::e($val) . '"' . $ph . $reqAt . $desc . $extra . '>';
        } elseif ($type === 'textarea') {
            $html .= '<label class="form-label" for="' . $id . '">' . self::e($f['label']) . $star . '</label>'
                . '<textarea class="form-control" rows="4" maxlength="10000" id="' . $id . '" name="' . $name . '"' . $ph . $reqAt . $desc . '>' . self::e($val) . '</textarea>';
        } elseif ($type === 'select') {
            $html .= '<label class="form-label" for="' . $id . '">' . self::e($f['label']) . $star . '</label>'
                . '<select class="form-select" id="' . $id . '" name="' . $name . '"' . $reqAt . $desc . '><option value="">' . self::e($f['placeholder'] !== '' ? $f['placeholder'] : Text::_('COM_PESCWEBFORM_SELECT_OPTION')) . '</option>';

            foreach ($f['options'] as $opt) {
                $html .= '<option value="' . self::e($opt) . '"' . ($val === $opt ? ' selected' : '') . '>' . self::e($opt) . '</option>';
            }

            $html .= '</select>';
        } elseif ($type === 'radio' || $type === 'checkboxes') {
            $isRadio = $type === 'radio';
            $checked = $isRadio ? [$val] : array_map('strval', (array) $value);
            $html   .= '<fieldset' . $desc . '><legend class="form-label fs-6">' . self::e($f['label']) . $star . '</legend><div class="pwf-options">';

            foreach ($f['options'] as $i => $opt) {
                $oid   = $id . '-' . $i;
                $html .= '<div class="form-check form-check-inline"><input class="form-check-input" type="' . ($isRadio ? 'radio' : 'checkbox') . '" id="' . $oid . '" name="' . $name . ($isRadio ? '' : '[]') . '" value="' . self::e($opt) . '"'
                    . (\in_array($opt, $checked, true) ? ' checked' : '') . ($isRadio && $req ? ' required' : '') . '>'
                    . '<label class="form-check-label" for="' . $oid . '">' . self::e($opt) . '</label></div>';
            }

            $html .= '</div></fieldset>';
        } elseif ($type === 'file') {
            $html .= '<label class="form-label" for="' . $id . '">' . self::e($f['label']) . $star . '</label>'
                . '<input class="form-control" type="file" id="' . $id . '" name="' . $name . '"' . $reqAt . $desc . '>';
        }

        return $html . $help . '</div>';
    }
}
