<?php

namespace App\Repository;

use App\Entity\BotUser;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\ORM\Query\Parameter;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<BotUser>
 */
class BotUserRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, BotUser::class);
    }

    //    /**
    //     * @return BotUser[] Returns an array of BotUser objects
    //     */
    //    public function findByExampleField($value): array
    //    {
    //        return $this->createQueryBuilder('b')
    //            ->andWhere('b.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->orderBy('b.id', 'ASC')
    //            ->setMaxResults(10)
    //            ->getQuery()
    //            ->getResult()
    //        ;
    //    }

    //    public function findOneBySomeField($value): ?BotUser
    //    {
    //        return $this->createQueryBuilder('b')
    //            ->andWhere('b.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->getQuery()
    //            ->getOneOrNullResult()
    //        ;
    //    }
    public function findOrCreate(BotUser $user): BotUser
    {

        $bot_user = $this
            ->getEntityManager()
            ->getRepository(BotUser::class)
            ->findOneBy(['id_user' => $user->getIdUser()]);

        if (!$bot_user) {
            $this->getEntityManager()->persist($user);
            $this->getEntityManager()->flush();
        }

        return $bot_user ?? $user;

    }
}
