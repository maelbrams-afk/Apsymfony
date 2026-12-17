<?php

namespace App\Controller;

use App\Entity\User;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

class HomeController extends AbstractController
{
    #[Route('/', name: 'app_home')]
    #[IsGranted('ROLE_USER')]
    public function index(): Response
    {
        $user = $this->getUser();
        if (!$user instanceof User) {
            throw $this->createAccessDeniedException();
        }

        return $this->render('home/index.html.twig', [
            'is_manager' => $this->isGranted(User::ROLE_GESTIONNAIRE),
        ]);
    }

    #[Route('/gestion', name: 'app_manager_dashboard')]
    #[IsGranted(User::ROLE_GESTIONNAIRE)]
    public function manager(): Response
    {
        return $this->render('home/manager.html.twig');
    }

    #[Route('/espace-visiteur', name: 'app_visitor_dashboard')]
    #[IsGranted(User::ROLE_VISITEUR)]
    public function visitor(): Response
    {
        return $this->render('home/visitor.html.twig');
    }
}
