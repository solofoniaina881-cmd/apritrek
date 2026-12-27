<?php

namespace App\Controller;

use App\Entity\Users;
use App\Form\RegistrationFormType;
use Doctrine\DBAL\Exception\UniqueConstraintViolationException;
use Doctrine\ORM\EntityManagerInterface;
use Psr\Log\LoggerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\File\UploadedFile;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Attribute\Route;

class RegistrationController extends AbstractController
{
    #[Route('/register', name: 'app_register', methods: ['GET', 'POST'])]
    public function register(
        Request $request,
        UserPasswordHasherInterface $userPasswordHasher,
        EntityManagerInterface $entityManager,
        LoggerInterface $logger
    ): Response {
        $user = new Users();
        $form = $this->createForm(RegistrationFormType::class, $user);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            try {
                // 1. Email
                $email = trim((string) $form->get('emailUsers')->getData());
                if ($email === '') {
                    throw new \RuntimeException('L’adresse email est obligatoire.');
                }
                $user->setEmailUsers($email);

                // 2. Mot de passe
                $plainPassword = $form->get('plainPassword')->getData();
                if (!is_string($plainPassword) || trim($plainPassword) === '') {
                    throw new \RuntimeException('Le mot de passe est obligatoire.');
                }
                $user->setMotpasseUsers(
                    $userPasswordHasher->hashPassword($user, $plainPassword)
                );

                // 3. Code unique
                $user->setCodeUser(sprintf(
                    'APRI+.TREK/%s/%s',
                    date('Y'),
                    strtoupper(bin2hex(random_bytes(4)))
                ));

                // 4. Rôle
                $user->setRoles(['ROLE_ADMIN']);

                // 5. Photo : transmise explicitement à VichUploader
                $imageFile = $form->get('imageFile')->getData();
                if ($imageFile instanceof UploadedFile) {
                    $user->setImageFile($imageFile);
                }

                // 6. Enregistrement (VichUploader remplit imageName ici)
                $entityManager->persist($user);
                $entityManager->flush();

                // Fichier envoyé mais nom non enregistré = mapping Vich à corriger
                if ($imageFile instanceof UploadedFile && !$user->getImageName()) {
                    $logger->error('Photo reçue mais imageName vide : vérifiez le mapping VichUploader.', [
                        'id' => $user->getId(),
                    ]);
                    $this->addFlash('danger', 'Compte créé, mais la photo n’a pas été enregistrée.');
                }

                $logger->info('Utilisateur enregistré avec succès.', [
                    'id' => $user->getId(),
                    'code' => $user->getCodeUser(),
                    'image' => $user->getImageName(),
                ]);

                $this->addFlash(
                    'success',
                    'Votre compte a été créé avec succès ! Vous pouvez maintenant vous connecter.'
                );

                return $this->redirectToRoute('app_login');
            } catch (UniqueConstraintViolationException $exception) {
                $logger->warning('Inscription avec une donnée déjà utilisée.', [
                    'message' => $exception->getMessage(),
                ]);
                $this->addFlash('danger', 'Cette adresse email ou ce code utilisateur est déjà utilisé.');
            } catch (\Throwable $exception) {
                $logger->error('Erreur lors de la création du compte.', [
                    'exception' => $exception,
                ]);

                // En développement, on affiche la vraie cause
                $this->addFlash(
                    'danger',
                    $this->getParameter('kernel.debug')
                        ? $exception->getMessage()
                        : 'Une erreur est survenue lors de la création du compte. Réessayez.'
                );
            }
        }

        // Passer $form (et non createView()) donne un statut 422 si le formulaire est invalide
        return $this->render('registration/register.html.twig', [
            'registrationForm' => $form,
        ]);
    }
}