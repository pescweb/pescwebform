<?php

/**
 * @package     PescWebForm
 * @copyright   (C) 2026 PescWeb - https://pescweb.com
 * @license     GNU General Public License version 2 or later
 */

namespace PescWeb\Component\PescWebForm\Site\Model;

\defined('_JEXEC') or die;

use Joomla\CMS\Date\Date;
use Joomla\CMS\Factory;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Log\Log;
use Joomla\CMS\Mail\MailerFactoryInterface;
use Joomla\CMS\MVC\Model\BaseDatabaseModel;
use Joomla\Database\ParameterType;
use Joomla\Registry\Registry;
use PescWeb\Component\PescWebForm\Administrator\Helper\FormHelper;
use PescWeb\Component\PescWebForm\Administrator\Helper\UploadHelper;
use PescWeb\Component\PescWebForm\Administrator\Helper\Validators;

class FormModel extends BaseDatabaseModel
{
    /** @var string[] */
    private array $formErrors = [];

    /** @return string[] */
    public function getFormErrors(): array
    {
        return $this->formErrors;
    }

    /** Carrega um formulário publicado: object{id,title,fields(array),params(Registry)} ou null. */
    public function getForm(int $id): ?object
    {
        if ($id <= 0) {
            return null;
        }

        $db  = $this->getDatabase();
        $row = $db->setQuery(
            $db->getQuery(true)->select('*')->from($db->quoteName('#__pescwebform_forms'))
                ->where($db->quoteName('id') . ' = :id')->where($db->quoteName('state') . ' = 1')
                ->bind(':id', $id, ParameterType::INTEGER)
        )->loadObject();

        if (!$row) {
            return null;
        }

        $row->fields = FormHelper::decodeFields((string) $row->fields);
        $row->params = new Registry(FormHelper::sanitizeParams((array) json_decode((string) $row->params, true)));

        return $row;
    }

    /**
     * Valida, guarda e envia os e-mails.
     *
     * @return string|false  código de referência; em falha, veja getFormErrors()
     */
    public function submit(object $form, array $post, array $files)
    {
        $app    = Factory::getApplication();
        $params = $form->params;
        $db     = $this->getDatabase();
        $ip     = substr((string) $app->getInput()->server->get('REMOTE_ADDR', '', 'string'), 0, 45);
        $this->formErrors = [];

        $data   = [];
        $stored = [];

        foreach ($form->fields as $f) {
            if ($f['type'] === 'content') {
                continue;
            }

            $name  = $f['name'];
            $label = $f['label'];

            if ($f['type'] === 'file') {
                $res = $this->handleUpload($f, $files[$name] ?? null, $params);

                if ($res === false) {
                    continue;
                }

                if ($res['file'] !== '') {
                    $stored[] = $res['file'];
                }

                $data[] = ['name' => $name, 'label' => $label, 'type' => 'file', 'value' => $res['name'], 'file' => $res['file']];
                continue;
            }

            $raw   = $post[$name] ?? ($f['type'] === 'checkboxes' ? [] : '');
            $value = $this->validateValue($f, $raw);

            if ($value !== null) {
                $data[] = ['name' => $name, 'label' => $label, 'type' => $f['type'], 'value' => $value];
            }
        }

        if ($this->formErrors) {
            $this->cleanup($stored);

            return false;
        }

        // Limite por IP na última hora (0 = desligado).
        if ($limit = (int) $params->get('rate_limit', 5)) {
            $since = (new Date('-1 hour'))->toSql();
            $fid   = (int) $form->id;
            $query = $db->getQuery(true)->select('COUNT(*)')->from($db->quoteName('#__pescwebform_submissions'))
                ->where($db->quoteName('form_id') . ' = :fid')->where($db->quoteName('ip') . ' = :ip')->where($db->quoteName('created') . ' > :since')
                ->bind(':fid', $fid, ParameterType::INTEGER)->bind(':ip', $ip)->bind(':since', $since);

            if ((int) $db->setQuery($query)->loadResult() >= $limit) {
                $this->formErrors[] = Text::_('COM_PESCWEBFORM_ERROR_RATE_LIMIT');
                $this->cleanup($stored);

                return false;
            }
        }

        $reference = date('Ymd') . '-' . substr(bin2hex(random_bytes(4)), 0, 8);

        $table = $this->getMVCFactory()->createTable('Submission', 'Administrator');
        $row   = [
            'form_id'    => (int) $form->id,
            'reference'  => $reference,
            'data'       => json_encode($data, JSON_UNESCAPED_UNICODE),
            'ip'         => $ip,
            'user_agent' => substr((string) $app->getInput()->server->get('HTTP_USER_AGENT', '', 'string'), 0, 255),
            'is_read'    => 0,
            'created'    => (new Date())->toSql(),
        ];

        if (!$table->bind($row) || !$table->store()) {
            $this->cleanup($stored);
            $this->formErrors[] = Text::_('COM_PESCWEBFORM_ERROR_SAVE');

            return false;
        }

        // O envio já está salvo; falha de e-mail não pode perdê-lo.
        Log::addLogger(['text_file' => 'com_pescwebform.log.php'], Log::ALL, ['com_pescwebform']);

        try {
            $status = $this->sendMails($form, $data, $reference, $ip);
        } catch (\Throwable $e) {
            $status = 'error: ' . $e->getMessage();
        }

        if (stripos($status, 'failed') !== false || stripos($status, 'error') !== false) {
            Log::add('E-mail (' . $reference . '): ' . $status, Log::WARNING, 'com_pescwebform');
        }

        try {
            $query = $db->getQuery(true)->update($db->quoteName('#__pescwebform_submissions'))
                ->set($db->quoteName('mail_status') . ' = :st')->where($db->quoteName('reference') . ' = :ref')
                ->bind(':st', $status)->bind(':ref', $reference);
            $db->setQuery($query)->execute();
        } catch (\Throwable $e) {
            // sem impacto para quem enviou
        }

        return $reference;
    }

    /** @return string|null valor limpo; null quando o campo é opcional e veio vazio (erros vão para formErrors) */
    private function validateValue(array $f, $raw): ?string
    {
        $label = $f['label'];
        $type  = $f['type'];

        if ($type === 'checkboxes') {
            $picked = array_values(array_intersect((array) $raw, $f['options']));

            if (!$picked) {
                if ($f['required']) {
                    $this->formErrors[] = Text::sprintf('COM_PESCWEBFORM_ERROR_REQUIRED', $label);
                }

                return $f['required'] ? null : '';
            }

            return implode(', ', $picked);
        }

        $value = \is_array($raw) ? '' : trim((string) $raw);
        $value = $type === 'textarea' ? mb_substr($value, 0, 10000) : mb_substr($value, 0, 500);

        if ($value === '') {
            if ($f['required']) {
                $this->formErrors[] = Text::sprintf('COM_PESCWEBFORM_ERROR_REQUIRED', $label);

                return null;
            }

            return '';
        }

        $ok = match ($type) {
            'email'  => (bool) filter_var($value, FILTER_VALIDATE_EMAIL),
            'tel'    => Validators::phone($value),
            'number' => is_numeric($value),
            'date'   => Validators::date($value),
            'cpf'    => Validators::cpf($value),
            'cnpj'   => Validators::cnpj($value),
            'cep'    => Validators::cep($value),
            'select', 'radio' => \in_array($value, $f['options'], true),
            default  => true,
        };

        if (!$ok) {
            $this->formErrors[] = Text::sprintf('COM_PESCWEBFORM_ERROR_INVALID', $label);

            return null;
        }

        return $value;
    }

    /** @return array{name:string,file:string}|false */
    private function handleUpload(array $f, ?array $file, Registry $params)
    {
        $empty = ['name' => '', 'file' => ''];

        if (!$file || (int) ($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
            if ($f['required']) {
                $this->formErrors[] = Text::sprintf('COM_PESCWEBFORM_ERROR_REQUIRED', $f['label']);

                return false;
            }

            return $empty;
        }

        if ((int) $file['error'] !== UPLOAD_ERR_OK || !is_uploaded_file($file['tmp_name'])) {
            $this->formErrors[] = Text::_('COM_PESCWEBFORM_ERROR_UPLOAD');

            return false;
        }

        $original = basename(str_replace('\\', '/', (string) $file['name']));
        $ext      = strtolower(pathinfo($original, PATHINFO_EXTENSION));
        $allowed  = array_filter(explode(',', (string) $params->get('upload_extensions')));
        $maxBytes = max(1, (int) $params->get('upload_maxsize', 5)) * 1048576;

        // Também recusa extensões perigosas embutidas no nome (ex.: arquivo.php.jpg).
        if ($ext === '' || !\in_array($ext, $allowed, true) || preg_match('/\.(php\d?|phtml|phar|pl|py|cgi|exe|sh|js|html?)(\.|$)/i', $original)) {
            $this->formErrors[] = Text::sprintf('COM_PESCWEBFORM_ERROR_EXTENSION', implode(', ', $allowed));

            return false;
        }

        if ((int) $file['size'] > $maxBytes) {
            $this->formErrors[] = Text::sprintf('COM_PESCWEBFORM_ERROR_SIZE', (int) ($maxBytes / 1048576));

            return false;
        }

        if (!UploadHelper::ensureDir()) {
            $this->formErrors[] = Text::_('COM_PESCWEBFORM_ERROR_UPLOAD');

            return false;
        }

        $storedName = bin2hex(random_bytes(16)) . '.dat';

        if (!move_uploaded_file($file['tmp_name'], UploadHelper::getDir() . '/' . $storedName)) {
            $this->formErrors[] = Text::_('COM_PESCWEBFORM_ERROR_UPLOAD');

            return false;
        }

        return ['name' => substr($original, 0, 255), 'file' => $storedName];
    }

    private function cleanup(array $stored): void
    {
        foreach ($stored as $file) {
            UploadHelper::deleteFile($file);
        }
    }

    private function sendMails(object $form, array $data, string $reference, string $ip): string
    {
        $params = $form->params;
        $config = Factory::getContainer()->get('config');
        $esc    = static fn ($s): string => htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8');

        $table = '<table cellpadding="6" cellspacing="0" border="1" style="border-collapse:collapse;border-color:#ccc;font-family:Arial,sans-serif;font-size:14px">';
        $customerEmail = '';
        $customerName  = '';
        $attachments   = [];

        foreach ($data as $item) {
            $table .= '<tr><th align="left" valign="top" style="background:#f5f5f5">' . $esc($item['label']) . '</th><td>' . nl2br($esc($item['value'])) . '</td></tr>';

            if ($item['type'] === 'email' && $customerEmail === '' && $item['value'] !== '') {
                $customerEmail = $item['value'];
            }

            if ($customerName === '' && \in_array($item['type'], ['text'], true) && $item['value'] !== '') {
                $customerName = $item['value'];
            }

            if (!empty($item['file'])) {
                $attachments[] = [UploadHelper::getPath($item['file']), $item['value']];
            }
        }

        $table .= '</table>';

        $footer = '<p style="font-family:Arial,sans-serif;font-size:12px;color:#777">' . $esc(Text::_('COM_PESCWEBFORM_MAIL_REFERENCE')) . ': ' . $esc($reference)
            . ' &middot; IP ' . $esc($ip) . ' &middot; ' . $esc(Factory::getDate()->format('d/m/Y H:i')) . ' &middot; ' . $esc($config->get('sitename')) . '</p>';

        $split   = static fn (string $v): array => array_values(array_filter(array_map('trim', preg_split('/[,;\s]+/', $v) ?: []), static fn ($m) => filter_var($m, FILTER_VALIDATE_EMAIL)));
        $factory = Factory::getContainer()->get(MailerFactoryInterface::class);
        $status  = [];

        // 1) Aviso para o administrador.
        $to = $split((string) $params->get('email_to', '')) ?: [(string) $config->get('mailfrom')];
        $subject = (string) $params->get('email_subject', '') ?: Text::_('COM_PESCWEBFORM_DEFAULT_EMAIL_SUBJECT');

        $mailer = $factory->createMailer();
        $mailer->isHtml(true);
        $mailer->addRecipient($to);

        foreach ($split((string) $params->get('email_cc', '')) as $cc) {
            $mailer->addCc($cc);
        }

        foreach ($split((string) $params->get('email_bcc', '')) as $bcc) {
            $mailer->addBcc($bcc);
        }

        if ($customerEmail !== '') {
            $mailer->addReplyTo($customerEmail, $customerName);
        }

        $mailer->setSubject($subject . ' — ' . $form->title);
        $mailer->setBody('<p style="font-family:Arial,sans-serif">' . $esc(Text::sprintf('COM_PESCWEBFORM_MAIL_ADMIN_INTRO', $form->title)) . '</p>' . $table . $footer);

        if ($params->get('attach_to_email', 1)) {
            foreach ($attachments as [$path, $name]) {
                if ($path !== '' && is_file($path)) {
                    $mailer->addAttachment($path, $name);
                }
            }
        }

        try {
            $ok       = $mailer->Send();
            $status[] = $ok === true ? 'admin: ok (' . implode(', ', $to) . ')' : 'admin: failed ' . $mailer->ErrorInfo;
        } catch (\Throwable $e) {
            $status[] = 'admin: failed ' . $e->getMessage();
        }

        // 2) Cópia para quem enviou (usa o primeiro campo de e-mail preenchido).
        if ($params->get('send_autoresponse', 1) && $customerEmail !== '') {
            $reply = $factory->createMailer();
            $reply->isHtml(true);
            $reply->addRecipient($customerEmail, $customerName);
            $reply->setSubject((string) $params->get('autoresponse_subject', '') ?: Text::_('COM_PESCWEBFORM_DEFAULT_AUTORESPONSE_SUBJECT'));
            $reply->setBody(
                '<p style="font-family:Arial,sans-serif">' . nl2br($esc((string) $params->get('autoresponse_message', '') ?: Text::_('COM_PESCWEBFORM_DEFAULT_AUTORESPONSE_MESSAGE'))) . '</p>' . $table . $footer
            );

            try {
                $ok       = $reply->Send();
                $status[] = $ok === true ? 'customer: ok' : 'customer: failed ' . $reply->ErrorInfo;
            } catch (\Throwable $e) {
                $status[] = 'customer: failed ' . $e->getMessage();
            }
        }

        return substr(implode(' | ', $status), 0, 255);
    }
}
