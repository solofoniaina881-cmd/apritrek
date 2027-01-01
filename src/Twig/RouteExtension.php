<?php

namespace App\Twig;

use Symfony\Component\Routing\Exception\RouteNotFoundException;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;
use Twig\Extension\AbstractExtension;
use Twig\TwigFunction;

class RouteExtension extends AbstractExtension
{
    public function __construct(private UrlGeneratorInterface $urlGenerator)
    {
    }

    public function getFunctions(): array
    {
        return [
            new TwigFunction('chemin_ou_vide', [$this, 'cheminOuVide']),
        ];
    }

    /** Retourne l'URL de la route, ou un lien inactif si elle n'existe pas encore. */
    public function cheminOuVide(string $route): string
    {
        try {
            return $this->urlGenerator->generate($route);
        } catch (RouteNotFoundException) {
            return 'javascript:void(0);';
        }
    }
}