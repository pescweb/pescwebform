<?php

/**
 * @package     PescWebForm
 * @copyright   (C) 2026 PescWeb - https://pescweb.com
 * @license     GNU General Public License version 2 or later
 */

namespace PescWeb\Component\PescWebForm\Administrator\Helper;

\defined('_JEXEC') or die;

use Joomla\CMS\Component\ComponentHelper;

/** Definição dos campos/parâmetros de um formulário: limpeza (sempre no servidor) e leitura. */
final class FormHelper
{
    public const TYPES = ['text', 'email', 'tel', 'number', 'textarea', 'select', 'radio', 'checkboxes', 'date', 'file', 'cpf', 'cnpj', 'cep', 'content'];

    public const OPTION_TYPES = ['select', 'radio', 'checkboxes'];

    public const MAX_FIELDS = 100;

    public static function defaultParams(): array
    {
        return [
            'email_to' => '', 'email_cc' => '', 'email_bcc' => '', 'email_subject' => '',
            'attach_to_email' => 1, 'send_autoresponse' => 1, 'autoresponse_subject' => '', 'autoresponse_message' => '',
            'submit_label' => '', 'success_message' => '', 'redirect_url' => '',
            'rate_limit' => 5, 'captcha' => 0, 'show_credit' => 0,
            'upload_extensions' => 'pdf,jpg,jpeg,png,webp,doc,docx,xls,xlsx,odt,ods,txt', 'upload_maxsize' => 5,
        ];
    }

    /** Aceita apenas chaves conhecidas e força o tipo de cada uma. */
    public static function sanitizeParams(array $in): array
    {
        $out = self::defaultParams();

        foreach ($out as $key => $default) {
            if (!\array_key_exists($key, $in)) {
                continue;
            }

            $value = $in[$key];

            if (\is_int($default)) {
                $out[$key] = max(0, (int) $value);
            } else {
                $out[$key] = mb_substr(trim(strip_tags((string) $value)), 0, $key === 'autoresponse_message' || $key === 'success_message' ? 2000 : 500);
            }
        }

        $out['upload_maxsize']   = max(1, min(100, (int) $out['upload_maxsize']));
        $exts = preg_split('/[,;\s]+/', strtolower($out['upload_extensions'])) ?: [];
        $exts = array_filter(array_map(static fn ($e) => preg_replace('/[^a-z0-9]/', '', $e), $exts));
        $out['upload_extensions'] = implode(',', array_unique($exts));

        if ($out['redirect_url'] !== '' && !preg_match('#^https?://#i', $out['redirect_url'])) {
            $out['redirect_url'] = '';
        }

        foreach (['attach_to_email', 'send_autoresponse', 'captcha', 'show_credit'] as $flag) {
            $out[$flag] = $out[$flag] ? 1 : 0;
        }

        return $out;
    }

    /** @param string|array $input JSON ou array vindo do construtor */
    public static function sanitizeFields($input): array
    {
        if (\is_string($input)) {
            $input = json_decode($input, true);
        }

        if (!\is_array($input)) {
            return [];
        }

        $clean = [];
        $used  = [];

        foreach (\array_slice(array_values($input), 0, self::MAX_FIELDS) as $i => $f) {
            if (!\is_array($f) || !\in_array($f['type'] ?? '', self::TYPES, true)) {
                continue;
            }

            $type  = $f['type'];
            $label = mb_substr(trim(strip_tags((string) ($f['label'] ?? ''))), 0, 200);
            $name  = Validators::slug((string) (($f['name'] ?? '') !== '' ? $f['name'] : $label));

            if ($name === '') {
                $name = $type . '_' . ($i + 1);
            }

            $base = $name;

            for ($n = 2; isset($used[$name]); $n++) {
                $name = substr($base, 0, 36) . '_' . $n;
            }

            $used[$name] = true;

            $options = [];

            if (\in_array($type, self::OPTION_TYPES, true)) {
                $raw = $f['options'] ?? [];
                $raw = \is_string($raw) ? preg_split('/\R/', $raw) : (array) $raw;

                foreach (\array_slice($raw, 0, 100) as $opt) {
                    $opt = mb_substr(trim(strip_tags((string) $opt)), 0, 200);

                    if ($opt !== '' && !\in_array($opt, $options, true)) {
                        $options[] = $opt;
                    }
                }
            }

            $text = '';

            if ($type === 'content') {
                $text = ComponentHelper::filterText(mb_substr((string) ($f['text'] ?? ''), 0, 20000));
            }

            $clean[] = [
                'type'        => $type,
                'label'       => $label !== '' ? $label : $type,
                'name'        => $name,
                'required'    => $type !== 'content' && !empty($f['required']),
                'placeholder' => mb_substr(trim(strip_tags((string) ($f['placeholder'] ?? ''))), 0, 200),
                'help'        => mb_substr(trim(strip_tags((string) ($f['help'] ?? ''))), 0, 300),
                'options'     => $options,
                'text'        => $text,
            ];
        }

        return $clean;
    }

    public static function decodeFields(?string $json): array
    {
        return self::sanitizeFields((string) $json);
    }
}
