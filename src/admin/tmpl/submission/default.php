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
use Joomla\CMS\Session\Session;
use PescWeb\Component\PescWebForm\Administrator\Helper\CreditHelper;
use PescWeb\Component\PescWebForm\Administrator\Helper\Validators;

/** @var \PescWeb\Component\PescWebForm\Administrator\View\Submission\HtmlView $this */

$item = $this->item;
?>
<div class="card">
    <div class="card-body">
        <dl class="row mb-0">
            <dt class="col-sm-3"><?php echo Text::_('COM_PESCWEBFORM_COL_REFERENCE'); ?></dt>
            <dd class="col-sm-9"><code><?php echo $this->escape($item->reference); ?></code></dd>

            <dt class="col-sm-3"><?php echo Text::_('COM_PESCWEBFORM_COL_DATE'); ?></dt>
            <dd class="col-sm-9"><?php echo HTMLHelper::_('date', $item->created, Text::_('DATE_FORMAT_LC2')); ?></dd>

            <?php foreach ($this->data as $index => $entry) : ?>
                <dt class="col-sm-3"><?php echo $this->escape((string) ($entry['label'] ?? $entry['name'] ?? '')); ?></dt>
                <dd class="col-sm-9">
                    <?php if (!empty($entry['file'])) : ?>
                        <a class="btn btn-sm btn-primary" href="<?php echo Route::_('index.php?option=com_pescwebform&task=submission.download&id=' . (int) $item->id . '&i=' . (int) $index . '&' . Session::getFormToken() . '=1'); ?>">
                            <span class="icon-download" aria-hidden="true"></span> <?php echo $this->escape((string) $entry['value']); ?>
                        </a>
                    <?php elseif (($entry['type'] ?? '') === 'email' && $entry['value'] !== '') : ?>
                        <a href="mailto:<?php echo $this->escape((string) $entry['value']); ?>"><?php echo $this->escape((string) $entry['value']); ?></a>
                    <?php elseif (($entry['type'] ?? '') === 'tel' && Validators::digits((string) $entry['value']) !== '') :
                        $digits = Validators::digits((string) $entry['value']);
                        $digits = \strlen($digits) <= 11 ? '55' . $digits : $digits;
                        ?>
                        <?php echo $this->escape((string) $entry['value']); ?>
                        <a class="btn btn-sm btn-success ms-2" target="_blank" rel="noopener noreferrer" href="https://wa.me/<?php echo $this->escape($digits); ?>"><?php echo Text::_('COM_PESCWEBFORM_OPEN_WHATSAPP'); ?></a>
                    <?php else : ?>
                        <?php echo nl2br($this->escape((string) ($entry['value'] ?? ''))); ?>
                    <?php endif; ?>
                </dd>
            <?php endforeach; ?>

            <dt class="col-sm-3"><?php echo Text::_('COM_PESCWEBFORM_COL_MAIL_STATUS'); ?></dt>
            <dd class="col-sm-9"><?php echo $this->escape((string) $item->mail_status); ?></dd>

            <dt class="col-sm-3"><?php echo Text::_('COM_PESCWEBFORM_COL_IP'); ?></dt>
            <dd class="col-sm-9"><?php echo $this->escape((string) $item->ip); ?> <span class="small text-muted"><?php echo $this->escape((string) $item->user_agent); ?></span></dd>
        </dl>
    </div>
</div>
<?php echo CreditHelper::render(); ?>
