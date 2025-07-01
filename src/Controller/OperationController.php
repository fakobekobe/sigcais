<?php

namespace App\Controller;

use App\Entity\Operation;
use App\Form\OperationTypeForm;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route(path: '/operation')]
final class OperationController extends AbstractController
{
    #[Route(path: '', name: 'app_operation')]
    public function index(Request $request): Response
    {
        $data = new Operation;
        $form = $this->createForm(type: OperationTypeForm::class, data: $data, options: [
            'attr' => [
                'novalidate' => true,
            ]
        ]);
        $form->handleRequest(request: $request);
        if($form->isSubmitted() && $form->isValid())
        {
            dd(vars: $form);
        }
        return $this->render(view: 'operation/index.html.twig', parameters: [
            'form' => $form->createView(),
        ]);
    }
}
