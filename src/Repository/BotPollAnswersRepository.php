<?php

namespace App\Repository;

use App\Entity\BotPollAnswers;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<BotPollAnswers>
 */
class BotPollAnswersRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, BotPollAnswers::class);
    }

    //    /**
    //     * @return BotPollAnswers[] Returns an array of BotPollAnswers objects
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

    //    public function findOneBySomeField($value): ?BotPollAnswers
    //    {
    //        return $this->createQueryBuilder('b')
    //            ->andWhere('b.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->getQuery()
    //            ->getOneOrNullResult()
    //        ;
    //    }

    public function createOrUpdate(BotPollAnswers $botPollAnswers){
        $existing = $this->findOneBy(['id_poll'=> $botPollAnswers->getIdPoll()]);
        if($existing){
            $existing->setAnswerObject($botPollAnswers->getAnswerObject());
            $this->getEntityManager()->persist($existing);
        }else{
            $this->getEntityManager()->persist($botPollAnswers);
        }
        $this->getEntityManager()->flush();
        return $botPollAnswers;
    }
}
