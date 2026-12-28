<?php

/**
 * @package     PescWebForm
 * @copyright   (C) 2026 PescWeb - https://pescweb.com
 * @license     GNU General Public License version 2 or later
 */

\defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\Installer\InstallerAdapter;
use Joomla\CMS\Installer\InstallerScriptInterface;
use Joomla\Database\DatabaseInterface;

return new class () implements InstallerScriptInterface {
    private const MIN_PHP    = '8.1.0';
    private const MIN_JOOMLA = '5.0.0';

    public function install(InstallerAdapter $adapter): bool
    {
        return true;
    }

    public function update(InstallerAdapter $adapter): bool
    {
        return true;
    }

    public function preflight(string $type, InstallerAdapter $adapter): bool
    {
        if ($type === 'uninstall') {
            return true;
        }

        if (version_compare(PHP_VERSION, self::MIN_PHP, '<')) {
            Factory::getApplication()->enqueueMessage('PescWebForm requires PHP ' . self::MIN_PHP . ' or higher.', 'error');

            return false;
        }

        if (version_compare(JVERSION, self::MIN_JOOMLA, '<')) {
            Factory::getApplication()->enqueueMessage('PescWebForm requires Joomla ' . self::MIN_JOOMLA . ' or higher.', 'error');

            return false;
        }

        return true;
    }

    public function postflight(string $type, InstallerAdapter $adapter): bool
    {
        return true;
    }

    /**
     * Por padrão os dados (formulários, envios e anexos) são MANTIDOS ao desinstalar,
     * para que reinstalar não apague nada. Só são removidos se a opção
     * "Apagar todos os dados ao desinstalar" estiver ligada nas Opções do componente.
     */
    public function uninstall(InstallerAdapter $adapter): bool
    {
        try {
            $db     = Factory::getContainer()->get(DatabaseInterface::class);
            $params = (string) $db->setQuery(
                $db->getQuery(true)
                    ->select($db->quoteName('params'))
                    ->from($db->quoteName('#__extensions'))
                    ->where($db->quoteName('type') . ' = ' . $db->quote('component'))
                    ->where($db->quoteName('element') . ' = ' . $db->quote('com_pescwebform'))
            )->loadResult();

            $options = json_decode($params, true);

            if (empty($options['delete_data'])) {
                return true;
            }

            $db->setQuery('DROP TABLE IF EXISTS ' . $db->quoteName('#__pescwebform_submissions'))->execute();
            $db->setQuery('DROP TABLE IF EXISTS ' . $db->quoteName('#__pescwebform_forms'))->execute();

            $this->removeDir(JPATH_ROOT . '/media/com_pescwebform_uploads');
        } catch (\Throwable $e) {
            // Nunca derrubar a desinstalação por causa da limpeza de dados.
            Factory::getApplication()->enqueueMessage('PescWebForm: data cleanup skipped (' . $e->getMessage() . ')', 'warning');
        }

        return true;
    }

    private function removeDir(string $dir): void
    {
        if (!is_dir($dir)) {
            return;
        }

        $items = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($dir, \FilesystemIterator::SKIP_DOTS),
            \RecursiveIteratorIterator::CHILD_FIRST
        );

        foreach ($items as $item) {
            $item->isDir() && !$item->isLink() ? @rmdir($item->getPathname()) : @unlink($item->getPathname());
        }

        @rmdir($dir);
    }
};
