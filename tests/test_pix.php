<?php
namespace { define('_JEXEC', 1);
require dirname(__DIR__) . '/src/admin/src/Helper/Pix.php';
use PescWeb\Component\PescWebForm\Administrator\Helper\Pix;
$t = function ($n, $c) { echo ($c ? 'PASS' : 'FAIL') . " $n\n"; };
$t('crc16 vetor padrão 29B1', Pix::crc16('123456789') === '29B1');
$p = Pix::payload('123e4567-e12b-12d1-a456-426655440000', 'Fulano de Tal', 'São Paulo');
$t('começa com 000201', str_starts_with($p, '000201'));
$t('tem br.gov.bcb.pix', str_contains($p, '0014br.gov.bcb.pix'));
$t('termina com 6304+CRC', preg_match('/6304[0-9A-F]{4}$/', $p) === 1);
$t('CRC confere', Pix::crc16(substr($p, 0, -4)) === substr($p, -4));
$t('nome sem acento, maiúsculo', str_contains($p, '5913FULANO DE TAL') && str_contains($p, '6009SAO PAULO'));
$t('chave no campo 01 com tamanho', str_contains($p, '0136123e4567-e12b-12d1-a456-426655440000'));
}
