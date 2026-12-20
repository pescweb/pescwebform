<?php
namespace Joomla\CMS\Language { class Text { static function _($k){ return $k; } } }
namespace Joomla\CMS\Uri { class Uri { static function root($p=false){ return '/site'; } } }
namespace Joomla\CMS {
  class WA { function useStyle($n){ return $this; } function useScript($n){ return $this; } }
  class Doc { function getWebAssetManager(){ return new WA; } }
  class App { function getDocument(){ return new Doc; } }
  class Factory { static function getApplication(){ return new App; } }
}
namespace {
define('_JEXEC', 1);
require dirname(__DIR__) . '/src/admin/src/Helper/Pix.php';
require dirname(__DIR__) . '/src/admin/src/Helper/DonateHelper.php';
use PescWeb\Component\PescWebForm\Administrator\Helper\{DonateHelper, Pix};
$t = function ($n, $c) { echo ($c ? 'PASS' : 'FAIL') . " $n\n"; };
$h = DonateHelper::render();
$t('três botões (PayPal, Pix, Mercado Pago)', substr_count($h, 'btn btn-') >= 4 && strpos($h, 'paypal.com/donate') !== false && strpos($h, 'link.mercadopago.com.br/pescweb') !== false && strpos($h, 'data-pwf-toggle="pwf-pix"') !== false);
$t('links externos seguros', substr_count($h, 'rel="noopener"') === 2);
$t('QR com caminho da mídia', strpos($h, '/site/media/com_pescwebform/img/pix-qr.webp') !== false);
$t('chave e copia e cola presentes', strpos($h, 'vendas@pescweb.com') !== false && strpos($h, '000201') !== false);
preg_match('/data-pwf-copy="(0002[^"]+)"/', $h, $m); $p = html_entity_decode($m[1] ?? '');
$t('payload usado tal qual o do QR e com CRC válido', $p !== '' && Pix::crc16(substr($p, 0, -4)) === substr($p, -4) && strpos($p, 'MIRO BAIA') !== false);
$t('botão de ocultar', strpos($h, 'data-pwf-donate-close') !== false);
}
