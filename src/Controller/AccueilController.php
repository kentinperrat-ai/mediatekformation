<?php
namespace App\Controller;

use App\Repository\FormationRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

/**
 * Description of AccueilController
 *
 * @author emds
 */
class AccueilController extends AbstractController
{

    private const TEMPLATE_ACCUEIL = "pages/accueil.html.twig";
    private const TEMPLATE_CGU = "pages/cgu.html.twig";
    private const VAR_FORMATIONS = 'formations';

    /**
     * @var FormationRepository
     */
    private $repository;

    /**
     * @param FormationRepository $repository
     */
    public function __construct(FormationRepository $repository)
    {
        $this->repository = $repository;
    }

    #[Route('/', name: 'accueil')]
    public function index(): Response
    {
        $formations = $this->repository->findAllLasted(2);
        return $this->render(self::TEMPLATE_ACCUEIL, [
            self::VAR_FORMATIONS => $formations
        ]);
    }

    #[Route('/cgu', name: 'cgu')]
    public function cgu(): Response
    {
        return $this->render(self::TEMPLATE_CGU);
    }
}
