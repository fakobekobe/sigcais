<?php

namespace App\Controller;

use App\Repository\UserRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route(path: '/utilisateur')]
final class UserController extends AbstractController
{
    #[Route('', name: 'app_user')]
    public function index(UserRepository $userRepo, EntityManagerInterface $em): Response
    {
        /*        
         
        $user = $userRepo->new();
        $user->setNom(nom: "Tano Jean-Fabien");
        $user->setEmail(email: "fabien@exemple.com");
        $user->setActif(actif:true);
        $user->setPassword(password: '$2y$13$sVUDV0no2jRe.O4jNLAFGO2/MX7jSUGWUJz.5wCVrinZG1ln5Pc9S');
        $em->persist(object: $user);
        $em->flush();
        dd(vars: $user);
        */

        return $this->render(view: 'user/index.html.twig', parameters: [
            'controller_name' => 'UserController',
        ]);
    }
}
