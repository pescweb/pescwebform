<?php
namespace Joomla\CMS\Installer { class InstallerAdapter {} interface InstallerScriptInterface {} }
namespace Joomla\Database { interface DatabaseInterface {} }
namespace Joomla\CMS {
  class FakeQuery { function select($x){return $this;} function from($x){return $this;} function where($x){return $this;} function __toString(){ return 'SELECT'; } }
  class FakeDb implements \Joomla\Database\DatabaseInterface {
    public $params = ''; public $executed = []; private $last = '';
    function getQuery($n = false){ return new FakeQuery; }
    function quoteName($n){ return "`$n`"; } function quote($v){ return "'$v'"; }
    function setQuery($q){ $this->last = (string) $q; return $this; }
    function loadResult(){ return $this->params; }
    function execute(){ $this->executed[] = $this->last; return true; }
  }
  class FakeApp { public $messages = []; function enqueueMessage($m, $t = 'message'){ $this->messages[] = [$t, $m]; } }
  class Factory {
    public static $db; public static $app;
    static function getContainer(){ return new class { function get($c){ return Factory::$db; } }; }
    static function getApplication(){ return Factory::$app; }
  }
}
namespace {
define('_JEXEC', 1); define('JVERSION', '6.2.2');
$root = sys_get_temp_dir() . '/pwf_script_test_' . getmypid(); define('JPATH_ROOT', $root);
$t = function ($n, $c) { echo ($c ? 'PASS' : 'FAIL') . " $n\n"; };
$mk = function () use ($root) { @mkdir($root . '/media/com_pescwebform_uploads/sub', 0777, true); file_put_contents($root . '/media/com_pescwebform_uploads/a.dat', 'x'); file_put_contents($root . '/media/com_pescwebform_uploads/sub/b.dat', 'y'); };
$script = require dirname(__DIR__) . '/src/script.php';
$adapter = new \Joomla\CMS\Installer\InstallerAdapter;
\Joomla\CMS\Factory::$app = new \Joomla\CMS\FakeApp;

$t('preflight ok no ambiente atual', $script->preflight('install', $adapter) === true);
$t('preflight não bloqueia a desinstalação', $script->preflight('uninstall', $adapter) === true);

// 1) padrão (opção nunca salva): nada é apagado
$db = \Joomla\CMS\Factory::$db = new \Joomla\CMS\FakeDb; $db->params = ''; $mk();
$script->uninstall($adapter);
$t('padrão: tabelas mantidas', $db->executed === []);
$t('padrão: anexos mantidos', is_file($root . '/media/com_pescwebform_uploads/a.dat'));

// 2) opção explicitamente desligada
$db = \Joomla\CMS\Factory::$db = new \Joomla\CMS\FakeDb; $db->params = '{"delete_data":0}';
$script->uninstall($adapter);
$t('opção desligada: nada apagado', $db->executed === [] && is_file($root . '/media/com_pescwebform_uploads/sub/b.dat'));

// 3) opção ligada
$db = \Joomla\CMS\Factory::$db = new \Joomla\CMS\FakeDb; $db->params = '{"delete_data":"1"}';
$script->uninstall($adapter);
$t('ligada: as duas tabelas apagadas (envios primeiro)', count($db->executed) === 2 && strpos($db->executed[0], 'submissions') !== false && strpos($db->executed[1], '_forms') !== false);
$t('ligada: pasta de anexos removida por inteiro', !is_dir($root . '/media/com_pescwebform_uploads'));

// 4) erro no banco não derruba a desinstalação
$db = \Joomla\CMS\Factory::$db = new class extends \Joomla\CMS\FakeDb { function loadResult(){ throw new \RuntimeException('boom'); } };
$t('erro no banco: desinstalação continua', $script->uninstall($adapter) === true);
@rmdir($root . '/media'); @rmdir($root);
}
