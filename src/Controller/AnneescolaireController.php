<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;
use App\Repository\AnneescolaireRepository;
use Doctrine\ORM\EntityManagerInterface;
use App\Form\AnneescolaireTypeForm;

#[Route('/anneescolaire')]
final class AnneescolaireController extends AbstractController
{
    public function __construct(
        private AnneescolaireRepository $anneeRepo,
        private EntityManagerInterface $em
        )
    {

    }

    #[Route('', name: 'app_anneescolaire')]
    public function index(Request $request): Response
    {
        $anneescolaire = $this->anneeRepo->new();
        $form = $this->createForm(type: AnneescolaireTypeForm::class, data: $anneescolaire);
        $form->handleRequest($request);

        if($form->isSubmitted() && $form->isValid())
        {
            /*
            foreach ($form->all() as $e ) {
                //dd($e->getName());
                if(!$e->isValid())
                {
                    foreach($e->getErrors() as $erreur)
                    {
                        dump($erreur->getMessage());
                    }
                }
                
            }  
             */ 
            $this->em->persist($anneescolaire);
            $this->em->flush();

            return $this->redirectToRoute('app_tableaudebord');
        }

        return $this->render('anneescolaire/index.html.twig',[
            'form' => $form
        ]);
    }
}
