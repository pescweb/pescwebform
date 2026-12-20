<?php

/**
 * @package     PescWebForm
 * @copyright   (C) 2026 PescWeb - https://pescweb.com
 * @license     GNU General Public License version 2 or later
 */

\defined('_JEXEC') or die;

use Joomla\CMS\Captcha\Captcha;
use Joomla\CMS\Factory;
use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Router\Route;
use PescWeb\Component\PescWebForm\Administrator\Helper\CreditHelper;
use PescWeb\Component\PescWebForm\Site\Helper\FieldRenderer;

/** @var \PescWeb\Component\PescWebForm\Site\View\Form\HtmlView $this */

$app    = Factory::getApplication();
$wa     = $this->getDocument()->getWebAssetManager();
$wa->useScript('keepalive')->useStyle('com_pescwebform.form');

$form   = $this->form;
$itemid = $app->getInput()->getInt('Itemid');
$action = Route::_('index.php?option=com_pescwebform&task=form.submit&id=' . (int) $form->id . ($itemid ? '&Itemid=' . $itemid : ''));
$label  = (string) $form->params->get('submit_label', '') ?: Text::_('COM_PESCWEBFORM_SUBMIT_DEFAULT');
?>
<div class="com-pescwebform pwf">
    <?php if ($this->menuParams->get('show_page_heading')) : ?>
        <h1><?php echo $this->escape($this->menuParams->get('page_heading') ?: $form->title); ?></h1>
    <?php endif; ?>

    <form action="<?php echo $action; ?>" method="post" enctype="multipart/form-data" class="pwf-form">
        <?php foreach ($form->fields as $field) : ?>
            <?php $value = $this->values[$field['name']] ?? null; ?>
            <?php echo FieldRenderer::render($field, $value); ?>
        <?php endforeach; ?>

        <?php
        if ($form->params->get('captcha')) {
            try {
                $plugin = (string) $app->get('captcha');

                if ($plugin !== '' && $plugin !== '0') {
                    $captcha = Captcha::getInstance($plugin, ['namespace' => 'pescwebform']);
                    $captcha->initialise('pwf-captcha');
                    echo '<div class="mb-3">' . $captcha->display('pwf_captcha', 'pwf-captcha', 'required') . '</div>';
                }
            } catch (\Throwable $e) {
                echo '<div class="alert alert-warning">' . $this->escape($e->getMessage()) . '</div>';
            }
        }
        ?>

        <?php // Honeypot: escondido de pessoas; robôs costumam preencher. ?>
        <div style="position:absolute;left:-9999px;width:1px;height:1px;overflow:hidden" aria-hidden="true">
            <label for="pwf-website">Website</label>
            <input type="text" name="website" id="pwf-website" value="" tabindex="-1" autocomplete="off">
        </div>

        <div class="pwf-submit">
            <button type="submit" class="btn btn-primary btn-lg"><?php echo $this->escape($label); ?></button>
        </div>

        <?php echo HTMLHelper::_('form.token'); ?>
    </form>

    <?php if ($form->params->get('show_credit')) : ?>
        <p class="pwf-credit small text-muted mt-3"><a href="<?php echo CreditHelper::SITE_URL; ?>" target="_blank" rel="noopener">PescWebForm</a></p>
    <?php endif; ?>
</div>
