<?php

/**
 * @package     PescWebForm
 * @copyright   (C) 2026 PescWeb - https://pescweb.com
 * @license     GNU General Public License version 2 or later
 */

\defined('_JEXEC') or die;

use Joomla\CMS\Language\Text;

/** @var \PescWeb\Component\PescWebForm\Site\View\Form\HtmlView $this */

$message = (string) $this->form->params->get('success_message', '') ?: Text::_('COM_PESCWEBFORM_DEFAULT_SUCCESS');
?>
<div class="com-pescwebform pwf pwf-thankyou">
    <div class="alert alert-success" role="status">
        <p class="mb-0"><?php echo nl2br($this->escape($message)); ?></p>
        <?php if ($this->reference !== '') : ?>
            <p class="mt-2 mb-0 small"><?php echo Text::_('COM_PESCWEBFORM_MAIL_REFERENCE'); ?>: <strong><?php echo $this->escape($this->reference); ?></strong></p>
        <?php endif; ?>
    </div>
</div>
