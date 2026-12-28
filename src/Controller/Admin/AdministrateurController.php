<?php

namespace App\Controller\Admin;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

final class AdministrateurController extends AbstractController
{
    ##=================================================================================
    ##  PAGE D'ACCUEIL DE L'ADMINISTRATEUR
    ##=================================================================================
    #[Route('/admin/administrateur/', name: 'app_administrateur')]
    #[IsGranted('ROLE_ADMIN')]
    public function index(): Response
    {
        return $this->render('administrateur/index.html.twig', [
            'titrepage' => 'Administrateur - APRITREK',
            'user' => $this->getUser(),
        ]);
    }

    ##=================================================================================
    ##  PAGE DE GESTION DES UTILISATEURS
    ##=================================================================================
    #[Route('/admin/administrateur/utilisateurs', name: 'app_administrateur_utilisateurs')]
    #[IsGranted('ROLE_ADMIN')]
    public function utilisateurs(): Response
    {
        return $this->render('administrateur/utilisateurs.html.twig', [
            'titrepage' => 'Gestion des utilisateurs - APRITREK',
            'user' => $this->getUser(),
        ]);
    }



    ##=================================================================================
    ##  PAGE DE GESTION DES BUDGETS
    ##=================================================================================
    #[Route('/admin/administrateur/budgets', name: 'app_administrateur_budgets')]
    #[IsGranted('ROLE_ADMIN')]
    public function budgets(): Response
    {
        return $this->render('administrateur/budgets.html.twig', [
            'titrepage' => 'Gestion des budgets - APRITREK',
            'user' => $this->getUser(),
        ]);
    }

    ##=================================================================================
    ##  PAGE DE GESTION DES CONTRATS
    ##=================================================================================
    #[Route('/admin/administrateur/contrats', name: 'app_administrateur_contrats')]
    #[IsGranted('ROLE_ADMIN')]
    public function contrats(): Response
    {
        return $this->render('administrateur/contrats.html.twig', [
            'titrepage' => 'Gestion des contrats - APRITREK',
            'user' => $this->getUser(),
        ]);
    }
    
    ##=================================================================================
    ##  PAGE DE GESTION DES DONNATEURS
    ##=================================================================================
    #[Route('/admin/administrateur/donnateurs', name: 'app_administrateur_donnateurs')]
    #[IsGranted('ROLE_ADMIN')]
    public function donnateurs(): Response
    {
        return $this->render('administrateur/donnateurs.html.twig', [
            'titrepage' => 'Gestion des donnateurs - APRITREK',
            'user' => $this->getUser(),
        ]);
    }

    ##=================================================================================
    ##  PAGE DE GESTION DES OFFRES
    ##=================================================================================
    #[Route('/admin/administrateur/offres', name: 'app_administrateur_offres')]
    #[IsGranted('ROLE_ADMIN')]
    public function offres(): Response
    {
        return $this->render('administrateur/offres.html.twig', [
            'titrepage' => 'Gestion des offres - APRITREK',
            'user' => $this->getUser(),
        ]);
    }

    ##=================================================================================
    ##  PAGE DE GESTION DES RESERVATIONS
    ##=================================================================================
    #[Route('/admin/administrateur/reservations', name: 'app_administrateur_reservations')]
    #[IsGranted('ROLE_ADMIN')]
    public function reservations(): Response
    {
        return $this->render('administrateur/reservations.html.twig', [
            'titrepage' => 'Gestion des réservations - APRITREK',
            'user' => $this->getUser(),
        ]);
    }

    ##================================================================================= 
    ## PAGE DE GESTION DES SERVICES
    ##=================================================================================
    #[Route('/admin/administrateur/services', name: 'app_administrateur_services')]
    #[IsGranted('ROLE_ADMIN')]
    public function services(): Response
    {
        return $this->render('administrateur/services.html.twig', [
            'titrepage' => 'Gestion des services - APRITREK',
            'user' => $this->getUser(),
        ]);
    }

    ##=================================================================================
    ## PAGE DE GESTION DES FORMATIONS
    ##=================================================================================
    #[Route('/admin/administrateur/formations', name: 'app_administrateur_formations')]
    #[IsGranted('ROLE_ADMIN')]
    public function formations(): Response
    {
        return $this->render('administrateur/formations.html.twig', [
            'titrepage' => 'Gestion des formations - APRITREK',
            'user' => $this->getUser(),
        ]);
    }

    ##=================================================================================
    ## PAGE DE GESTION DES PARTENAIRES
    ##=================================================================================
    #[Route('/admin/administrateur/partenaires', name: 'app_administrateur_partenaires')]
    #[IsGranted('ROLE_ADMIN')]
    public function partenaires(): Response
    {
        return $this->render('administrateur/partenaires.html.twig', [
            'titrepage' => 'Gestion des partenaires - APRITREK',
            'user' => $this->getUser(),
        ]);
    }

    ##=================================================================================
    ## PAGE DE GESTION DES PARTICIPANTS
    ##=================================================================================
    #[Route('/admin/administrateur/participants', name: 'app_administrateur_participants')]
    #[IsGranted('ROLE_ADMIN')]
    public function participants(): Response
    {
        return $this->render('administrateur/participants.html.twig', [
            'titrepage' => 'Gestion des participants - APRITREK',
            'user' => $this->getUser(),
        ]);
    }

    ##=================================================================================
    ## PAGE DE GESTION DES RAPPORTS
    ##=================================================================================
    #[Route('/admin/administrateur/rapports', name: 'app_administrateur_rapports')]
    #[IsGranted('ROLE_ADMIN')]
    public function rapports(): Response
    {
        return $this->render('administrateur/rapports.html.twig', [
            'titrepage' => 'Gestion des rapports - APRITREK',
            'user' => $this->getUser(),
        ]);
    }

    ##=================================================================================
    ## PAGE DE GESTION DES VERSSEMENTS
    ##=================================================================================
    #[Route('/admin/administrateur/versements', name: 'app_administrateur_versements')]
    #[IsGranted('ROLE_ADMIN')]
    public function versements(): Response
    {
        return $this->render('administrateur/versements.html.twig', [
            'titrepage' => 'Gestion des versements - APRITREK',
            'user' => $this->getUser(),
        ]);
    }



}
