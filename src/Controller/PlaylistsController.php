<?php

namespace App\Controller;

use App\Repository\CategorieRepository;
use App\Repository\FormationRepository;
use App\Repository\PlaylistRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

/**
 * Description of PlaylistsController
 *
 * @author emds
 */
class PlaylistsController extends AbstractController
{
    private const PLAYLISTS_TEMPLATE = 'pages/playlists.html.twig';
    private const PLAYLIST_TEMPLATE = 'pages/playlist.html.twig';
    private const PLAYLISTS_ROUTE_PATH = '/playlists';
    private const PLAYLISTS_ROUTE_NAME = 'playlists';
    private const SORT_ASC = 'ASC';
    private const VIEW_PLAYLISTS = 'playlists';
    private const VIEW_CATEGORIES = 'categories';

    private PlaylistRepository $playlistRepository;
    private FormationRepository $formationRepository;
    private CategorieRepository $categorieRepository;

    public function __construct(
        PlaylistRepository $playlistRepository,
        CategorieRepository $categorieRepository,
        FormationRepository $formationRepository
    ) {
        $this->playlistRepository = $playlistRepository;
        $this->categorieRepository = $categorieRepository;
        $this->formationRepository = $formationRepository;
    }

    #[Route(self::PLAYLISTS_ROUTE_PATH, name: self::PLAYLISTS_ROUTE_NAME)]
    public function index(): Response
    {
        $playlists = $this->playlistRepository->findAllOrderByName(self::SORT_ASC);
        $categories = $this->categorieRepository->findAll();

        return $this->render(self::PLAYLISTS_TEMPLATE, [
            self::VIEW_PLAYLISTS => $playlists,
            self::VIEW_CATEGORIES => $categories,
        ]);
    }

    #[Route('/playlists/tri/{champ}/{ordre}', name: 'playlists.sort')]
    public function sort(string $champ, string $ordre): Response
    {
        if ($champ === 'name') {
            $playlists = $this->playlistRepository->findAllOrderByName($ordre);
        } elseif ($champ === 'nbformations') {
            $playlists = $this->playlistRepository->findAllOrderByNbFormations($ordre);
        } else {
            $playlists = $this->playlistRepository->findAllOrderByName(self::SORT_ASC);
        }

        $categories = $this->categorieRepository->findAll();

        return $this->render(self::PLAYLISTS_TEMPLATE, [
            self::VIEW_PLAYLISTS => $playlists,
            self::VIEW_CATEGORIES => $categories,
        ]);
    }

    #[Route('/playlists/recherche/{champ}/{table}', name: 'playlists.findallcontain')]
    public function findAllContain(string $champ, Request $request, string $table = ''): Response
    {
        $valeur = (string) ($request->get('recherche') ?? '');
        $playlists = $this->playlistRepository->findByContainValue($champ, $valeur, $table);
        $categories = $this->categorieRepository->findAll();

        return $this->render(self::PLAYLISTS_TEMPLATE, [
            self::VIEW_PLAYLISTS => $playlists,
            self::VIEW_CATEGORIES => $categories,
            'valeur' => $valeur,
            'table' => $table,
        ]);
    }

    #[Route('/playlists/playlist/{id}', name: 'playlists.showone')]
    public function showOne(int $id): Response
    {
        $playlist = $this->playlistRepository->find($id);
        $playlistCategories = $this->categorieRepository->findAllForOnePlaylist($id);
        $playlistFormations = $this->formationRepository->findAllForOnePlaylist($id);

        return $this->render(self::PLAYLIST_TEMPLATE, [
            'playlist' => $playlist,
            'playlistcategories' => $playlistCategories,
            'playlistformations' => $playlistFormations,
        ]);
    }
}