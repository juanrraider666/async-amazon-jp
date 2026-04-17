<?php

namespace AsyncAmazonJp\Context\Order\UI\Controller;

use AsyncAmazonJp\Domain\Bus\Command\CommandBus;
use AsyncAmazonJp\Infrastructure\Framework\IntranetBaseController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\RequestStack;

/**
 *
 * @author bits.JuanDiaz <juan.diaz@bitsamericas.com>
 * @copyright Copyright (c) 2023, Bits Americas S.A.S
 * @date 10/27/2023
 * @version 1.0.0
 */
class OrdersGetController extends IntranetBaseController
{

    public function __construct(RequestStack $requestStack, CommandBus $bus, private readonly string $cacheDir) {
        parent::__construct($requestStack, $bus);
    }

    public function __invoke()
    {
        dd($this->cacheDir);
       return $this->responseJson([
           'Raise Hand!',
       ]);
    }
}