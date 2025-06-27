<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Repository\ClasseRepository;
use Doctrine\ORM\EntityManagerInterface;

#[Route(path: '/classe')]
final class ClasseController extends AbstractController
{
    private const PREFIX_NAME = 'app_classe';

    public function __construct(
        private ClasseRepository $classeRepo,
        private EntityManagerInterface $em
    ){}

    #[Route(path: '', name: "app_classe")]
    public function index(): Response
    {
        return $this->render(view: 'classe/index.html.twig', parameters: [
            'controller_name' => 'ClasseController',
        ]);
    }
}
