<?php

namespace App\Controller;

use App\Form\CompteTypeForm;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route(path: '/compte')]
final class CompteController extends AbstractController
{
    public function __construct(private EntityManagerInterface $em){

    }
    #[Route(path: '', name: 'app_compte')]
    public function index(Request $request): Response
    {
        $user = $this->getUser();
        $form = $this->createForm(type: CompteTypeForm::class, data: $user, options: []);
        $form->handleRequest(request: $request);
        if($form->isSubmitted() and $form->isValid())
        {
            $this->em->flush();
            return $this->redirectToRoute(route: 'app_tableaudebord');
        }
        return $this->render(view: 'compte/index.html.twig', parameters: [
            'form' => $form->createView(),
        ]);
    }
}
