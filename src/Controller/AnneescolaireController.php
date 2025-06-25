<?php

namespace App\Controller;

use App\Entity\Anneescolaire;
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
       
        if($form->isSubmitted()) 
        {
            
            // On instancie un objet AnneescolaireTraitement pour gérer le traitement
            $anneeTraitement = $this->anneeRepo->anneescolaireTraitement(formInterface: $form, entityManager: $this->em);
            if($form->isValid())
            {
                return $anneeTraitement->traitementSucces();
            }else{
                return $anneeTraitement->traitementEchec();
            }          
        }

        return $this->render(view: 'anneescolaire/index.html.twig',parameters: [
            'form' => $form->createView()
        ]);
    }

    #[Route(path:'/liste', name:"app_anneescolaire_liste", methods:["GET"])]
    public function liste(): Response
    {
        // On instancie un objet AnneescolaireTraitement pour gérer le traitement
        $anneeTraitement = $this->anneeRepo->anneescolaireTraitement();
        $liste = $this->anneeRepo->findBy(criteria: [], orderBy:['id' => "DESC"]);
        
        if(count(value: $liste) > 0)
        {
            return $anneeTraitement->traitementListeSucces(liste: $liste);
        }else{
            return $anneeTraitement->traitementListeEchec();
        }
    }


    #[Route(path:'/supprimer/{id}', name: "app_anneescolaire_supprimer", methods: ["POST"], requirements: ['id'=> '[0-9]+'])]
    public function supprimer(int $id): Response
    {
        // On instancie un objet AnneescolaireTraitement pour gérer le traitement
        $anneeTraitement = $this->anneeRepo->anneescolaireTraitement(entityManager: $this->em, repo: $this->anneeRepo);
        return $anneeTraitement->traitementSuppression(id: $id);
    }



}
