<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/anneescolaire')]
final class AnneescolaireController extends AbstractController
{
    #[Route('', name: 'app_anneescolaire')]
    public function index(): Response
    {
        return $this->render('anneescolaire/index.html.twig');
    }
}
