<?php

/**
 * @package     PescWebForm
 * @copyright   (C) 2026 PescWeb - https://pescweb.com
 * @license     GNU General Public License version 2 or later
 */

\defined('_JEXEC') or die;

use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Layout\LayoutHelper;
use Joomla\CMS\Router\Route;
use PescWeb\Component\PescWebForm\Administrator\Helper\CreditHelper;
use PescWeb\Component\PescWebForm\Administrator\Helper\DonateHelper;

/** @var \PescWeb\Component\PescWebForm\Administrator\View\Forms\HtmlView $this */

$this->getDocument()->getWebAssetManager()->useScript('table.columns')->useScript('multiselect');

$listOrder = $this->escape($this->state->get('list.ordering'));
$listDirn  = $this->escape($this->state->get('list.direction'));
$canChange = $this->getCurrentUser()->authorise('core.edit.state', 'com_pescwebform');
?>
<form action="<?php echo Route::_('index.php?option=com_pescwebform&view=forms'); ?>" method="post" name="adminForm" id="adminForm">
    <div id="j-main-container" class="j-main-container">
        <?php echo LayoutHelper::render('joomla.searchtools.default', ['view' => $this]); ?>

        <?php if (empty($this->items)) : ?>
            <div class="alert alert-info">
                <span class="icon-info-circle" aria-hidden="true"></span>
                <span class="visually-hidden"><?php echo Text::_('INFO'); ?></span>
                <?php echo Text::_('COM_PESCWEBFORM_NO_FORMS'); ?>
            </div>
        <?php else : ?>
            <table class="table" id="formList">
                <caption class="visually-hidden"><?php echo Text::_('COM_PESCWEBFORM_FORMS'); ?></caption>
                <thead>
                    <tr>
                        <td class="w-1 text-center"><?php echo HTMLHelper::_('grid.checkall'); ?></td>
                        <th scope="col" class="w-1 text-center"><?php echo Text::_('JSTATUS'); ?></th>
                        <th scope="col"><?php echo HTMLHelper::_('searchtools.sort', 'COM_PESCWEBFORM_FIELD_TITLE', 'a.title', $listDirn, $listOrder); ?></th>
                        <th scope="col" class="text-center"><?php echo Text::_('COM_PESCWEBFORM_COL_SUBMISSIONS'); ?></th>
                        <th scope="col" class="d-none d-lg-table-cell"><?php echo Text::_('COM_PESCWEBFORM_COL_ACTIONS'); ?></th>
                        <th scope="col" class="d-none d-md-table-cell"><?php echo HTMLHelper::_('searchtools.sort', 'COM_PESCWEBFORM_COL_DATE', 'a.created', $listDirn, $listOrder); ?></th>
                        <th scope="col" class="w-1 d-none d-md-table-cell"><?php echo HTMLHelper::_('searchtools.sort', 'JGRID_HEADING_ID', 'a.id', $listDirn, $listOrder); ?></th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($this->items as $i => $item) : ?>
                    <tr class="row<?php echo $i % 2; ?>">
                        <td class="text-center"><?php echo HTMLHelper::_('grid.id', $i, $item->id, false, 'cid', 'cb', $item->title); ?></td>
                        <td class="text-center"><?php echo HTMLHelper::_('jgrid.published', $item->state, $i, 'forms.', $canChange); ?></td>
                        <th scope="row">
                            <a href="<?php echo Route::_('index.php?option=com_pescwebform&task=form.edit&id=' . (int) $item->id); ?>"><?php echo $this->escape($item->title); ?></a>
                        </th>
                        <td class="text-center">
                            <a href="<?php echo Route::_('index.php?option=com_pescwebform&view=submissions&filter[form_id]=' . (int) $item->id); ?>"><?php echo (int) $item->submission_count; ?></a>
                        </td>
                        <td class="d-none d-lg-table-cell text-nowrap">
                            <a class="btn btn-sm btn-outline-primary" href="<?php echo Route::_('index.php?option=com_pescwebform&view=preview&id=' . (int) $item->id); ?>"><?php echo Text::_('COM_PESCWEBFORM_PREVIEW'); ?></a>
                            <a class="btn btn-sm btn-outline-success" href="<?php echo Route::_('index.php?option=com_pescwebform&view=addmenu&id=' . (int) $item->id); ?>"><?php echo Text::_('COM_PESCWEBFORM_ADD_TO_MENU'); ?></a>
                        </td>
                        <td class="small d-none d-md-table-cell"><?php echo HTMLHelper::_('date', $item->created, Text::_('DATE_FORMAT_LC4')); ?></td>
                        <td class="d-none d-md-table-cell"><?php echo (int) $item->id; ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>

            <?php echo $this->pagination->getListFooter(); ?>

            <div class="alert alert-secondary small">
                <?php echo Text::_('COM_PESCWEBFORM_HOWTO_PUBLISH'); ?>
            </div>
        <?php endif; ?>

        <input type="hidden" name="task" value="">
        <input type="hidden" name="boxchecked" value="0">
        <?php echo HTMLHelper::_('form.token'); ?>
    </div>
</form>
<?php echo CreditHelper::render(); ?>
<?php echo DonateHelper::render(); ?>
