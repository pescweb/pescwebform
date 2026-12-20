<?php
namespace Joomla\CMS\Language { class Text { static function _($k){return $k;} static function sprintf($k,...$a){return $k.':'.implode('|',$a);} } }
namespace Joomla\CMS\Date { class Date {} }
namespace Joomla\CMS\Factory_ {}
namespace Joomla\CMS { class Factory {} }
namespace Joomla\CMS\Log { class Log { const ALL=1; const WARNING=2; } }
namespace Joomla\CMS\Mail { interface MailerFactoryInterface {} }
namespace Joomla\CMS\MVC\Model { class BaseDatabaseModel {} }
namespace Joomla\Database { class ParameterType { const INTEGER='int'; } }
namespace Joomla\Registry { class Registry {} }
namespace Joomla\CMS\Component { class ComponentHelper { static function filterText($t){return strip_tags($t);} } }
namespace {
define('_JEXEC',1); define('JPATH_ROOT','/tmp');
$base=dirname(__DIR__).'/src/';
require $base.'admin/src/Helper/Validators.php'; require $base.'admin/src/Helper/FormHelper.php'; require $base.'admin/src/Helper/UploadHelper.php';
require $base.'site/src/Model/FormModel.php'; require $base.'site/src/Helper/FieldRenderer.php';
use PescWeb\Component\PescWebForm\Site\Model\FormModel; use PescWeb\Component\PescWebForm\Site\Helper\FieldRenderer;
$m=new FormModel; $rm=new ReflectionMethod($m,'validateValue'); $rm->setAccessible(true);
$errs=function() use($m){ $p=new ReflectionProperty($m,'formErrors'); $p->setAccessible(true); $e=$p->getValue($m); $p->setValue($m,[]); return $e; };
$f=fn($type,$extra=[])=>array_merge(['type'=>$type,'label'=>'L','name'=>'n','required'=>false,'placeholder'=>'','help'=>'','options'=>[],'text'=>''],$extra);
$t=function($n,$c){echo ($c?'PASS':'FAIL')." $n\n";};
$t('obrigatorio vazio', $rm->invoke($m,$f('text',['required'=>true]),'  ')===null && count($errs())===1);
$t('opcional vazio', $rm->invoke($m,$f('text'),'')==='' && !$errs());
$t('email ok', $rm->invoke($m,$f('email'),' a@b.com ')==='a@b.com' && !$errs());
$t('email ruim', $rm->invoke($m,$f('email'),'abc')===null && count($errs())===1);
$t('cpf ok', $rm->invoke($m,$f('cpf'),'529.982.247-25')==='529.982.247-25' && !$errs());
$t('cpf ruim', $rm->invoke($m,$f('cpf'),'123.456.789-00')===null && count($errs())===1);
$t('cnpj ok', $rm->invoke($m,$f('cnpj'),'11.222.333/0001-81')!==null && !$errs());
$t('tel ok', $rm->invoke($m,$f('tel'),'(71) 99116-2464')!==null && !$errs());
$t('numero ruim', $rm->invoke($m,$f('number'),'12a')===null && count($errs())===1);
$t('data ok', $rm->invoke($m,$f('date'),'2026-12-19')==='2026-12-19' && !$errs());
$t('select fora da lista', $rm->invoke($m,$f('select',['options'=>['A','B']]),'C')===null && count($errs())===1);
$t('radio valido', $rm->invoke($m,$f('radio',['options'=>['PIX','Cartao']]),'PIX')==='PIX' && !$errs());
$t('checkboxes filtra', $rm->invoke($m,$f('checkboxes',['options'=>['A','B','C']]),['A','X','C'])==='A, C' && !$errs());
$t('checkboxes obrigatorio vazio', $rm->invoke($m,$f('checkboxes',['required'=>true,'options'=>['A']]),[])===null && count($errs())===1);
$t('array em campo texto ignorado', $rm->invoke($m,$f('text',['required'=>true]),['x'])===null && count($errs())===1);
$html=FieldRenderer::render($f('text',['label'=>'<script>x</script>','name'=>'a','placeholder'=>'"><img src=x>','required'=>true]),'"><b>');
$t('render escapa', strpos($html,'<script>')===false && strpos($html,'<img')===false && strpos($html,'"><b>')===false && strpos($html,'required')!==false);
$html=FieldRenderer::render($f('checkboxes',['name'=>'c','options'=>['A','B']]),['B']);
$t('render checkboxes marcado', preg_match('/value="B" checked/',$html) && !preg_match('/value="A" checked/',$html));
$html=FieldRenderer::render($f('radio',['name'=>'r','options'=>['PIX']]),'PIX');
$t('render radio', strpos($html,'type="radio"')!==false && strpos($html,'checked')!==false);
$html=FieldRenderer::render($f('select',['name'=>'s','options'=>['A']]),'A');
$t('render select', strpos($html,'selected')!==false);
}
