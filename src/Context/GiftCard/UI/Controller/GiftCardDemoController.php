<?php

declare(strict_types=1);

namespace AsyncAmazonJp\Context\GiftCard\UI\Controller;

use AsyncAmazonJp\Infrastructure\Framework\IntranetBaseController;
use Symfony\Component\HttpFoundation\Response;

/**
 *
 * Controlador de ejemplo que renderiza una vista con los web components de wc-frontend.
 *
 * @author bits.JuanDiaz <juan.diaz@bitsamericas.com>
 */
final class GiftCardDemoController extends IntranetBaseController
{
    public function __invoke(): Response
    {
        return $this->render('giftcard/demo.html.twig');
    }
}

