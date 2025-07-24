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
        return $this->render('tableaudebord/index.html.twig');
    }
}
