<?php

namespace App\Repository;

use App\Entity\Categorie;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Categorie>
 */
class CategorieRepository extends ServiceEntityRepository
{
    private const ALIAS_CATEGORIE = 'c';
    private const JOIN_FORMATIONS = 'c.formations';
    private const ALIAS_FORMATIONS = 'f';
    private const JOIN_PLAYLIST = 'f.playlist';
    private const ALIAS_PLAYLIST = 'p';
    private const FIELD_CATEGORY_NAME = 'c.name';
    private const SORT_ASC = 'ASC';

    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Categorie::class);
    }

    public function add(Categorie $entity): void
    {
        $this->getEntityManager()->persist($entity);
        $this->getEntityManager()->flush();
    }

    public function remove(Categorie $entity): void
    {
        $this->getEntityManager()->remove($entity);
        $this->getEntityManager()->flush();
    }

    /**
     * Retourne la liste des categories des formations d'une playlist
     *
     * @return Categorie[]
     */
    public function findAllForOnePlaylist($idPlaylist): array
    {
        return $this->createQueryBuilder(self::ALIAS_CATEGORIE)
            ->join(self::JOIN_FORMATIONS, self::ALIAS_FORMATIONS)
            ->join(self::JOIN_PLAYLIST, self::ALIAS_PLAYLIST)
            ->where('p.id=:id')
            ->setParameter('id', $idPlaylist)
            ->orderBy(self::FIELD_CATEGORY_NAME, self::SORT_ASC)
            ->getQuery()
            ->getResult();
    }
}
