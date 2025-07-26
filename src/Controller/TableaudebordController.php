<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Twig\Environment as TwigE;

#[Route(path: '/')]
final class TableaudebordController extends AbstractController
{
    #[Route(path: '', name: 'app_tableaudebord')]
    public function index(): Response
    {
        //$this->addFlash(type: 'success', message: 'Consultez votre adresse email pour confirmer votre inscription.');
        return $this->render(view: 'tableaudebord/index.html.twig');
    }
}
