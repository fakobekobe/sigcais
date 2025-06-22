<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class TableaudebordController extends AbstractController
{
    #[Route('/', name: 'app_tableaudebord')]
    public function index(): Response
    {
        return $this->render('tableaudebord/index.html.twig');
    }

    #[Route('/anneescolaire', name: 'app_anneescolaire')]
    public function anneescolaire(): Response
    {
        return $this->render('tableaudebord/index.html.twig');
    }
}
