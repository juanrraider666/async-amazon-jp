<?php

declare(strict_types=1);

namespace AsyncAmazonJp\Application\GiftCard\Command;

use AsyncAmazonJp\Domain\Bus\Command\CommandHandler;
use AsyncAmazonJp\Domain\GiftCard\Repository\GiftCardRepository;
use AsyncAmazonJp\Domain\GiftCard\Service\GiftCardProviderInterface;

/**
 *
 * Handler de aplicación que orquesta la compra de una GiftCard.
 *
 * @author bits.JuanDiaz <juan.diaz@bitsamericas.com>
 */
final readonly class PurchaseGiftCardHandler implements CommandHandler
{
    public function __construct(
        private GiftCardProviderInterface $giftCardProvider,
        private GiftCardRepository $giftCardRepository,
    ) {
    }

    public function __invoke(PurchaseGiftCardCommand $command): void
    {
        $giftCard = $this->giftCardProvider->purchaseGiftCard(
            $command->amount,
            $command->currency,
            $command->externalReference,
        );

        $this->giftCardRepository->save($giftCard);
    }
}

