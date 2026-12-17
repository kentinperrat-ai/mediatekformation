<?php

namespace App\Repository;

use App\Entity\Formation;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Formation>
 */
class FormationRepository extends ServiceEntityRepository
{
    private const ALIAS_FORMATION = 'f';
    private const ALIAS_TABLE = 't';
    private const ALIAS_PLAYLIST = 'p';
    private const FIELD_PUBLISHED_AT = 'f.publishedAt';
    private const PARAM_VALEUR = 'valeur';
    private const SORT_ASC = 'ASC';
    private const SORT_DESC = 'DESC';

    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Formation::class);
    }

    public function add(Formation $entity): void
    {
        $this->getEntityManager()->persist($entity);
        $this->getEntityManager()->flush();
    }

    public function remove(Formation $entity): void
    {
        $this->getEntityManager()->remove($entity);
        $this->getEntityManager()->flush();
    }

    /**
     * Retourne toutes les formations triees sur un champ
     *
     * @param type $champ
     * @param type $ordre
     * @param type $table si $champ dans une autre table
     * @return Formation[]
     */
    public function findAllOrderBy($champ, $ordre, $table = ""): array
    {
        if ($table == "") {
            return $this->createQueryBuilder(self::ALIAS_FORMATION)
                    ->orderBy('f.'.$champ, $ordre)
                    ->getQuery()
                    ->getResult();
        } else {
            return $this->createQueryBuilder(self::ALIAS_FORMATION)
                    ->join('f.'.$table, self::ALIAS_TABLE)
                    ->orderBy('t.'.$champ, $ordre)
                    ->getQuery()
                    ->getResult();
        }
    }

    /**
     * Enregistrements dont un champ contient une valeur
     * ou tous les enregistrements si la valeur est vide
     *
     * @param type $champ
     * @param type $valeur
     * @param type $table si $champ dans une autre table
     * @return Formation[]
     */
    public function findByContainValue($champ, $valeur, $table = ""): array
    {
        if ($valeur == "") {
            return $this->findAll();
        }
        if ($table == "") {
            return $this->createQueryBuilder(self::ALIAS_FORMATION)
                    ->where('f.'.$champ.' LIKE :valeur')
                    ->orderBy(self::FIELD_PUBLISHED_AT, self::SORT_DESC)
                    ->setParameter(self::PARAM_VALEUR, '%'.$valeur.'%')
                    ->getQuery()
                    ->getResult();
        } else {
            return $this->createQueryBuilder(self::ALIAS_FORMATION)
                    ->join('f.'.$table, self::ALIAS_TABLE)
                    ->where('t.'.$champ.' LIKE :valeur')
                    ->orderBy(self::FIELD_PUBLISHED_AT, self::SORT_DESC)
                    ->setParameter(self::PARAM_VALEUR, '%'.$valeur.'%')
                    ->getQuery()
                    ->getResult();
        }
    }

    /**
     * Retourne les n formations les plus recentes
     *
     * @param type $nb
     * @return Formation[]
     */
    public function findAllLasted($nb): array
    {
        return $this->createQueryBuilder(self::ALIAS_FORMATION)
                ->orderBy(self::FIELD_PUBLISHED_AT, self::SORT_DESC)
                ->setMaxResults($nb)
                ->getQuery()
                ->getResult();
    }

    /**
     * Retourne la liste des formations d'une playlist
     *
     * @param type $idPlaylist
     * @return array
     */
    public function findAllForOnePlaylist($idPlaylist): array
    {
        return $this->createQueryBuilder(self::ALIAS_FORMATION)
                ->join('f.playlist', self::ALIAS_PLAYLIST)
                ->where('p.id=:id')
                ->setParameter('id', $idPlaylist)
                ->orderBy(self::FIELD_PUBLISHED_AT, self::SORT_ASC)
                ->getQuery()
                ->getResult();
    }
}
