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
?>
<form action="<?php echo Route::_('index.php?option=com_pescwebform&task=forms.import'); ?>" method="post" enctype="multipart/form-data" name="adminForm" id="adminForm">
    <div class="card">
        <div class="card-body">
            <p><?php echo Text::_('COM_PESCWEBFORM_IMPORT_DESC'); ?></p>
            <div class="mb-3">
                <label class="form-label" for="import_file"><?php echo Text::_('COM_PESCWEBFORM_IMPORT_FILE'); ?></label>
                <input type="file" class="form-control" name="import_file" id="import_file" accept=".json,application/json" required>
            </div>
            <button type="submit" class="btn btn-primary"><?php echo Text::_('COM_PESCWEBFORM_IMPORT'); ?></button>
        </div>
    </div>
    <?php echo HTMLHelper::_('form.token'); ?>
</form>
<?php echo CreditHelper::render(); ?>
