<?php

namespace App\Controller\Admin;

use App\Entity\Users;
use App\Repository\UsersRepository;
use App\Form\UsersFormType;
use Doctrine\DBAL\Exception\UniqueConstraintViolationException;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

final class AdministrateurController extends AbstractController
{
    ##=================================================================================
    ##  PAGE D'ACCUEIL DE L'ADMINISTRATEUR
    ##=================================================================================
    #[Route('/admin/administrateur/', name: 'app_administrateur')]
    #[IsGranted('ROLE_ADMIN')]
    public function index(): Response
    {
        $this->denyAccessUnlessGranted('IS_AUTHENTICATED_FULLY');
        $users = $this->getUser();

        return $this->render('administrateur/index.html.twig', [
            'titrepage' => 'Administrateur - APRITREK',
            'user' => $users,
        ]);
    }

    ##=================================================================================
    ##  PAGE DE GESTION DES UTILISATEURS
    ##=================================================================================

    #[Route('/admin/administrateur/utilisateurs', name: 'app_administrateur_u_utilisateurs')]
    #[IsGranted('ROLE_ADMIN')]
    public function utilisateurs(UsersRepository $usersRepository): Response
    {
        $this->denyAccessUnlessGranted('IS_AUTHENTICATED_FULLY');
        $user = $this->getUser();
        $users = $usersRepository->findAll();

        return $this->render('administrateur/u/utilisateurs.html.twig', [
            'titrepage' => 'Gestion des utilisateurs - APRITREK',
            'user' => $user,
            'users' => $users,
        ]);
    }

    ##=================================================================================
    ##  DEBUT PAGE DE MODIFICATION DES UTILISATEURS
    ##=================================================================================

    #[Route('/admin/administrateur/u/utilisateurs/{id}/edit', name: 'app_administrateur_u_utilisateursedit', requirements: ['id' => '\d+'], methods: ['GET', 'POST'])]
    #[IsGranted('ROLE_ADMIN')]
    public function utilisateursedit(
        UsersRepository $usersRepository,
        int $id,
        Request $request,
        EntityManagerInterface $em,
        UserPasswordHasherInterface $hasher
    ): Response {
        $this->denyAccessUnlessGranted('IS_AUTHENTICATED_FULLY');
        // 1. Recherche de l'utilisateur
        $users = $usersRepository->find($id);

        if (!$users) {
            throw $this->createNotFoundException(
                'Utilisateur introuvable.'
            );
        }

        // 2. Création du formulaire administrateur
        $form = $this->createForm(UsersFormType::class, $users, [
            'is_admin' => true,
        ]);

        // 3. Traitement des données envoyées
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {

            try {

                // 4. Gestion du nouveau mot de passe
                $plainPassword = $form->get('plainPassword')->getData();

                if (!empty($plainPassword)) {

                    $hashedPassword = $hasher->hashPassword(
                        $users,
                        $plainPassword
                    );

                    $users->setPassword($hashedPassword);
                }

                // 5. Enregistrement des modifications
                // VichUploaderBundle gère automatiquement l'image
                // lorsque imageFile est correctement configuré dans Users.

                $em->persist($users);
                $em->flush();

                // 6. Message de confirmation
                $this->addFlash(
                    'success',
                    'Les informations de l’utilisateur ont été modifiées avec succès.'
                );

                // 7. Redirection vers la liste des utilisateurs
                return $this->redirectToRoute(
                    'app_administrateur_u_utilisateurs'
                );

            } catch (UniqueConstraintViolationException $exception) {

                $this->addFlash(
                    'error',
                    'Cette adresse e-mail ou cette information existe déjà.'
                );
            }
        }

        // 8. Affichage du formulaire
        return $this->render(
            'administrateur/u/utilisateursedit.html.twig',
            [
                'titrepage' => 'Modification de l’utilisateur - APRITREK',
                'user' => $this->getUser(),
                'form' => $form->createView(),
                'users' => $users,
            ]
        );
    }


    ##================================================================================
    ##  PAGE DE SUPPRESSION DES UTILISATEURS
    ##================================================================================
    #[IsGranted('ROLE_ADMIN')]
    #[Route('/admin/administrateur/u/utilisateurs/{id}/delete', name: 'app_administrateur_u_utilisateursdelete', requirements: ['id' => '\d+'], methods: ['POST'])]
    public function utilisateursdelete(
        Request $request,
        EntityManagerInterface $entityManager,
        UsersRepository $usersRepository,
        int $id
    ): Response {
        $users = $usersRepository->find($id);

        if (null === $users) {
            $this->addFlash('error', 'Utilisateur non trouvé.');
            return $this->redirectToRoute('app_administrateur_u_utilisateurs');
        }

        $usersConecte = $this->getUser();

        if ($usersConecte instanceof Users && $usersConecte->getId() === $users->getId()) {
            $this->addFlash('error', 'Vous ne pouvez pas supprimer votre propre compte.');
            return $this->redirectToRoute('app_administrateur_u_utilisateurs');
        }

        $submitToken = $request->request->get('_token');

        if ($submitToken !== null && $submitToken !== '') {
            if ($this->isCsrfTokenValid('delete_user_' . $users->getId(), $submitToken)) {
                $entityManager->remove($users);
                $entityManager->flush();

                $this->addFlash('success', 'Utilisateur supprimé avec succès.');
            } else {
                $this->addFlash('error', 'Jeton CSRF invalide. Suppression annulée.');
            }
        } else {
            $this->addFlash('error', 'Jeton CSRF manquant. Suppression annulée.');
        }

        return $this->redirectToRoute('app_administrateur_u_utilisateurs');
    }

    ##================================================================================
    ##  PAGE DE GESTION DES AUTHENTIFICATIONS
    ##================================================================================

    #[IsGranted('ROLE_ADMIN')]
    #[Route('/admin/administrateur/u/authentifications', name: 'app_administrateur_u_authentifications')]
    public function staff(UsersRepository $usersRepository): Response
    {
        $this->denyAccessUnlessGranted('IS_AUTHENTICATED_FULLY');
        $user = $this->getUser();
        $users = $usersRepository->findAll();

        return $this->render('administrateur/u/authentifications.html.twig', [
            'titrepage' => 'Gestion des authentifications - APRITREK',
            'user' => $user,
            'users' => $users,
        ]);
    }

    ##================================================================================
    ##  FIN DE PAGE DE GESTION DES UTILISATEURS
    ##================================================================================


    ##=================================================================================
    ##  PAGE DE GESTION DES BUDGETS
    ##=================================================================================
    #[Route('/admin/administrateur/b/budgets', name: 'app_administrateur_b_budgets')]
    #[IsGranted('ROLE_ADMIN')]
    public function budgets(): Response
    {
        $this->denyAccessUnlessGranted('IS_AUTHENTICATED_FULLY');
        $user = $this->getUser();
        return $this->render('administrateur/b/budgets.html.twig', [
            'titrepage' => 'Gestion des budgets - APRITREK',
            'user' => $user,
        ]);
    }

    ##=================================================================================
    ##  PAGE DE GESTION DES CONTRATS
    ##=================================================================================
    #[Route('/admin/administrateur/c/contrats', name: 'app_administrateur_c_contrats')]
    #[IsGranted('ROLE_ADMIN')]
    public function contrats(): Response
    {
        $this->denyAccessUnlessGranted('IS_AUTHENTICATED_FULLY');
        $user = $this->getUser();
        return $this->render('administrateur/c/contrats.html.twig', [
            'titrepage' => 'Gestion des contrats - APRITREK',
            'user' => $user,
        ]);
    }

    ##=================================================================================
    ##  PAGE DE GESTION DES DONNATEURS
    ##=================================================================================
    #[Route('/admin/administrateur/d/donnateurs', name: 'app_administrateur_d_donnateurs')]
    #[IsGranted('ROLE_ADMIN')]
    public function donnateurs(): Response
    {
        $this->denyAccessUnlessGranted('IS_AUTHENTICATED_FULLY');
        $user = $this->getUser();
        return $this->render('administrateur/d/donnateurs.html.twig', [
            'titrepage' => 'Gestion des donnateurs - APRITREK',
            'user' => $user,
        ]);
    }

    ##=================================================================================
    ##  PAGE DE GESTION DES OFFRES
    ##=================================================================================
    #[Route('/admin/administrateur/o/offres', name: 'app_administrateur_o_offres')]
    #[IsGranted('ROLE_ADMIN')]
    public function offres(): Response
    {
        $this->denyAccessUnlessGranted('IS_AUTHENTICATED_FULLY');
        $user = $this->getUser();
        return $this->render('administrateur/o/offres.html.twig', [
            'titrepage' => 'Gestion des offres - APRITREK',
            'user' => $user,
        ]);
    }

    ##=================================================================================
    ##  PAGE DE GESTION DES RESERVATIONS
    ##=================================================================================
    #[Route('/admin/administrateur/r/reservations', name: 'app_administrateur_r_reservations')]
    #[IsGranted('ROLE_ADMIN')]
    public function reservations(): Response
    {
        $this->denyAccessUnlessGranted('IS_AUTHENTICATED_FULLY');
        $user = $this->getUser();
        return $this->render('administrateur/r/reservations.html.twig', [
            'titrepage' => 'Gestion des réservations - APRITREK',
            'user' => $user,
        ]);
    }

    ##================================================================================= 
    ## PAGE DE GESTION DES SERVICES
    ##=================================================================================
    #[Route('/admin/administrateur/s/services', name: 'app_administrateur_s_services')]
    #[IsGranted('ROLE_ADMIN')]
    public function services(): Response
    {
        $this->denyAccessUnlessGranted('IS_AUTHENTICATED_FULLY');
        $user = $this->getUser();
        return $this->render('administrateur/s/services.html.twig', [
            'titrepage' => 'Gestion des services - APRITREK',
            'user' => $user,
        ]);
    }

    ##=================================================================================
    ## PAGE DE GESTION DES FORMATIONS
    ##=================================================================================
    #[Route('/admin/administrateur/f/formations', name: 'app_administrateur_f_formations')]
    #[IsGranted('ROLE_ADMIN')]
    public function formations(): Response
    {
        $this->denyAccessUnlessGranted('IS_AUTHENTICATED_FULLY');
        $user = $this->getUser();
        return $this->render('administrateur/f/formations.html.twig', [
            'titrepage' => 'Gestion des formations - APRITREK',
            'user' => $user,
        ]);
    }

    ##=================================================================================
    ## PAGE DE GESTION DES PARTENAIRES
    ##=================================================================================
    #[Route('/admin/administrateur/p/partenaires', name: 'app_administrateur_p_partenaires')]
    #[IsGranted('ROLE_ADMIN')]
    public function partenaires(): Response
    {
        $this->denyAccessUnlessGranted('IS_AUTHENTICATED_FULLY');
        $user = $this->getUser();
        return $this->render('administrateur/p/partenaires.html.twig', [
            'titrepage' => 'Gestion des partenaires - APRITREK',
            'user' => $user,
        ]);
    }

    ##=================================================================================
    ## PAGE DE GESTION DES PARTICIPANTS
    ##=================================================================================
    #[Route('/admin/administrateur/p/participants', name: 'app_administrateur_p_participants')]
    #[IsGranted('ROLE_ADMIN')]
    public function participants(): Response
    {
        $this->denyAccessUnlessGranted('IS_AUTHENTICATED_FULLY');
        $user = $this->getUser();
        return $this->render('administrateur/p/participants.html.twig', [
            'titrepage' => 'Gestion des participants - APRITREK',
            'user' => $user
                ,
        ]);
    }

    ##=================================================================================
    ## PAGE DE GESTION DES RAPPORTS
    ##=================================================================================
    #[Route('/admin/administrateur/r/rapports', name: 'app_administrateur_r_rapports')]
    #[IsGranted('ROLE_ADMIN')]
    public function rapports(): Response
    {
        $this->denyAccessUnlessGranted('IS_AUTHENTICATED_FULLY');
        $user = $this->getUser();
        return $this->render('administrateur/r/rapports.html.twig', [
            'titrepage' => 'Gestion des rapports - APRITREK',
            'user' => $user,
        ]);
    }

    ##=================================================================================
    ## PAGE DE GESTION DES VERSSEMENTS
    ##=================================================================================
    #[Route('/admin/administrateur/v/versements', name: 'app_administrateur_v_versements')]
    #[IsGranted('ROLE_ADMIN')]
    public function versements(): Response
    {
        $this->denyAccessUnlessGranted('IS_AUTHENTICATED_FULLY');
        $user = $this->getUser();
        return $this->render('administrateur/v/versements.html.twig', [
            'titrepage' => 'Gestion des versements - APRITREK',
            'user' => $user,
        ]);
    }



}
