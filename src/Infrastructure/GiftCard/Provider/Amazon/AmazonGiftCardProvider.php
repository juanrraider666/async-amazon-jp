<?php

declare(strict_types=1);

namespace AsyncAmazonJp\Infrastructure\GiftCard\Provider\Amazon;

use AsyncAmazonJp\Domain\GiftCard\Model\GiftCard;
use AsyncAmazonJp\Domain\GiftCard\Repository\GiftCardRepository;
use AsyncAmazonJp\Domain\GiftCard\Service\GiftCardProviderInterface;
use AsyncAmazonJp\Domain\GiftCard\ValueObject\Amount;
use AsyncAmazonJp\Domain\GiftCard\ValueObject\Currency;
use AsyncAmazonJp\Domain\GiftCard\ValueObject\ExternalReference;
use AsyncAmazonJp\Domain\GiftCard\ValueObject\GiftCardId;

/**
 *
 * Implementación de GiftCardProviderInterface para Amazon Incentives API.
 *
 * @author bits.JuanDiaz <juan.diaz@bitsamericas.com>
 */
final readonly class AmazonGiftCardProvider implements GiftCardProviderInterface
{
    public function __construct(
        private AmazonGiftCardClient $client,
        private AmazonGiftCardMapper $mapper,
        private GiftCardRepository $giftCardRepository,
    ) {
    }

    public function purchaseGiftCard(
        Amount $amount,
        Currency $currency,
        ?ExternalReference $externalReference = null
    ): GiftCard {
        $payload = [
            'creationRequestId' => (string) \AsyncAmazonJp\Domain\ValueObject\Uuid::random(),
            'amount' => [
                'currencyCode' => (string) $currency,
                'value' => $amount->getValue(),
            ],
            'partnerId' => $this->clientPartnerId(),
        ];

        if (null !== $externalReference) {
            $payload['externalReference'] = $externalReference->getValue();
        }

        $response = $this->client->createGiftCard($payload);

        return $this->mapper->fromCreateGiftCardResponse($response, $externalReference);
    }

    public function getGiftCardStatus(GiftCardId $giftCardId): GiftCard
    {
        $existing = $this->giftCardRepository->findById($giftCardId);

        if (null === $existing) {
            throw new \RuntimeException(sprintf('GiftCard <%s> not found.', (string) $giftCardId));
        }

        $payload = [
            'giftCardId' => (string) $giftCardId,
        ];

        $response = $this->client->getGiftCardActivity($payload);

        return $this->mapper->fromGetGiftCardActivityResponse($response, $existing);
    }

    private function clientPartnerId(): string
    {
        // Se mantiene el partnerId en el cliente; aquí solo lo reutilizamos.
        $ref = new \ReflectionClass($this->client);
        $property = $ref->getProperty('partnerId');

        return (string) $property->getValue($this->client);
    }
}

