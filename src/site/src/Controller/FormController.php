<?php

/**
 * @package     PescWebForm
 * @copyright   (C) 2026 PescWeb - https://pescweb.com
 * @license     GNU General Public License version 2 or later
 */

namespace PescWeb\Component\PescWebForm\Site\Controller;

\defined('_JEXEC') or die;

use Joomla\CMS\Captcha\Captcha;
use Joomla\CMS\Language\Text;
use Joomla\CMS\MVC\Controller\BaseController;
use Joomla\CMS\Router\Route;

class FormController extends BaseController
{
    public function submit(): bool
    {
        $this->checkToken();

        $app    = $this->app;
        $id     = $this->input->getInt('id');
        $itemid = $this->input->getInt('Itemid');
        $suffix = $itemid ? '&Itemid=' . $itemid : '';
        $formUrl = Route::_('index.php?option=com_pescwebform&view=form&id=' . $id . $suffix, false);
        $thanks  = Route::_('index.php?option=com_pescwebform&view=form&layout=thankyou&id=' . $id . $suffix, false);

        // Honeypot: campo invisível que pessoas não preenchem. Robôs recebem "sucesso" e nada é gravado.
        if ($this->input->post->getString('website', '') !== '') {
            $app->setUserState('com_pescwebform.reference', '--------');
            $this->setRedirect($thanks);

            return true;
        }

        /** @var \PescWeb\Component\PescWebForm\Site\Model\FormModel $model */
        $model = $this->getModel('Form');
        $form  = $model->getForm($id);

        if (!$form) {
            throw new \RuntimeException(Text::_('COM_PESCWEBFORM_ERROR_FORM_NOT_FOUND'), 404);
        }

        $post = (array) $this->input->post->get('pwf', [], 'array');

        // Captcha do Joomla (opcional por formulário).
        if ($form->params->get('captcha')) {
            try {
                $plugin = (string) $app->get('captcha');

                if ($plugin !== '' && $plugin !== '0') {
                    $captcha = Captcha::getInstance($plugin, ['namespace' => 'pescwebform']);

                    if (!$captcha->checkAnswer($this->input->post->getString('pwf_captcha', ''))) {
                        throw new \RuntimeException(Text::_('COM_PESCWEBFORM_ERROR_CAPTCHA'));
                    }
                }
            } catch (\Throwable $e) {
                $app->enqueueMessage($e->getMessage() ?: Text::_('COM_PESCWEBFORM_ERROR_CAPTCHA'), 'warning');
                $app->setUserState('com_pescwebform.form.' . $id . '.data', $post);
                $this->setRedirect($formUrl);

                return false;
            }
        }

        $files  = (array) $this->input->files->get('pwf', [], 'array');
        $result = $model->submit($form, $post, $files);

        if ($result === false) {
            foreach ($model->getFormErrors() as $error) {
                $app->enqueueMessage($error, 'warning');
            }

            $app->setUserState('com_pescwebform.form.' . $id . '.data', $post);
            $this->setRedirect($formUrl);

            return false;
        }

        $app->setUserState('com_pescwebform.form.' . $id . '.data', null);
        $app->setUserState('com_pescwebform.reference', $result);

        $redirect = trim((string) $form->params->get('redirect_url', ''));
        $this->setRedirect($redirect !== '' && preg_match('#^https?://#i', $redirect) ? $redirect : $thanks);

        return true;
    }
}
