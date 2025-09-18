<?php

namespace App\Traitement\Controller;

use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Symfony\Component\Form\FormFactoryInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Doctrine\ORM\EntityManagerInterface;
use App\Traitement\Utilitaire\Utilitaire;
use Symfony\Component\Security\Core\User\UserInterface;
use Twig\Environment as TwigE;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;


final class TraitementController
{
    public function __construct(private ?FormFactoryInterface $formFactory = null)
    {
    }

    /**
     * index est une méthode qui permet la gestion de l'affichage du template et de l'ajout d'un objet
     * @param \Symfony\Component\HttpFoundation\Request $request
     * @param \Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository $objetRepo
     * @param \Doctrine\ORM\EntityManagerInterface $em
     * @param string $formType
     * @param string $nomFormulaire
     * @return array est un tableau qui contient le contenu json ou null selon le cas et un formulaire.
     */
    public function index(
        Request $request,
        ServiceEntityRepository $objetRepo,
        EntityManagerInterface $em,
        string $formType,
        string $nomFormulaire = "form_type",
        mixed $mixe = null
    ): array {
        $retour = [];
        $objet = $objetRepo->new();
        $form = $this->formFactory->create(type: $formType, data: $objet, options: [
            'attr' => ['id' => $nomFormulaire]
        ]);

        $form->handleRequest(request: $request);
        $retour['form'] = $form;

        if ($form->isSubmitted()) {
            // La variable de vérification de la validation du formulaire
            $is_valide = $form->isValid();
            $objet = null;

            //Gestion du cas du select lorsque la variable $mixe existe ----------------------  
            if ($mixe) {
                $erreur = Utilitaire::getErreur(form: $form);
                if (count(value: $erreur) <= 1 && $erreur[$mixe['libelle']] && $mixe['objet']) {
                    $is_valide = true;
                    $objet = $mixe['objet'];
                }
            }
            //--------------------------------------------------------------------------------

            // On instancie un objet qui hérite de TraitementInterface pour gérer le traitement
            $objetRepo->initTraitement(formInterface: $form, entityManager: $em, repo: $objetRepo);

            // On appelle la méthode getTraitement qui nous retourne un objet de type traitementInterface
            // Ensuite on appelle la méthode appropriée pour traiter l'action
            $retour['reponse'] = ($objetRepo->getTraitement())->traitementActionAjouter(mixe: $is_valide, objet: $objet);
            return $retour;
        } else {
            $retour['reponse'] = null;
            return $retour;
        }
    }

    public function index_utilisateur(
        Request $request,
        ServiceEntityRepository $objetRepo,
        EntityManagerInterface $em,
        string $formType,
        string $nomFormulaire = "form_type",
        ?UserPasswordHasherInterface $userPasswordHasher = null
    ): array {
        $retour = [];
        $objet = $objetRepo->new();
        $form = $this->formFactory->create(type: $formType, data: $objet, options: [
            'attr' => ['id' => $nomFormulaire,]
        ]);

        $form->handleRequest(request: $request);
        $retour['form'] = $form;

        if ($form->isSubmitted()) {
            // La variable de vérification de la validation du formulaire
            $is_valide = $form->isValid();
            $objet = null;

            // On instancie un objet qui hérite de TraitementInterface pour gérer le traitement
            $objetRepo->initTraitement(formInterface: $form, entityManager: $em, repo: $objetRepo, userPasswordHasher: $userPasswordHasher);

            // On appelle la méthode getTraitement qui nous retourne un objet de type traitementInterface
            // Ensuite on appelle la méthode appropriée pour traiter l'action
            $retour['reponse'] = ($objetRepo->getTraitement())->traitementActionAjouter(mixe: $is_valide, objet: $objet);
            return $retour;
        } else {
            $retour['reponse'] = null;
            return $retour;
        }
    }

    /**
     * index est une méthode qui permet la gestion de l'affichage du template et de l'ajout d'un objet
     * @param \Symfony\Component\HttpFoundation\Request $request
     * @param \Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository $objetRepo
     * @param \Doctrine\ORM\EntityManagerInterface $em
     * @param string $formType
     * @param string $nomFormulaire
     * @return array est un tableau qui contient le contenu json ou null selon le cas et un formulaire.
     */
    public function index_inscription(
        Request $request,
        ServiceEntityRepository $objetRepo,
        EntityManagerInterface $em,
        string $formTypeInscription,
        string $nomFormulaireInscription,
        string $formTypeVersement,
        string $nomFormulaireVersement,
        string $formTypeReduction,
        string $nomFormulaireReduction,
    ): array {
        $retour = [];
        // Création du formulaire inscription
        $objet_inscription = $objetRepo->new();
        $form_inscription = $this->formFactory->create(type: $formTypeInscription, data: $objet_inscription, options: [
            'attr' => ['id' => $nomFormulaireInscription]
        ]);

        $form_importer_eleve = $this->formFactory->create(type: $formTypeInscription,data: $objet_inscription, options: [
            'inscription' => false,
            'attr' => ['id' => 'type_form_importer', 'enctype' => 'multipart/form-data']
        ]);

        // Création du formulaire versement
        $objet_versement = $objetRepo->versement();
        $form_versement = $this->formFactory->create(type: $formTypeVersement, data: $objet_versement, options: [
            'attr' => ['id' => $nomFormulaireVersement]
        ]);

        // Création du formulaire reduction
        $objet_reduction = $objetRepo->reduction();
        $form_reduction = $this->formFactory->create(type: $formTypeReduction, data: $objet_reduction, options: [
            'attr' => ['id' => $nomFormulaireReduction]
        ]);

        $form_inscription->handleRequest(request: $request);
        $retour['form_inscription'] = $form_inscription;
        $retour['form_importer_eleve'] = $form_importer_eleve;
        $retour['form_versement'] = $form_versement;
        $retour['form_reduction'] = $form_reduction;

        if ($form_inscription->isSubmitted()) {
            // La variable de vérification de la validation du formulaire
            $is_valide = $form_inscription->isValid();
            $objet = null;

            // On instancie un objet qui hérite de TraitementInterface pour gérer le traitement
            $objetRepo->initTraitement(formInterface: $form_inscription, entityManager: $em, repo: $objetRepo);

            // On appelle la méthode getTraitement qui nous retourne un objet de type traitementInterface
            // Ensuite on appelle la méthode appropriée pour traiter l'action
            $retour['reponse'] = ($objetRepo->getTraitement())->traitementActionAjouter(mixe: $is_valide, objet: $objet);
            return $retour;
        } else {
            $retour['reponse'] = null;
            return $retour;
        }
    }

    public function index_reinscription(
        Request $request,
        ServiceEntityRepository $objetRepo,
        EntityManagerInterface $em,
        string $formTypeEleve,
        string $nomFormulaireEleve,
        string $nomFormulaireClasse,
    ): array {
        $retour = [];
        // Création du formulaire inscription
        $form_reinscription = $this->formFactory->create(type: $formTypeEleve, options: [
            'attr' => ['id' => $nomFormulaireEleve]
        ]);

        $form_classe = $this->formFactory->create(type: $formTypeEleve, options: [
            'annee' => false,
            'attr' => ['id' => $nomFormulaireClasse, 'action' => "eleve/reinscrire"]
        ]);

        $form_reinscription->handleRequest(request: $request);
        $retour['form_reinscription'] = $form_reinscription;
        $retour['form_classe'] = $form_classe;

        if ($form_reinscription->isSubmitted()) {
            // La variable de vérification de la validation du formulaire
            $is_valide = $form_reinscription->isValid();
            $objet = null;

            // On instancie un objet qui hérite de TraitementInterface pour gérer le traitement
            $objetRepo->initTraitement(formInterface: $form_reinscription, entityManager: $em, repo: $objetRepo);

            // On appelle la méthode getTraitement qui nous retourne un objet de type traitementInterface
            // Ensuite on appelle la méthode appropriée pour traiter l'action
            $retour['reponse'] = ($objetRepo->getTraitement())->traitementActionAjouter(mixe: $is_valide, objet: $objet);
            return $retour;
        } else {
            $retour['reponse'] = null;
            return $retour;
        }
    }

    /**
     * index_page est une méthode qui permet la gestion de l'affichage du template et de l'ajout d'un objet
     * @param \Symfony\Component\HttpFoundation\Request $request
     * @param \Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository $objetRepo
     * @param \Doctrine\ORM\EntityManagerInterface $em
     * @return array est un tableau qui contient le contenu json ou null selon le cas et un formulaire.
     */
    public function index_page(
        Request $request,
        ServiceEntityRepository $objetRepo,
        EntityManagerInterface $em,
    ): array {
        $retour = [];

        if ($request->isMethod(method: 'POST')) {

            // On instancie un objet qui hérite de TraitementInterface pour gérer le traitement
            $objetRepo->initTraitement(entityManager: $em, repo: $objetRepo);

            // On appelle la méthode getTraitement qui nous retourne un objet de type traitementInterface
            // Ensuite on appelle la méthode appropriée pour traiter l'action
            $retour['reponse'] = ($objetRepo->getTraitement())->traitementActionAjouter(mixe: true, objet: null);
            return $retour;
        } else {
            $retour['reponse'] = null;
            return $retour;
        }
    }

    /**
     * index_page est une méthode qui permet la gestion de l'affichage du template et de l'ajout d'un objet
     * @param \Symfony\Component\HttpFoundation\Request $request
     * @param \Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository $objetRepo
     * @param \Doctrine\ORM\EntityManagerInterface $em
     * @return array est un tableau qui contient le contenu json ou null selon le cas et un formulaire.
     */
    public function index_groupe_utilisateur(
        Request $request,
        ServiceEntityRepository $objetRepo,
        EntityManagerInterface $em,
    ): array {
        $retour = [];

        if ($request->isMethod(method: 'POST')) {
            // On récupère les données du formulaire (groupe et gerant)
            $objet = $request->request->all();

            // On instancie un objet qui hérite de TraitementInterface pour gérer le traitement
            $objetRepo->initTraitement(entityManager: $em, repo: $objetRepo);

            // On appelle la méthode getTraitement qui nous retourne un objet de type traitementInterface
            // Ensuite on appelle la méthode appropriée pour traiter l'action
            $retour['reponse'] = ($objetRepo->getTraitement())->traitementActionAjouter(mixe: true, objet: $objet);
            return $retour;
        } else {
            $retour['reponse'] = null;
            return $retour;
        }
    }

    /**
     * index est une méthode qui permet la gestion de l'affichage du template et de l'ajout d'un objet
     * @param \Symfony\Component\HttpFoundation\Request $request
     * @param \Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository $objetRepo
     * @param \Doctrine\ORM\EntityManagerInterface $em
     * @param string $formType
     * @param string $nomFormulaire
     * @return array est un tableau qui contient le contenu json ou null selon le cas et un formulaire.
     */
    public function ajouter(
        Request $request,
        ServiceEntityRepository $objetRepo,
        EntityManagerInterface $em,
        ?string $nomForm = null,
        ?array $data = null,
    ): Response {
        // On récupère les données soit à partir de la requête ou de data
        $objet = $data ?: ($request->request->all())[$nomForm];

        // On instancie un objet qui hérite de TraitementInterface pour gérer le traitement
        $objetRepo->initTraitement(entityManager: $em, repo: $objetRepo);

        // On appelle la méthode getTraitement qui nous retourne un objet de type traitementInterface
        // Ensuite on appelle la méthode appropriée pour traiter l'action
        return ($objetRepo->getTraitement())->traitementActionAjouter(mixe: true, objet: $objet);
    }

    /**
     * index est une méthode qui permet la gestion de l'affichage du template et de l'ajout d'un objet
     * @param \Symfony\Component\HttpFoundation\Request $request
     * @param \Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository $objetRepo
     * @param \Doctrine\ORM\EntityManagerInterface $em
     * @return array est un tableau qui contient le contenu json ou null selon le cas et un formulaire.
     */
    public function formulaire(
        Request $request,
        ServiceEntityRepository $objetRepo,
        EntityManagerInterface $em,
        mixed $objet = null,
    ): Response {
        // On instancie un objet qui hérite de TraitementInterface pour gérer le traitement
        $objetRepo->initTraitement(entityManager: $em, repo: $objetRepo);

        // On appelle la méthode getTraitement qui nous retourne un objet de type traitementInterface
        // Ensuite on appelle la méthode appropriée pour traiter l'action
        return ($objetRepo->getTraitement())->traitementActionFormulaire(mixe: $objet);
    }

    /**
     * liste est une méthode qui permet la gestion de l'affichage de la liste des objets
     * @param \Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository $objetRepo
     * @return \Symfony\Component\HttpFoundation\Response une liste d'objet ou une liste vide
     */
    public function liste(ServiceEntityRepository $objetRepo, array $critaire = null): Response
    {
        $critaire = $critaire ?: [];
        // On instancie un objet qui hérite de TraitementInterface pour gérer le traitement
        $objetRepo->initTraitement(repo: $objetRepo);

        // On récupère la liste des objets
        $liste = $objetRepo->findBy(criteria: $critaire, orderBy: ['id' => "DESC"]);

        // On appelle la méthode getTraitement qui nous retourne un objet de type traitementInterface
        // Ensuite on appelle la méthode appropriée pour traiter l'action
        return ($objetRepo->getTraitement())->traitementActionLister(mixe: $liste);
    }

    /**
     * check est une méthode qui permet la gestion du chargement des données pour la modification du formulaire
     * @param \Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository $objetRepo
     * @param mixed $id
     * @return \Symfony\Component\HttpFoundation\Response Un objet contenu les champs du formulaire
     */
    public function check(ServiceEntityRepository $objetRepo, mixed $id): Response
    {
        // On instancie un objet qui hérite de TraitementInterface pour gérer le traitement
        $objetRepo->initTraitement(repo: $objetRepo);

        // On appelle la méthode getTraitement qui nous retourne un objet de type traitementInterface
        // Ensuite on appelle la méthode appropriée pour traiter l'action
        return ($objetRepo->getTraitement())->traitementActionCheck(mixe: $id);
    }

    /**
     * modifier est une méthode qui permet la modification du formulaire
     * @param \Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository $objetRepo
     * @param \Doctrine\ORM\EntityManagerInterface $em
     * @param \Symfony\Component\HttpFoundation\Request $request
     * @param int $id
     * @param string $formType
     * @param string $nomFormulaire
     * @return \Symfony\Component\HttpFoundation\Response Le code SUCCES ou ECHEC
     */
    public function modifier(
        ServiceEntityRepository $objetRepo,
        EntityManagerInterface $em,
        Request $request,
        int $id,
        string $formType,
        string $nomFormulaire = "form_type",
        mixed $mixe = null,
        ?UserPasswordHasherInterface $userPasswordHasher = null
    ): Response {
        $objet = $objetRepo->findOneBy(criteria: ['id' => $id]);
        $form = $this->formFactory->create(type: $formType, data: $objet, options: [
            'attr' => ['id' => $nomFormulaire]
        ]);

        $form->handleRequest(request: $request);
        $is_select = false;
        //Gestion du cas du select lorsque la variable $mixe existe ----------------------  
        if ($mixe) {
            $erreur = Utilitaire::getErreur(form: $form);
            if (count(value: $erreur) <= 1 && $erreur[$mixe['libelle']] && $mixe['objet']) {
                $objet->setType(type: $mixe['objet']);
                $is_select = true;
            }
        }
        //--------------------------------------------------------------------------------

        // On instancie un objet qui hérite de TraitementInterface pour gérer le traitement
        if ($userPasswordHasher) {
            $objetRepo->initTraitement(formInterface: $form, entityManager: $em, userPasswordHasher: $userPasswordHasher);

        } else {
            $objetRepo->initTraitement(formInterface: $form, entityManager: $em);
        }

        // On appelle la méthode getTraitement qui nous retourne un objet de type traitementInterface
        // Ensuite on appelle la méthode appropriée pour traiter l'action
        return ($objetRepo->getTraitement())->traitementActionModifier(mixe: $objet, select: $is_select);
    }

        /**
     * modifier_groupe_gerant est une méthode qui permet la modification du formulaire
     * @param \Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository $objetRepo
     * @param \Doctrine\ORM\EntityManagerInterface $em
     * @param \Symfony\Component\HttpFoundation\Request $request
     * @param int $id
     * @return \Symfony\Component\HttpFoundation\Response Le code SUCCES ou ECHEC
     */
    public function modifier_groupe_utilisateur(
        ServiceEntityRepository $objetRepo,
        EntityManagerInterface $em,
        Request $request,
        int $id,
        ?UserInterface $user = null,
    ): Response {
        // On récupère les données du formulaire (groupe et gerant)
        $objet['data'] = $request->request->all();
        $objet['id'] = $id;
        $objet['user'] = $user;

        // On instancie un objet qui hérite de TraitementInterface pour gérer le traitement
        $objetRepo->initTraitement(entityManager: $em, repo: $objetRepo);


        // On appelle la méthode getTraitement qui nous retourne un objet de type traitementInterface
        // Ensuite on appelle la méthode appropriée pour traiter l'action
        return ($objetRepo->getTraitement())->traitementActionModifier(mixe: $objet, select: false);
    }



    /**
     * supprimer est une méthode qui permet la suppression d'un objet
     * @param \Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository $objetRepo
     * @param \Doctrine\ORM\EntityManagerInterface $em
     * @param int $id
     * @return \Symfony\Component\HttpFoundation\Response Le code SUCCES ou ECHEC et le message à afficher à l'utilisateur
     */
    public function supprimer(ServiceEntityRepository $objetRepo, EntityManagerInterface $em, int $id): Response
    {
        // On instancie un objet qui hérite de TraitementInterface pour gérer le traitement
        $objetRepo->initTraitement(entityManager: $em, repo: $objetRepo);

        // On appelle la méthode getTraitement qui nous retourne un objet de type traitementInterface
        // Ensuite on appelle la méthode appropriée pour traiter l'action
        return ($objetRepo->getTraitement())->traitementActionSupprimer(mixe: $id);
    }

    /**
     * select est une méthode qui permet la gestion de la sélection d'une liste déroulante d'un objet
     * @param \Symfony\Component\HttpFoundation\Request $request
     * @param \Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository $objetRepo
     * @return Response est un tableau qui contient le contenu json ou null selon le cas et un formulaire.
     */
    public function select(Request $request, ServiceEntityRepository $objetRepo): Response
    {
        // On récupère les paramètres du formulaire envoyé depuis le js
        $id = $request->request->get(key: 'id');
        $id = $id ?: 0;
        $label = $request->request->get(key: 'label');

        // On instancie un objet qui hérite de TraitementInterface pour gérer le traitement
        $objetRepo->initTraitement(repo: $objetRepo);

        // On appelle la méthode getTraitement qui nous retourne un objet de type traitementInterface
        // Ensuite on appelle la méthode appropriée pour traiter l'action

        $ob = $objetRepo->getTraitement();
        return $ob->traitementActionSelect(label: $label, mixe: $id);
    }

    /**
     * imprimer est une méthode qui permet l'impression des données
     * @param \Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository $objetRepo
     * @param int $id
     * @return \Symfony\Component\HttpFoundation\Response Le code SUCCES ou ECHEC et le message à afficher à l'utilisateur
     */
    public function imprimer(ServiceEntityRepository $objetRepo, int $id, TwigE $twig): Response
    {
        // On instancie un objet qui hérite de TraitementInterface pour gérer le traitement
        /**
         * @var \App\Repository\VersementRepository
         */
        $objet = $objetRepo;
        $objet->initTraitement(repo: $objetRepo, twig: $twig);

        // On appelle la méthode getTraitement qui nous retourne un objet de type traitementInterface
        // Ensuite on appelle la méthode appropriée pour traiter l'action
        return ($objetRepo->getTraitement())->traitementActionImprimer(mixe: $id);
    }

    public function afficher(ServiceEntityRepository $objetRepo, int $id): Response
    {
        // On instancie un objet qui hérite de TraitementInterface pour gérer le traitement
        $objetRepo->initTraitement(repo: $objetRepo);

        // On appelle la méthode getTraitement qui nous retourne un objet de type traitementInterface
        // Ensuite on appelle la méthode appropriée pour traiter l'action
        return ($objetRepo->getTraitement())->traitementActionAfficher(mixe: $id);
    }

}