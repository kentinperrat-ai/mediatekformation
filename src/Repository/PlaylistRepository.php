<?php

namespace App\Repository;

use App\Entity\Playlist;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Playlist>
 */
class PlaylistRepository extends ServiceEntityRepository
{
    private const ALIAS_PLAYLIST = 'p';
    private const ALIAS_FORMATIONS = 'f';
    private const ALIAS_CATEGORIES = 'c';
    private const FIELD_PLAYLIST_ID = 'p.id';
    private const FIELD_PLAYLIST_NAME = 'p.name';
    private const JOIN_FORMATIONS = 'p.formations';
    private const JOIN_CATEGORIES = 'f.categories';
    private const SORT_ASC = 'ASC';

    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Playlist::class);
    }

    public function add(Playlist $entity): void
    {
        $this->getEntityManager()->persist($entity);
        $this->getEntityManager()->flush();
    }

    public function remove(Playlist $entity): void
    {
        $this->getEntityManager()->remove($entity);
        $this->getEntityManager()->flush();
    }

    /**
     * Retourne toutes les playlists triees sur le nom de la playlist
     *
     * @return Playlist[]
     */
    public function findAllOrderByName(string $ordre): array
    {
        return $this->createQueryBuilder(self::ALIAS_PLAYLIST)
            ->leftJoin(self::JOIN_FORMATIONS, self::ALIAS_FORMATIONS)
            ->groupBy(self::FIELD_PLAYLIST_ID)
            ->orderBy(self::FIELD_PLAYLIST_NAME, $ordre)
            ->getQuery()
            ->getResult();
    }

    
    /**
    * Retourne toutes les playlists triées sur le nombre de formations
    *
    * @return Playlist[]
    */
     public function findAllOrderByNbFormations(string $ordre): array
     {
         return $this->createQueryBuilder('p')
             ->leftJoin('p.formations', 'f')
             ->groupBy('p.id')
             ->orderBy('COUNT(f.id)', $ordre)
             ->addOrderBy('p.name', 'ASC')
             ->getQuery()
             ->getResult();
     }

    /**
     * Enregistrements dont un champ contient une valeur
     * ou tous les enregistrements si la valeur est vide
     *
     * @return Playlist[]
     */
    public function findByContainValue(string $champ, ?string $valeur, string $table = ''): array
    {
        if ($valeur === null || $valeur === '') {
            return $this->findAllOrderByName(self::SORT_ASC);
        }

        if ($table === '') {
            return $this->createQueryBuilder(self::ALIAS_PLAYLIST)
                ->leftJoin(self::JOIN_FORMATIONS, self::ALIAS_FORMATIONS)
                ->where(self::ALIAS_PLAYLIST . '.' . $champ . ' LIKE :valeur')
                ->setParameter('valeur', '%' . $valeur . '%')
                ->groupBy(self::FIELD_PLAYLIST_ID)
                ->orderBy(self::FIELD_PLAYLIST_NAME, self::SORT_ASC)
                ->getQuery()
                ->getResult();
        }

        return $this->createQueryBuilder(self::ALIAS_PLAYLIST)
            ->leftJoin(self::JOIN_FORMATIONS, self::ALIAS_FORMATIONS)
            ->leftJoin(self::JOIN_CATEGORIES, self::ALIAS_CATEGORIES)
            ->where(self::ALIAS_CATEGORIES . '.' . $champ . ' LIKE :valeur')
            ->setParameter('valeur', '%' . $valeur . '%')
            ->groupBy(self::FIELD_PLAYLIST_ID)
            ->orderBy(self::FIELD_PLAYLIST_NAME, self::SORT_ASC)
            ->getQuery()
            ->getResult();
    }
}