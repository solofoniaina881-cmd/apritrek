<?php

namespace App\Controller\Admin;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

final class AdministrateurController extends AbstractController
{
    #[Route('/admin/administrateur/', name: 'app_administrateur')]
    #[IsGranted('ROLE_ADMIN')]
    public function index(): Response
    {
        return $this->render('administrateur/index.html.twig', [
            'titrepage' => 'Administrateur - APRITREK',
            'user' => $this->getUser(),
        ]);
    }
}
