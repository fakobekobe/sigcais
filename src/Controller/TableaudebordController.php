<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route(path: '/tableau-de-bord')]
final class TableaudebordController extends AbstractController
{ 
    private const PAGE = '_tableaudebord';

    #[Route(path: '', name: 'app_tableaudebord', methods: ["GET"])]
    #[IsGranted(attribute: "afficher" . self::PAGE)]
    public function index(): Response
    {   
        //$this->addFlash(type: 'success', message: 'Consultez votre adresse email pour confirmer votre inscription.');
        return $this->render(view: 'tableaudebord/index.html.twig');
    }
}
