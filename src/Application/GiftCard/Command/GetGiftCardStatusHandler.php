<?php

declare(strict_types=1);

namespace AsyncAmazonJp\Application\GiftCard\Command;

use AsyncAmazonJp\Domain\Bus\Command\CommandHandler;
use AsyncAmazonJp\Domain\GiftCard\Repository\GiftCardRepository;
use AsyncAmazonJp\Domain\GiftCard\Service\GiftCardProviderInterface;

/**
 *
 * Handler de aplicación para sincronizar y devolver el estado de una GiftCard.
 *
 * @author bits.JuanDiaz <juan.diaz@bitsamericas.com>
 */
final readonly class GetGiftCardStatusHandler implements CommandHandler
{
    public function __construct(
        private GiftCardProviderInterface $giftCardProvider,
        private GiftCardRepository $giftCardRepository,
    ) {
    }

    public function __invoke(GetGiftCardStatusCommand $command): void
    {
        $giftCard = $this->giftCardProvider->getGiftCardStatus($command->giftCardId);

        $this->giftCardRepository->save($giftCard);
    }
}

