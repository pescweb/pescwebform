<?php

/**
 * @package     PescWebForm
 * @copyright   (C) 2026 PescWeb - https://pescweb.com
 * @license     GNU General Public License version 2 or later
 */

namespace PescWeb\Component\PescWebForm\Administrator\Helper;

\defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Uri\Uri;

/**
 * Cartão de apoio ao projeto, exibido só no administrador (abaixo do crédito).
 * Os dados abaixo são de recebimento do desenvolvedor. O que ficar vazio não aparece.
 */
final class DonateHelper
{
    /** Chave Pix (aqui, um e-mail). */
    private const PIX_KEY = 'vendas@pescweb.com';

    /** Pix Copia e Cola EXATAMENTE como gerado pelo Mercado Pago (o mesmo conteúdo do QR). */
    private const PIX_PAYLOAD = '00020126400014br.gov.bcb.pix0118vendas@pescweb.com5204000053039865802BR5909MIRO BAIA6009Sao Paulo610901227-20062220518daqr1155523230289663044FB5';

    /** Alternativa: sem PIX_PAYLOAD, o código é gerado com nome (até 25 letras) e cidade (até 15). */
    private const PIX_NAME = '';
    private const PIX_CITY = '';

    private const PAYPAL_URL = 'https://www.paypal.com/donate?token=YQFrUndOWdkbHeKYAfAMaW4MeNFnhb80KlTaVqooCsKweoU-hh9OlBAQb_VTfQTRPKPQvOZwtANGmP3T';

    private const MERCADOPAGO_URL = 'https://link.mercadopago.com.br/pescweb';

    /** Imagem do QR do Pix, dentro de media/com_pescwebform/img/. Vazio = sem imagem. */
    private const PIX_QR_IMAGE = 'pix-qr.webp';

    private static function https(string $url): string
    {
        $url = trim($url);

        return preg_match('#^https://#i', $url) ? $url : '';
    }

    public static function render(): string
    {
        $key    = trim(self::PIX_KEY);
        $paypal = self::https(self::PAYPAL_URL);
        $mp     = self::https(self::MERCADOPAGO_URL);

        if ($key === '' && $paypal === '' && $mp === '') {
            return '';
        }

        $wa = Factory::getApplication()->getDocument()->getWebAssetManager();
        $wa->useStyle('com_pescwebform.admin')->useScript('com_pescwebform.admin');

        $e = static fn ($s): string => htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8');

        $html  = '<div class="pwf-donate card my-3" data-pwf-donate role="complementary" aria-label="' . $e(Text::_('COM_PESCWEBFORM_DONATE_TITLE')) . '">';
        $html .= '<div class="card-body d-flex flex-wrap align-items-center gap-3">';
        $html .= '<span class="pwf-donate-heart" aria-hidden="true">&#10084;</span>';
        $html .= '<div class="flex-grow-1"><strong>' . $e(Text::_('COM_PESCWEBFORM_DONATE_TITLE')) . '</strong>';
        $html .= '<div class="small">' . $e(Text::_('COM_PESCWEBFORM_DONATE_TEXT')) . '</div></div>';
        $html .= '<div class="d-flex flex-wrap align-items-center gap-2">';

        if ($paypal !== '') {
            $html .= '<a class="btn btn-primary" href="' . $e($paypal) . '" target="_blank" rel="noopener">' . $e(Text::_('COM_PESCWEBFORM_DONATE_PAYPAL')) . '</a>';
        }

        if ($key !== '') {
            $html .= '<button type="button" class="btn btn-success" data-pwf-toggle="pwf-pix">' . $e(Text::_('COM_PESCWEBFORM_DONATE_PIX')) . '</button>';
        }

        if ($mp !== '') {
            $html .= '<a class="btn btn-info" href="' . $e($mp) . '" target="_blank" rel="noopener">' . $e(Text::_('COM_PESCWEBFORM_DONATE_MERCADOPAGO')) . '</a>';
        }

        $html .= '<button type="button" class="btn-close" data-pwf-donate-close title="' . $e(Text::_('COM_PESCWEBFORM_DONATE_CLOSE')) . '" aria-label="' . $e(Text::_('COM_PESCWEBFORM_DONATE_CLOSE')) . '"></button>';
        $html .= '</div></div>';

        if ($key !== '') {
            $payload = trim(self::PIX_PAYLOAD);

            if ($payload === '' && trim(self::PIX_NAME) !== '' && trim(self::PIX_CITY) !== '') {
                $payload = Pix::payload($key, self::PIX_NAME, self::PIX_CITY);
            }

            $copied = $e(Text::_('COM_PESCWEBFORM_DONATE_COPIED'));
            $copy   = $e(Text::_('COM_PESCWEBFORM_DONATE_COPY'));

            $html .= '<div class="pwf-pix card-body border-top" id="pwf-pix" hidden><div class="d-flex flex-wrap gap-4 align-items-start">';

            if (self::PIX_QR_IMAGE !== '') {
                $html .= '<figure class="pwf-pix-qr m-0 text-center"><img src="' . $e(Uri::root(true) . '/media/com_pescwebform/img/' . self::PIX_QR_IMAGE) . '" width="200" height="200" alt="' . $e(Text::_('COM_PESCWEBFORM_DONATE_QR_ALT')) . '">'
                    . '<figcaption class="small text-muted mt-1">' . $e(Text::_('COM_PESCWEBFORM_DONATE_PIX_SCAN')) . '</figcaption></figure>';
            }

            $html .= '<div class="flex-grow-1" style="min-width:260px"><div class="mb-3"><span class="small text-muted">' . $e(Text::_('COM_PESCWEBFORM_DONATE_PIX_KEY')) . '</span><br>'
                . '<code class="user-select-all">' . $e($key) . '</code> '
                . '<button type="button" class="btn btn-sm btn-outline-secondary" data-pwf-copy="' . $e($key) . '" data-copied="' . $copied . '">' . $copy . '</button></div>';

            if ($payload !== '') {
                $html .= '<div><span class="small text-muted">' . $e(Text::_('COM_PESCWEBFORM_DONATE_PIX_PASTE')) . '</span><br>'
                    . '<code class="pwf-pix-code user-select-all">' . $e($payload) . '</code> '
                    . '<button type="button" class="btn btn-sm btn-outline-secondary" data-pwf-copy="' . $e($payload) . '" data-copied="' . $copied . '">' . $copy . '</button></div>';
            }

            $html .= '</div></div></div>';
        }

        return $html . '</div>';
    }
}
