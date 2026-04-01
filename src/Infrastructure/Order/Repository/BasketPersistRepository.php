<?php

namespace AsyncAmazonJp\Infrastructure\Order\Repository;

use AsyncAmazonJp\Infrastructure\CriteriaDto;
use AsyncAmazonJp\Infrastructure\Order\Criteria\SearchByUserCriteria;
use AsyncAmazonJp\Infrastructure\OrmCriteriaInterface;
use Doctrine\ORM\EntityManager;
use AsyncAmazonJp\Domain\Model\Basket;
use AsyncAmazonJp\Domain\Order\BasketRepository;
use AsyncAmazonJp\Infrastructure\PersisterRepository;

/**
 *
 * @author bits.JuanDiaz <juan.diaz@bitsamericas.com>
 * @copyright Copyright (c) 2023, Bits Americas S.A.S
 * @date 10/25/2023
 * @version 1.0.0
 */
class BasketPersistRepository extends PersisterRepository implements BasketRepository
{
    public function __construct(EntityManager $entityManager) {
        parent::__construct($entityManager);
    }

    public function save(Basket $basket): void
    {
        $this->entityManager()->persist($basket);
        $this->entityManager()->flush($basket);
    }


    public function findByUserId(string $userId): ?Basket
    {
       $criteria = new SearchByUserCriteria(new CriteriaDto(
           ['user', 'equals', '12']
       ));

        return $this->entityManager()->createQueryBuilder()
            ->addCriteria($criteria)
            ->getQuery()
            ->getResult();

    }

    public function findByCriteria(OrmCriteriaInterface $criteria) {

        $criteria->and();

    }

}