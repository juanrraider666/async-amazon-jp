<?php

declare(strict_types=1);

namespace AsyncAmazonJp\Infrastructure\GiftCard\Repository;

use AsyncAmazonJp\Domain\GiftCard\Model\GiftCard;
use AsyncAmazonJp\Domain\GiftCard\Repository\GiftCardRepository;
use AsyncAmazonJp\Domain\GiftCard\ValueObject\GiftCardId;
use AsyncAmazonJp\Infrastructure\PersisterRepository;
use Doctrine\ORM\EntityManager;

/**
 *
 * Implementación de GiftCardRepository usando Doctrine ORM.
 *
 * @author bits.JuanDiaz <juan.diaz@bitsamericas.com>
 */
final class DoctrineGiftCardRepository extends PersisterRepository implements GiftCardRepository
{
    public function __construct(EntityManager $entityManager)
    {
        parent::__construct($entityManager);
    }

    public function save(GiftCard $giftCard): void
    {
        $this->entityManager()->persist($giftCard);
        $this->entityManager()->flush($giftCard);
    }

    public function findById(GiftCardId $id): ?GiftCard
    {
        return $this->entityManager()->find(GiftCard::class, (string) $id);
    }
}

