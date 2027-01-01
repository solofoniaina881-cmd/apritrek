<?php

namespace App\EventSubscriber;

use App\Entity\Users;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Component\Security\Http\Event\LoginSuccessEvent;
use Symfony\Component\Security\Http\Event\LogoutEvent;

class LoginStatusSubscriber implements EventSubscriberInterface
{
    public function __construct(private EntityManagerInterface $em)
    {
    }

    public static function getSubscribedEvents(): array
    {
        return [
            LoginSuccessEvent::class => 'onLogin',
            LogoutEvent::class => 'onLogout',
        ];
    }

    public function onLogin(LoginSuccessEvent $event): void
    {
        $this->changerStatut($event->getUser(), true);
    }

    public function onLogout(LogoutEvent $event): void
    {
        $this->changerStatut($event->getToken()?->getUser(), false);
    }

    private function changerStatut(?object $user, bool $actif): void
    {
        if ($user instanceof Users) {
            $user->setIsEnabled($actif);
            $this->em->flush();
        }
    }
}