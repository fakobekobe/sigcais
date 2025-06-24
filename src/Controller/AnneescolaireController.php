<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;
use App\Repository\AnneescolaireRepository;
use Doctrine\ORM\EntityManagerInterface;
use App\Form\AnneescolaireTypeForm;

#[Route(path: '/anneescolaire')]
final class AnneescolaireController extends AbstractController
{
    public function __construct(
        private AnneescolaireRepository $anneeRepo,
        private EntityManagerInterface $em
        )
    {

    }

    #[Route(path: '', name: 'app_anneescolaire', methods:["GET", "POST"])]
    public function index(Request $request): Response
    {
        $anneescolaire = $this->anneeRepo->new();
        $form = $this->createForm(type: AnneescolaireTypeForm::class, data: $anneescolaire, options: [
            'attr' => ['id' => 'form_annee']
        ]);
        $form->handleRequest(request: $request);
       
        if($form->isSubmitted() ) //&& $form->isValid()
        {
            
            $erreurs = [];
            foreach ($form->all() as $e ) {
                //dd($e->getName());
                if(!$e->isValid())
                {
                    //$erreurs[$e->getName()] = [];
                    foreach($e->getErrors() as $erreur)
                    {
                        $erreurs[$e->getName()] = $erreur->getMessage();
                    }
                }
                
            }  

            return $this->json(data: ['code' => 'Non Soulis', 'erreur' => $erreurs]);
             
            //$this->em->persist(object: $anneescolaire);
            //$this->em->flush();

            //return $this->redirectToRoute(route: 'app_tableaudebord');
        }

        if($request->isMethod(method: 'POST'))
        {
            return $this->json(data: ['code' => 'Non Valide']);
        }

        return $this->render(view: 'anneescolaire/index.html.twig',parameters: [
            'form' => $form->createView()
        ]);
    }
}
