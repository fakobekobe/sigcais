<?php

namespace App\Controller;

use App\Form\FraisScolaireTypeForm;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;
use App\Repository\AnneescolaireRepository;
use App\Entity\FraisScolaire;
use Doctrine\ORM\EntityManagerInterface;

#[Route(path: '/frais-scolaire')]
final class FraisScolaireController extends AbstractController
{
    #[Route(path: '', name: 'app_frais_scolaire', methods: ["GET", "POST"])]
    public function index(
        Request $request, 
        AnneescolaireRepository $anneeRepo,
        EntityManagerInterface $em
        ): Response
    {
        $frais = new FraisScolaire;
        $annee = $anneeRepo->findOneBy(criteria: ['id' => 18]);
        $frais ->setAnneescolaire(anneescolaire: $annee);
        $form = $this->createForm(type: FraisScolaireTypeForm::class, data: $frais);
        $form->handleRequest(request: $request);
        if($form->isSubmitted() && $form->isValid())
        {
            $em->persist(object: $form->getData());
            $em->flush();
        }
        return $this->render(view: 'frais_scolaire/index.html.twig', parameters: [
            'form' => $form,
        ]);
    }
}
