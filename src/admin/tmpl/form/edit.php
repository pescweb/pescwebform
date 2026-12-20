<?php

/**
 * @package     PescWebForm
 * @copyright   (C) 2026 PescWeb - https://pescweb.com
 * @license     GNU General Public License version 2 or later
 */

\defined('_JEXEC') or die;

use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Router\Route;
use PescWeb\Component\PescWebForm\Administrator\Helper\CreditHelper;

/** @var \PescWeb\Component\PescWebForm\Administrator\View\Form\HtmlView $this */

$wa = $this->getDocument()->getWebAssetManager();
$wa->useScript('keepalive')->useScript('form.validate')
    ->useStyle('com_pescwebform.builder')->useScript('com_pescwebform.builder');
?>
<form action="<?php echo Route::_('index.php?option=com_pescwebform&layout=edit&id=' . (int) $this->item->id); ?>" method="post" name="adminForm" id="adminForm" class="form-validate">
    <div class="row">
        <div class="col-lg-8"><?php echo $this->form->renderField('title'); ?></div>
        <div class="col-lg-4"><?php echo $this->form->renderField('state'); ?></div>
    </div>

    <?php if (!empty($this->item->id)) : ?>
        <div class="d-flex flex-wrap gap-2 mb-3">
            <a class="btn btn-outline-primary" target="_blank" rel="noopener" href="<?php echo Route::_('index.php?option=com_pescwebform&view=preview&id=' . (int) $this->item->id); ?>">
                <span class="icon-eye" aria-hidden="true"></span> <?php echo Text::_('COM_PESCWEBFORM_PREVIEW'); ?>
            </a>
            <a class="btn btn-outline-success" target="_blank" rel="noopener" href="<?php echo Route::_('index.php?option=com_pescwebform&view=addmenu&id=' . (int) $this->item->id); ?>">
                <span class="icon-list" aria-hidden="true"></span> <?php echo Text::_('COM_PESCWEBFORM_ADD_TO_MENU'); ?>
            </a>
            <span class="small text-muted align-self-center"><?php echo Text::_('COM_PESCWEBFORM_PREVIEW_SAVED_HINT'); ?></span>
        </div>
    <?php else : ?>
        <div class="alert alert-info small"><?php echo Text::_('COM_PESCWEBFORM_PREVIEW_NEEDS_SAVE'); ?></div>
    <?php endif; ?>

    <?php echo HTMLHelper::_('uitab.startTabSet', 'pwfTab', ['active' => 'pwf-fields', 'recall' => true, 'breakpoint' => 768]); ?>

    <?php echo HTMLHelper::_('uitab.addTab', 'pwfTab', 'pwf-fields', Text::_('COM_PESCWEBFORM_TAB_FIELDS')); ?>
        <div id="pwf-builder" class="pwf-builder" data-input="jform_fields"></div>
        <?php echo $this->form->getInput('fields'); ?>
        <?php echo $this->form->getInput('id'); ?>
    <?php echo HTMLHelper::_('uitab.endTab'); ?>

    <?php echo HTMLHelper::_('uitab.addTab', 'pwfTab', 'pwf-email', Text::_('COM_PESCWEBFORM_TAB_EMAIL')); ?>
        <?php echo $this->form->renderFieldset('email'); ?>
    <?php echo HTMLHelper::_('uitab.endTab'); ?>

    <?php echo HTMLHelper::_('uitab.addTab', 'pwfTab', 'pwf-messages', Text::_('COM_PESCWEBFORM_TAB_MESSAGES')); ?>
        <?php echo $this->form->renderFieldset('messages'); ?>
    <?php echo HTMLHelper::_('uitab.endTab'); ?>

    <?php echo HTMLHelper::_('uitab.addTab', 'pwfTab', 'pwf-uploads', Text::_('COM_PESCWEBFORM_TAB_UPLOADS')); ?>
        <?php echo $this->form->renderFieldset('uploads'); ?>
    <?php echo HTMLHelper::_('uitab.endTab'); ?>

    <?php echo HTMLHelper::_('uitab.endTabSet'); ?>

    <input type="hidden" name="task" value="">
    <?php echo HTMLHelper::_('form.token'); ?>
</form>
<?php echo CreditHelper::render(); ?>
