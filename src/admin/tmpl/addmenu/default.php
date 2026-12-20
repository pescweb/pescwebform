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

/** @var \PescWeb\Component\PescWebForm\Administrator\View\Addmenu\HtmlView $this */
?>
<?php if ((int) $this->item->state !== 1) : ?>
    <div class="alert alert-warning"><?php echo Text::_('COM_PESCWEBFORM_PREVIEW_UNPUBLISHED'); ?></div>
<?php endif; ?>

<?php if (!$this->menus) : ?>
    <div class="alert alert-danger"><?php echo Text::_('COM_PESCWEBFORM_ADDMENU_NO_MENUS'); ?></div>
<?php else : ?>
    <form action="<?php echo Route::_('index.php?option=com_pescwebform&task=form.createmenu'); ?>" method="post" name="adminForm" id="adminForm">
        <div class="card">
            <div class="card-body">
                <p><?php echo Text::_('COM_PESCWEBFORM_ADDMENU_DESC'); ?></p>

                <div class="mb-3">
                    <label class="form-label" for="menu_title"><?php echo Text::_('COM_PESCWEBFORM_ADDMENU_ITEM_TITLE'); ?></label>
                    <input type="text" class="form-control" name="title" id="menu_title" maxlength="255" required value="<?php echo $this->escape($this->item->title); ?>">
                </div>

                <div class="mb-3">
                    <label class="form-label" for="menutype"><?php echo Text::_('COM_PESCWEBFORM_ADDMENU_MENU'); ?></label>
                    <select class="form-select" name="menutype" id="menutype" required>
                        <?php foreach ($this->menus as $type => $title) : ?>
                            <option value="<?php echo $this->escape($type); ?>"><?php echo $this->escape($title); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <input type="hidden" name="id" value="<?php echo (int) $this->item->id; ?>">
                <button type="submit" class="btn btn-primary"><?php echo Text::_('COM_PESCWEBFORM_ADDMENU_SUBMIT'); ?></button>
            </div>
        </div>
        <?php echo HTMLHelper::_('form.token'); ?>
    </form>
<?php endif; ?>
<?php echo CreditHelper::render(); ?>
