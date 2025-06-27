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
    ){}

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
            $this->anneeRepo->initAnneescolaireTraitement(formInterface: $form, entityManager: $this->em);

            // On appelle la méthode getTraitement qui nous retourne un objet de type traitementInterface
            // Ensuite on appelle la méthode appropriée pour traiter l'action
            return ($this->anneeRepo->getTraitement())->traitementActionAjouter(mixe: $form->isValid());         
        }

        return $this->render(view: 'anneescolaire/index.html.twig',parameters: [
            'form' => $form->createView()
        ]);
    }

    #[Route(path:'/liste', name:"app_anneescolaire_liste", methods:["GET"])]
    public function liste(): Response
    {
        // On instancie un objet AnneescolaireTraitement pour gérer le traitement
        $this->anneeRepo->initAnneescolaireTraitement();
        $liste = $this->anneeRepo->findBy(criteria: [], orderBy:['id' => "DESC"]);

        // On appelle la méthode getTraitement qui nous retourne un objet de type traitementInterface
        // Ensuite on appelle la méthode appropriée pour traiter l'action
        return ($this->anneeRepo->getTraitement())->traitementActionLister(mixe: $liste); 
    }

    #[Route(path: '/check/{id}', name: 'app_anneescolaire_check', methods: ["POST"] ,requirements: ['id' => '[0-9]+'])]
    public function check(int $id) : Response
    {
        // On instancie un objet AnneescolaireTraitement pour gérer le traitement
        $this->anneeRepo->initAnneescolaireTraitement(repo: $this->anneeRepo);

        // On appelle la méthode getTraitement qui nous retourne un objet de type traitementInterface
        // Ensuite on appelle la méthode appropriée pour traiter l'action
        return ($this->anneeRepo->getTraitement())->traitementActionCheck(mixe: $id); 
    }

    #[Route(path:'/modifier/{id}', name: "app_anneescolaire_modifier", methods: ["POST"], requirements: ['id' => '[0-9]+'])]
    public function modifier(Request $request, int $id) : Response
    {

        $anneescolaire = $this->anneeRepo->findOneBy(criteria: ['id' => $id]);
        $form = $this->createForm(type: AnneescolaireTypeForm::class, data: $anneescolaire, options: [
            'attr' => ['id' => 'form_annee']
        ]);

        $form->handleRequest(request: $request);

        // On instancie un objet AnneescolaireTraitement pour gérer le traitement
        $this->anneeRepo->initAnneescolaireTraitement(formInterface: $form, entityManager: $this->em);

        // On appelle la méthode getTraitement qui nous retourne un objet de type traitementInterface
        // Ensuite on appelle la méthode appropriée pour traiter l'action
        return ($this->anneeRepo->getTraitement())->traitementActionModifier(mixe: $anneescolaire);        
    }


    #[Route(path:'/supprimer/{id}', name: "app_anneescolaire_supprimer", methods: ["POST"], requirements: ['id' => '[0-9]+'])]
    public function supprimer(int $id): Response
    {
        // On instancie un objet AnneescolaireTraitement pour gérer le traitement
        $this->anneeRepo->initAnneescolaireTraitement(entityManager: $this->em, repo: $this->anneeRepo);
        
        // On appelle la méthode getTraitement qui nous retourne un objet de type traitementInterface
        // Ensuite on appelle la méthode appropriée pour traiter l'action
        return ($this->anneeRepo->getTraitement())->traitementActionSupprimer(mixe: $id);;
    }

}
