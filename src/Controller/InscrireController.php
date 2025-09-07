<?php

namespace App\Controller;

use App\Entity\Eleve;
use App\Entity\Inscrire;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpFoundation\Request;
use App\Form\InscrireTypeForm; // A modifier *******
use App\Form\VersementTypeForm; // A modifier *******
use App\Form\ReductionTypeForm; // A modifier *******
use App\Repository\InscrireRepository;
use Doctrine\ORM\EntityManagerInterface;
use App\Traitement\Controller\TraitementController;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use Symfony\Component\Form\FormFactoryInterface;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\Component\HttpFoundation\RequestStack;
use \DateTime;
use App\Traitement\Utilitaire\Utilitaire;

#[Route(path: '/versement')]
final class InscrireController extends AbstractController
{
    private const PREFIX_NAME = 'app_inscrire'; // A modifier *******
    private const VIEW = 'inscrire/index.html.twig'; // A modifier *******
    private const PAGE = '_versement';

    private ServiceEntityRepository $objetRepository;
    private TraitementController $controller;

    public function __construct(
        private EntityManagerInterface $em,
        private ManagerRegistry $registry,
        private FormFactoryInterface $formFactoryInterface,
        RequestStack $requestStack
    ) {
        $this->objetRepository = new InscrireRepository(registry: $registry, requestStack: $requestStack); // A modifier *******
        $this->controller = new TraitementController(formFactory: $formFactoryInterface);
    }

    #[Route(path: '', name: self::PREFIX_NAME, methods: ["GET", "POST"])]
    #[IsGranted(attribute: "afficher" . self::PAGE)]
    public function index(Request $request): Response
    {
        /**
         * Cette fonction index du controller permet l'affichage du template et l'ajout d'un nouvelle objet
         */
        $contenu = $this->controller->index_inscription(
            request: $request,
            objetRepo: $this->objetRepository,
            em: $this->em,
            formTypeInscription: InscrireTypeForm::class,
            nomFormulaireInscription: 'form_type_inscrire',
            formTypeVersement: VersementTypeForm::class,
            nomFormulaireVersement: 'form_type_versement',
            formTypeReduction: ReductionTypeForm::class,
            nomFormulaireReduction: 'form_type_reduction',
        );

        if ($contenu['reponse'] instanceof Response) {
            return $contenu['reponse'];
        } else {
            return $this->render(
                view: self::VIEW,
                parameters: [
                    'form_inscription' => $contenu['form_inscription']->createView(),
                    'form_versement' => $contenu['form_versement']->createView(),
                    'form_reduction' => $contenu['form_reduction']->createView(),
                    'form_importer_eleve' => $contenu['form_importer_eleve']->createView(),
                ]
            );
        }
    }

    #[Route(path: '/liste', name: self::PREFIX_NAME . "_liste", methods: ["GET"])]
    #[IsGranted(attribute: "afficher" . self::PAGE)]
    public function liste(Request $request): Response
    {
        /**
         * Cette fonction liste du controller permet la gestion du retour de la liste des objets
         */
        // On récupère la liste des inscrits de l'année scolaire en cours
        $id_anneescolaire = $request->getSession()->get(name: Utilitaire::ID_ANNEESCOLAIRE);
        $anneescolaire = $this->objetRepository->getAnneescolaire($id_anneescolaire);
        $critaire = ['anneescolaire' => $anneescolaire];
        return $this->controller->liste(objetRepo: $this->objetRepository, critaire: $critaire);
    }

    #[Route(path: '/check/{id}', name: self::PREFIX_NAME . '_check', methods: ["POST"], requirements: ['id' => '[0-9]+'])]
    #[IsGranted(attribute: "afficher" . self::PAGE)]
    public function check(int $id): Response
    {
        /**
         * Cette méthode liste du controller permet la gestion du chargement des données de la modification du formulaire
         */
        return $this->controller->check(objetRepo: $this->objetRepository, id: $id);
    }

    #[Route(path: '/modifier/{id}', name: self::PREFIX_NAME . "_modifier", methods: ["POST"], requirements: ['id' => '[0-9]+'])]
    #[IsGranted(attribute: "modifier" . self::PAGE)]
    public function modifier(Request $request, int $id): Response
    {
        /**
         * Cette méthode modifier du controller permet la modification du formulaire
         */
        return $this->controller->modifier(
            objetRepo: $this->objetRepository,
            em: $this->em,
            request: $request,
            id: $id,
            formType: InscrireTypeForm::class, // A modifier *******
            nomFormulaire: 'form_type_inscrire'
        );
    }

    #[Route(path: '/supprimer/{id}', name: self::PREFIX_NAME . "_supprimer", methods: ["POST"], requirements: ['id' => '[0-9]+'])]
    #[IsGranted(attribute: "supprimer" . self::PAGE)]
    public function supprimer(int $id): Response
    {
        /**
         * Cette méthode du controller permet la suppression d'un objet
         */
        return $this->controller->supprimer(
            objetRepo: $this->objetRepository,
            em: $this->em,
            id: $id,
        );
    }

    #[Route(path: '/chargement', name: self::PREFIX_NAME . "_chargement", methods: ["GET", "POST"])]
    #[IsGranted(attribute: "afficher" . self::PAGE)]
    public function chargement(): Response
    {
        // On récupère la liste des classes et des utilisateurs
        $data['classe'] = $this->objetRepository->getClasses();
        $data['utilisateur'] = $this->objetRepository->utilisateurs();
        $data['date'] = (new DateTime)->format(format: "Y-m-d");

        if ($data['classe']) {
            $data['classe'] = $this->getOptionsSelect(objet: $data['classe'], label: 'Classe', libelle: 'Classe');
        }

        if ($data['utilisateur']) {
            $data['utilisateur'] = $this->getOptionsSelect(objet: $data['utilisateur'], label: 'Utilisateur', libelle: 'Nom');
        }

        return new JsonResponse(data: ['code' => 'SUCCES', 'html' => $data]);
    }

    #[Route(path: '/recherche', name: self::PREFIX_NAME . "_recherche", methods: ["GET", "POST"])]
    #[IsGranted(attribute: "afficher" . self::PAGE)]
    public function recherche(Request $request): Response
    {
        $data = $request->request->all();
        $date_debut_r = $data['date_debut_r'] ?: null;
        $date_fin_r = $data['date_fin_r'] ?: null;
        $classe_r = $data['classe_r'] ?: null;
        $utilisateur_r = $data['utilisateur_r'] ?: null;

        $donnees['montant'] = 0;
        $donnees['versement'] = [];

        if ($date_debut_r or $date_fin_r) {
            $date = new DateTime(datetime: $date_debut_r);
            $date_debut_r = $date->format(format: 'Y-m-d H:i:s');

            $date_fin_r .= ' 23:59:59'; // on ajoute les heures sinon ça ne marche pas
            $date = new DateTime(datetime: $date_fin_r);
            $date_fin_r = $date->format(format: 'Y-m-d H:i:s');
        }

        $recherche = $this->objetRepository->getPointDeCaisse(
            id_utilisateur: $utilisateur_r,
            id_classe: $classe_r,
            id_anneescolaire: $request->getSession()->get(name: Utilitaire::ID_ANNEESCOLAIRE),
            date_debut: $date_debut_r,
            date_fin: $date_fin_r,
        );

        if ($recherche) {
            $somme = 0;
            // On effectue la somme des montants
            foreach ($recherche as $versement) {
                $somme += $versement['montant'];
            }

            $donnees['montant'] = $somme;
            $donnees['versement'] = Utilitaire::chaine_tableau_js(tableau: $recherche);
            return new JsonResponse(data: ['code' => 'SUCCES', 'html' => $donnees]);
        }

        return new JsonResponse(data: ['code' => 'ECHEC']);
    }

    #[Route(path: '/importer', name: self::PREFIX_NAME . "_importer", methods: ["GET", "POST"])]
    #[IsGranted(attribute: "afficher" . self::PAGE)]
    public function importer(Request $request): Response
    {
        $objet_inscription = $this->objetRepository->new();
        $form = $this->createForm(type: InscrireTypeForm::class, data: $objet_inscription);
        $form->handleRequest(request: $request);
        if($request->isMethod(method: 'POST'))
        {   
            // On récupère les données              
            $data['anneescolaire'] = (($form->all())['anneescolaire'])->getData();
            $data['classe'] = (($form->all())['classe'])->getData();
            $data['fichier'] = ($request->files->all())['fichier'];
            
            if($data['anneescolaire'] and $data['classe'] and $data['fichier'])
            {
                // On valide le fichier
                if($cheminFichier = Utilitaire::verifier_fichier(fichier: $data['fichier'], extensions: Utilitaire::EXTENSIONS_FICHIERS,  taille: Utilitaire::TAILLE_FICHIER))
                {
                    // On récupère la liste des données des élèves du fichier uploader
                    $liste =  Utilitaire::csv_tableau(fichier : $cheminFichier);

                    // On récupère le repository de l'élève
                    $RepoEleve = $this->em->getRepository(className: Eleve::class);
                    $cpt = 0;

                   foreach($liste as $donnees)
                   {
                        // on vérifie si l'élèvz exite 
                        if($RepoEleve->eleveExiste(matricule: $donnees[2])) continue;

                        // On persiste un elev
                        /**
                         * @var Eleve
                         */
                        $eleve = $RepoEleve->new();
                        $eleve->setNom(nom: strtoupper(string: $donnees[0]));
                        $eleve->setPrenoms(prenoms: strtoupper(string: $donnees[1]));
                        $eleve->setMatricule(matricule: strtoupper(string: $donnees[2]));
                        $eleve->setContact(contact: $donnees[3]);
                        $eleve->setContactparent(contactparent: $donnees[3]);

                        $this->em->persist(object: $eleve);
                        $this->em->flush();

                        // On persiste l'inscrire
                        /**
                         * @var Inscrire
                         */
                        $inscrire = $this->objetRepository->new();
                        $inscrire->setEleve(eleve: $eleve);
                        $inscrire->setClasse(classe: $data['classe']);
                        $format_date = str_replace(search: '/', replace: '-', subject: $donnees[4]); // On formate la date
                        $inscrire->setDateInscription(dateInscription: new DateTime(datetime: $format_date));
                        $this->em->persist(object: $inscrire);
                        $this->em->flush();

                        $cpt++;
                   }

                   return new JsonResponse(data: ['code' => 'SUCCES', 'data' => $cpt]);
                }                
            }            
        }

        return new JsonResponse(data: ['code' => 'ECHEC', 'erreur' => 'Veuillez renseigner les champs.']);
    }

    private function getOptionsSelect(mixed $objet, string $label, string $libelle): string
    {
        $libelle = "get" . $libelle;
        $options = "<option value=\"\">--- " . $label . " ---</option>";
        foreach ($objet as $o) {
            $value = ucfirst(string: $o->$libelle());
            $options .= "<option value=\"{$o->getId()}\">$value</option>";
        }

        return $options;
    }
}
