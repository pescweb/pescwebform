<?php

/**
 * @package     PescWebForm
 * @copyright   (C) 2026 PescWeb - https://pescweb.com
 * @license     GNU General Public License version 2 or later
 */

\defined('_JEXEC') or die;

use Joomla\CMS\Language\Text;
use Joomla\CMS\Router\Route;
use PescWeb\Component\PescWebForm\Administrator\Helper\CreditHelper;
use PescWeb\Component\PescWebForm\Site\Helper\FieldRenderer;

/** @var \PescWeb\Component\PescWebForm\Administrator\View\Preview\HtmlView $this */

$this->getDocument()->getWebAssetManager()->useStyle('com_pescwebform.form');
$label = (string) $this->params->get('submit_label', '') ?: Text::_('COM_PESCWEBFORM_SUBMIT_DEFAULT');
?>
<div class="alert alert-info">
    <?php echo Text::_('COM_PESCWEBFORM_PREVIEW_NOTICE'); ?>
    <?php if ((int) $this->item->state !== 1) : ?>
        <br><strong><?php echo Text::_('COM_PESCWEBFORM_PREVIEW_UNPUBLISHED'); ?></strong>
    <?php endif; ?>
</div>

<div class="card">
    <div class="card-body com-pescwebform pwf">
        <form onsubmit="return false" novalidate>
            <?php foreach ($this->fields as $field) : ?>
                <?php echo FieldRenderer::render($field, null); ?>
            <?php endforeach; ?>

            <?php if (!$this->fields) : ?>
                <p class="text-muted"><?php echo Text::_('COM_PESCWEBFORM_BUILDER_EMPTY'); ?></p>
            <?php endif; ?>

            <div class="pwf-submit">
                <button type="button" class="btn btn-primary btn-lg" disabled><?php echo $this->escape($label); ?></button>
            </div>
        </form>
    </div>
</div>

<p class="mt-3">
    <a class="btn btn-outline-secondary" href="<?php echo Route::_('index.php?option=com_pescwebform&task=form.edit&id=' . (int) $this->item->id); ?>"><?php echo Text::_('COM_PESCWEBFORM_FORM_EDIT'); ?></a>
    <a class="btn btn-outline-success" href="<?php echo Route::_('index.php?option=com_pescwebform&view=addmenu&id=' . (int) $this->item->id); ?>"><?php echo Text::_('COM_PESCWEBFORM_ADD_TO_MENU'); ?></a>
</p>
<?php echo CreditHelper::render(); ?>
