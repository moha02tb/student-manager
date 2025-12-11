<?php

namespace App\Repository;

use App\Entity\Absence;
use App\Entity\Student;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\Tools\Pagination\Paginator;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Absence>
 */
class AbsenceRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Absence::class);
    }

    /**
     * Retourne les absences d'un étudiant via son email (ordre décroissant par date).
     *
     * @return Absence[]
     */
    public function findAbsencesByStudentEmail(string $email): array
    {
        return $this->createQueryBuilder('a')
            ->join('a.student', 's')
            ->where('s.email = :email')
            ->setParameter('email', $email)
            ->orderBy('a.date', 'DESC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Retourne une page d'absences (ordre décroissant par date).
     *
     * @return array{items: Absence[], total: int}
     */
    public function paginate(int $page, int $limit = 10): array
    {
        $qb = $this->createQueryBuilder('a')
            ->orderBy('a.date', 'DESC')
            ->setFirstResult(($page - 1) * $limit)
            ->setMaxResults($limit);

        $paginator = new Paginator($qb);

        return [
            'items' => iterator_to_array($paginator),
            'total' => $paginator->count(),
        ];
    }

    /**
     * Retourne une page d'absences pour un étudiant donné.
     *
     * @return array{items: Absence[], total: int}
     */
    public function paginateForStudent(Student $student, int $page, int $limit = 10): array
    {
        $qb = $this->createQueryBuilder('a')
            ->where('a.student = :student')
            ->setParameter('student', $student)
            ->orderBy('a.date', 'DESC')
            ->setFirstResult(($page - 1) * $limit)
            ->setMaxResults($limit);

        $paginator = new Paginator($qb);

        return [
            'items' => iterator_to_array($paginator),
            'total' => $paginator->count(),
        ];
    }

//    /**
//     * @return Absence[] Returns an array of Absence objects
//     */
//    public function findByExampleField($value): array
//    {
//        return $this->createQueryBuilder('a')
//            ->andWhere('a.exampleField = :val')
//            ->setParameter('val', $value)
//            ->orderBy('a.id', 'ASC')
//            ->setMaxResults(10)
//            ->getQuery()
//            ->getResult()
//        ;
//    }

//    public function findOneBySomeField($value): ?Absence
//    {
//        return $this->createQueryBuilder('a')
//            ->andWhere('a.exampleField = :val')
//            ->setParameter('val', $value)
//            ->getQuery()
//            ->getOneOrNullResult()
//        ;
//    }
}
