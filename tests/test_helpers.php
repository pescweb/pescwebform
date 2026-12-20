<?php
namespace Joomla\CMS\Component { class ComponentHelper { public static function filterText($t){ return strip_tags($t,'<p><b><a>'); } } }
namespace { define('_JEXEC',1);
require ''.dirname(__DIR__).'/src/admin/src/Helper/Validators.php';
require ''.dirname(__DIR__).'/src/admin/src/Helper/FormHelper.php';
use PescWeb\Component\PescWebForm\Administrator\Helper\{Validators as V, FormHelper as F};
$t=function($n,$ok){ echo ($ok?'PASS':'FAIL')." $n\n"; };
$t('cpf valido', V::cpf('529.982.247-25')); $t('cpf invalido', !V::cpf('529.982.247-26')); $t('cpf repetido', !V::cpf('111.111.111-11'));
$t('cnpj valido', V::cnpj('11.222.333/0001-81')); $t('cnpj invalido', !V::cnpj('11.222.333/0001-82'));
$t('cep', V::cep('41.800-000') && !V::cep('1234'));
$t('phone', V::phone('(71) 99999-9999') && V::phone('+55 71 99116-2464') && !V::phone('abc123'));
$t('date', V::date('2026-12-19') && !V::date('2026-02-30'));
$t('slug', V::slug('Já efetuou o pagamento?')==='ja_efetuou_o_pagamento');
$f=F::sanitizeFields(json_encode([
 ['type'=>'text','label'=>'Nome Completo','required'=>1],
 ['type'=>'text','label'=>'Nome Completo'],
 ['type'=>'select','label'=>'Cor','options'=>"Azul\nAzul\n<b>Verde</b>\n"],
 ['type'=>'evil','label'=>'x'],
 ['type'=>'content','label'=>'Aviso','text'=>'<p>oi</p><script>alert(1)</script>'],
]));
$t('4 campos validos', count($f)===4);
$t('nomes unicos', $f[0]['name']==='nome_completo' && $f[1]['name']==='nome_completo_2');
$t('options limpas', $f[2]['options']===['Azul','Verde']);
$t('content filtrado', strpos($f[3]['text'],'<script')===false);
$p=F::sanitizeParams(['email_to'=>'a@b.com','rate_limit'=>'abc','redirect_url'=>'javascript:alert(1)','upload_extensions'=>'PDF, jpg;php','upload_maxsize'=>999,'hack'=>1]);
$t('params', $p['rate_limit']===0 && $p['redirect_url']==='' && $p['upload_extensions']==='pdf,jpg,php' && $p['upload_maxsize']===100 && !isset($p['hack']));
}
