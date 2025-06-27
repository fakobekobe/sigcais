<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route(path: '/classe')]
final class ClasseController extends AbstractController
{
    #[Route(path: '', name: 'app_classe')]
    public function index(): Response
    {
        return $this->render(view: 'classe/index.html.twig', parameters: [
            'controller_name' => 'ClasseController',
        ]);
    }
}
