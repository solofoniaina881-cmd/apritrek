<?php

namespace App\Controller\Home;

use App\Entity\Users;
use App\Repository\UsersRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpFoundation\Request;

final class HomeController extends AbstractController
{
    ##================================================================
    ## GET PAGE HOME APRI+.TREK PUBLIC ACCESS
    ##================================================================
    
    #[Route('/', name: 'app_home')]
    public function index(UsersRepository $usersRepository, EntityManagerInterface $entityManager): Response
    {

        $user = $this->getUser();

        $users = $entityManager->getRepository(Users::class)
            ->createQueryBuilder('u')
            ->orderBy('u.id', 'DESC')
            ->setMaxResults(3)
            ->getQuery()
            ->getResult();

        return $this->render('home/index.html.twig', [
            'titrepage' => 'Bienvenue sur notre plateforme numérique',
            'user' => $user,
            'users' => $users
        ]);
    }

    ###================================================================
    ## GET PAGE ABOUT APRI+.TREK PUBLIC ACCESS
    ##=================================================================

    #[Route('/about', name: 'app_about')]
    public function about(): Response
    {
        
        return $this->render('home/about.html.twig', [
            'titrepage' => 'A propos de notre plateforme numérique'
        ]);
    }

    ###================================================================
    ## GET PAGE ACTITVITE APRI+.TREK PUBLIC ACCESS
    ##=================================================================
    #[Route('/activite', name: 'app_activite')]
    public function activite(): Response
    {
        return $this->render('home/activite.html.twig',[
            'titrepage' => 'Activité de notre plateforme numérique'
        ]);
    }

    ###================================================================
    ## GET PAGE TEAM APRI+.TREK PUBLIC ACCESS
    ##=================================================================

    #[Route('/team', name: 'app_team')]
    public function team(): Response
    {
        return $this->render('home/team.html.twig',[
            'titrepage' => 'Notre équipe de notre plateforme numérique'
        ]);
    }

    ###================================================================
    ## GET PAGE SERVICE APRI+.TREK PUBLIC ACCESS
    ##=================================================================

    #[Route('/service', name: 'app_service')]
    public function service(): Response
    {
        return $this->render('home/service.html.twig',[
            'titrepage' => 'Service de notre plateforme numérique'
        ]);
    }

    ###================================================================
    ## GET PAGE CONTACT APRI+.TREK PUBLIC ACCESS
    ##=================================================================
    #[Route('/contact', name: 'app_contact')]
    public function contact(): Response
    {
        return $this->render('home/contact.html.twig',[
            'titrepage' => 'Contactez-nous sur notre plateforme numérique'
        ]); 
    }

    ###================================================================
    ## GET PAGE FAQ APRI+.TREK PUBLIC ACCESS
    ##=================================================================
    
    #[Route('/faq', name: 'app_faq')]
    public function faq(): Response
    {
        return $this->render('home/faq.html.twig',[
            'titrepage' => 'Foire aux questions sur notre plateforme numérique'
        ]); 
    }

    ###================================================================
    ## GET PAGE BLOG APRI+.TREK PUBLIC ACCESS
    ##=================================================================
    
    #[Route('/blog', name: 'app_blog')]
    public function blog(): Response
    {
        return $this->render('home/blog.html.twig',[
            'titrepage' => 'Blog de notre plateforme numérique'
        ]);
    }

    

}
