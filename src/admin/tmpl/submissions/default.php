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

/** @var \PescWeb\Component\PescWebForm\Administrator\View\Submissions\HtmlView $this */

$this->getDocument()->getWebAssetManager()->useScript('table.columns')->useScript('multiselect');

$listOrder = $this->escape($this->state->get('list.ordering'));
$listDirn  = $this->escape($this->state->get('list.direction'));
?>
<form action="<?php echo Route::_('index.php?option=com_pescwebform&view=submissions'); ?>" method="post" name="adminForm" id="adminForm">
    <div id="j-main-container" class="j-main-container">
        <?php echo LayoutHelper::render('joomla.searchtools.default', ['view' => $this]); ?>

        <?php if (empty($this->items)) : ?>
            <div class="alert alert-info">
                <span class="icon-info-circle" aria-hidden="true"></span>
                <span class="visually-hidden"><?php echo Text::_('INFO'); ?></span>
                <?php echo Text::_('COM_PESCWEBFORM_NO_ITEMS'); ?>
            </div>
        <?php else : ?>
            <table class="table" id="submissionList">
                <caption class="visually-hidden"><?php echo Text::_('COM_PESCWEBFORM_SUBMISSIONS'); ?></caption>
                <thead>
                    <tr>
                        <td class="w-1 text-center"><?php echo HTMLHelper::_('grid.checkall'); ?></td>
                        <th scope="col"><?php echo HTMLHelper::_('searchtools.sort', 'COM_PESCWEBFORM_COL_DATE', 'a.created', $listDirn, $listOrder); ?></th>
                        <th scope="col"><?php echo Text::_('COM_PESCWEBFORM_COL_SUMMARY'); ?></th>
                        <th scope="col" class="d-none d-md-table-cell"><?php echo Text::_('COM_PESCWEBFORM_COL_FORM'); ?></th>
                        <th scope="col" class="w-1 d-none d-md-table-cell"><?php echo HTMLHelper::_('searchtools.sort', 'JGRID_HEADING_ID', 'a.id', $listDirn, $listOrder); ?></th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($this->items as $i => $item) :
                    $data    = (array) json_decode((string) $item->data, true);
                    $summary = [];

                    foreach ($data as $entry) {
                        if (($entry['value'] ?? '') !== '' && \count($summary) < 3) {
                            $summary[] = mb_strimwidth((string) $entry['value'], 0, 40, '…');
                        }
                    }

                    $link = Route::_('index.php?option=com_pescwebform&view=submission&id=' . (int) $item->id);
                    ?>
                    <tr class="row<?php echo $i % 2; ?>">
                        <td class="text-center"><?php echo HTMLHelper::_('grid.id', $i, $item->id, false, 'cid', 'cb', $item->reference); ?></td>
                        <td class="small"><?php echo HTMLHelper::_('date', $item->created, Text::_('DATE_FORMAT_LC6')); ?></td>
                        <th scope="row">
                            <a href="<?php echo $link; ?>"<?php echo $item->is_read ? '' : ' class="fw-bold"'; ?>><?php echo $this->escape(implode(' · ', $summary) ?: $item->reference); ?></a>
                            <?php if (!$item->is_read) : ?><span class="badge bg-info ms-1"><?php echo Text::_('COM_PESCWEBFORM_NEW'); ?></span><?php endif; ?>
                        </th>
                        <td class="d-none d-md-table-cell"><?php echo $this->escape((string) $item->form_title); ?></td>
                        <td class="d-none d-md-table-cell"><?php echo (int) $item->id; ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>

            <?php echo $this->pagination->getListFooter(); ?>
        <?php endif; ?>

        <input type="hidden" name="task" value="">
        <input type="hidden" name="boxchecked" value="0">
        <?php echo HTMLHelper::_('form.token'); ?>
    </div>
</form>
<?php echo CreditHelper::render(); ?>
<?php echo DonateHelper::render(); ?>
