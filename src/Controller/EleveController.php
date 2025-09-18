<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Doctrine\ORM\EntityManagerInterface;
use App\Traitement\Controller\TraitementController;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use App\Repository\EleveRepository;
use Symfony\Component\Form\FormFactoryInterface;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use App\Form\EleveTypeForm;
use \DateTime;
use App\Traitement\Utilitaire\Utilitaire;
use Symfony\Component\HttpFoundation\RequestStack;

#[Route(path: '/eleve')]
final class EleveController extends AbstractController
{
    private const PREFIX_NAME = 'app_eleve'; // A modifier *******
    private const VIEW = 'eleve/index.html.twig'; // A modifier *******
    private const PAGE = '_eleve'; // A modifier *******

    private ServiceEntityRepository $objetRepository;
    private TraitementController $controller;

    public function __construct(
        private EntityManagerInterface $em,
        private ManagerRegistry $registry,
        private FormFactoryInterface $formFactoryInterface,
        private RequestStack $requestStack
    ) {
        $this->objetRepository = new EleveRepository(registry: $registry, requestStack: $requestStack); // A modifier *******
        $this->controller = new TraitementController(formFactory: $formFactoryInterface);
    }

    #[Route(path: '', name: self::PREFIX_NAME, methods: ["GET", "POST"])]
    #[IsGranted(attribute: "afficher" . self::PAGE)]
    public function index(Request $request): Response
    {
        /**
         * Cette fonction index du controller permet l'affichage du template et l'ajout d'un nouvelle objet
         */
        $contenu = $this->controller->index_reinscription(
            request: $request,
            objetRepo: $this->objetRepository,
            em: $this->em,
            formTypeEleve: EleveTypeForm::class,
            nomFormulaireEleve: 'form_type_eleve',
            nomFormulaireClasse: 'form_type_classe',
        );

        if ($contenu['reponse'] instanceof Response) {
            return $contenu['reponse'];
        } else {
            return $this->render(
                view: self::VIEW,
                parameters: [
                    'form_reinscription' => $contenu['form_reinscription']->createView(),
                    'form_classe' => $contenu['form_classe']->createView(),
                ]
            );
        }
    }

    #[Route(path:'/reinscrire', name: self::PREFIX_NAME . "_reinscrire", methods: ["GET", "POST"])]
    #[IsGranted(attribute: "afficher" . self::PAGE)]
    public function reinscrire(Request $request) : Response
    {
        $id_classe = (int) ($request->request->all())['eleve_type_form']['classe'];
        $eleves = ($request->request->all())['choix']; // On récupère la liste des choix (id eleve)
        $cpt = 0;
        $code = 'ECHEC';
        $data = 'Elève(s) déjà inscrit(s) cette année scolaire.';


        if($id_classe)
        {
            $classe = $this->objetRepository->recherche_classe(id_classe: $id_classe);
            $objet_inscrire = $this->objetRepository->inscrire();

            // On inscrit chaque élève
            foreach($eleves as $id_eleve)
            {
                $eleve = $this->objetRepository->recherche_eleve(id_eleve: $id_eleve);
                if($eleve)
                {
                    // Si l'élève n'est pas encore inscrit on l'inscrit
                    if(!$this->objetRepository->inscrire_existe(eleve: $id_eleve))
                    {
                        $objet_inscrire = $this->objetRepository->inscrire();
                        $objet_inscrire->setClasse($classe);
                        $objet_inscrire->setEleve($eleve);

                        $this->em->persist(object: $objet_inscrire);
                        $this->em->flush();

                        $cpt++;

                        $code = 'SUCCES';
                        $data = $cpt;
                    }                    
                }
                
            }

        }else{
            $code = 'ECHEC';
            $data = "Veuillez renseigner la classe de destination.";
        }

        return new JsonResponse(data: [
            'code' => $code,
            'data' => $data,
        ]);
        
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
