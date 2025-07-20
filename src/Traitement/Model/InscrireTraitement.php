<?php

namespace App\Traitement\Model;

use Symfony\Component\Form\FormInterface;
use Doctrine\ORM\EntityManagerInterface;
use App\Traitement\Abstract\TraitementAbstract;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Symfony\Component\HttpFoundation\JsonResponse;
use App\Entity\Eleve;
use App\Entity\Inscrire;


final class InscrireTraitement extends TraitementAbstract
{
    public function __construct(
        protected ?FormInterface $form = null,
        protected ?EntityManagerInterface $entityManager = null,
        protected ?ServiceEntityRepository $objetRepository = null
    ) {
        parent::__construct(form: $form, entityManager: $entityManager, objetRepository: $objetRepository);
    }

    // Redéfinition des méthodes de TraitementAbstract -------------------------
    protected function chaine_data(array $tableau, ?string $propriete = null): string
    {
        $tab = "";
        $i = 0;
        $separateur = ';x;';
        $nb = count(value: $tableau);

        foreach ($tableau as $data) {
            //$annee = htmlentities(string: $data->getAnneeScolaire()->getAnnee());
            $classe = htmlspecialchars(string: $data->getClasse()->getClasse());
            $date = $data->getDateAffichage();
            $eleve = $data->getEleve();
            $nomcomplet = htmlspecialchars(string: $eleve->getNomComplet());
            $matricule = htmlspecialchars(string: $eleve->getMatricule());
            $contact = htmlspecialchars(string: $eleve->getContact());
            $contactparent = htmlspecialchars(string: $eleve->getContactparent());
            $nom = $nomcomplet . " : " . $classe;

            $i++;
            $v = ($i != $nb) ? '!x!' : '';
            $tab .= $i . $separateur .
                $nomcomplet . $separateur .
                $matricule . $separateur .
                $classe . $separateur .
                $contact . $separateur .
                $contactparent . $separateur .
                $date . $separateur .
                $this->lien(id: $data->getId(), nom: $nom, matricule: $matricule) . $v;
        }

        return $tab;
    }

    protected function getObjet(mixed $entity): array
    {
        $objet['id'] = $entity->getId();
        $objet['anneescolaire'] = $entity->getAnneeScolaire()->getId();
        $objet['classe'] = $entity->getClasse()->getId();
        $eleve = $entity->getEleve();
        $objet['nom'] = $eleve->getNom();
        $objet['prenoms'] = $eleve->getPrenoms();
        $objet['matricule'] = $eleve->getMatricule();
        $objet['contact'] = $eleve->getContact();
        $objet['contactparent'] = $eleve->getContactparent();
        $objet['dateInscription'] = $entity->getDateHTML();
        return $objet;
    }

    /**
     * traitementActionAjouter est une méthode héritée de TraitementInterface
     * Elle traite l'action d'ajout d'un objet
     * @param mixed $mixe est un booléen qui indique si le formulaire est valide
     * @param mixed $objet est l'objet à gérer en cas de champ select
     * @return JsonResponse
     */
    public function traitementActionAjouter(mixed $mixe = null, mixed $objet = null): JsonResponse
    {
        $traitement = $this->traitementData(form: $this->form);
        if ($traitement['estValide']) {
            return $this->traitementAjouterSucces(objet: $traitement['champs']);
        } else {
            return $this->traitementAjouterEchec(erreurs: $traitement['erreurs']);
        }
    }

    public function traitementAjouterSucces(mixed $objet): JsonResponse
    {
        // On persiste un eleve
        $RepoEleve = $this->entityManager->getRepository(className: Eleve::class);
        /**
         * @var Eleve
         */
        $eleve = $RepoEleve->new();
        $eleve->setNom(nom: strtoupper(string: $objet['nom']));
        $eleve->setPrenoms(prenoms: strtoupper(string: $objet['prenoms']));
        $eleve->setMatricule(matricule: strtoupper(string: $objet['matricule']));
        $eleve->setContact(contact: $objet['contact']);
        $eleve->setContactparent(contactparent: $objet['contactparent']);
        $this->entityManager->persist(object: $eleve);
        $this->entityManager->flush();

        // On persiste l'inscrire
        /**
         * @var Inscrire
         */
        $data = $this->form->getData();
        $data->setEleve(eleve: $eleve);
        $this->entityManager->persist(object: $data);
        $this->entityManager->flush();

        return new JsonResponse(data: [
            'code' => self::SUCCES,
        ]);
    }


    /**
     * traitementActionModifier est une méthode héritée de TraitementInterface
     * Elle traite l'action de modification d'un objet
     * @param mixed $mixe est un objet annéescolaire ou null
     * @return JsonResponse
     */
    public function traitementActionModifier(mixed $mixe = null, bool $select = false): JsonResponse
    {   
        $traitement = $this->traitementData(form: $this->form, id_objet: $mixe->getEleve()->getId());   

        if ($this->form->isSubmitted()) {
            if ($mixe) {
                if ($traitement['estValide']) {
                    return $this->traitementModifierSucces(objet: $traitement['champs']);
                } else {
                    return $this->traitementModifierEchec(erreurs: $traitement['erreurs']);
                }
            } else {
                return $this->traitementModifierEchec(erreurs: $traitement['erreurs']);
            }
        } else {
            return $this->traitementModifierEchec(erreurs: $traitement['erreurs']);
        }
    }

    public function traitementModifierSucces(mixed $objet = null): JsonResponse
    {
        // On persiste l'inscrire
        /**
         * @var Inscrire
         */
        $data = $this->form->getData();

        // On persiste un eleve
        $RepoEleve = $this->entityManager->getRepository(className: Eleve::class);
        $eleve = $RepoEleve->findOneBy(criteria: ['id' => $data->getId()]);

        $eleve->setNom(nom: strtoupper(string: $objet['nom']));
        $eleve->setPrenoms(prenoms: strtoupper(string: $objet['prenoms']));
        $eleve->setMatricule(matricule: strtoupper(string: $objet['matricule']));
        $eleve->setContact(contact: $objet['contact']);
        $eleve->setContactparent(contactparent: $objet['contactparent']);
        //$this->entityManager->persist(object: $eleve);
        $this->entityManager->flush();

        
        $data->setEleve(eleve: $eleve);
        //$this->entityManager->persist(object: $data);
        $this->entityManager->flush();

        return new JsonResponse(data: [
            'code' => self::SUCCES,
        ]);
    }


    /**
     * traitementData permet de traiter les données des champs du formulaire afin de vérifier 
     * la validité des données
     * @param \Symfony\Component\Form\FormInterface $form Le formulaire à manipuler
     * @return array<array|bool> Un tableau associatif qui contien 3 clés : 
     * estValide: vérifie si les données du formulaire sont valides
     * champs: les données des champs du formualire
     * erreurs: la liste des erreurs en cas d'invalidité du formulaire
     */
    private function traitementData(FormInterface $form, int $id_objet = null): array
    {
        // Les variables
        $objet = [];
        $objet["estValide"] = false;
        $champ = [];
        $erreurs = [];
        $valide = [];

        $champ['anneescolaire'] = (($form->all())['anneescolaire'])->getData();
        $valide['anneescolaire'] = $champ['anneescolaire'];

        $champ['classe'] = (($form->all())['classe'])->getData();
        $valide['classe'] = $champ['classe'];

        $champ['nom'] = (($form->all())['nom'])->getData();
        $valide['nom'] = $champ['nom'];

        $champ['prenoms'] = (($form->all())['prenoms'])->getData();

        $champ['matricule'] = (($form->all())['matricule'])->getData();
        $valide['matricule'] = $champ['matricule'];

        $champ['contact'] = (($form->all())['contact'])->getData();
        $champ['contactparent'] = (($form->all())['contactparent'])->getData();
        $champ['dateInscription'] = (($form->all())['dateInscription'])->getData();

        $objet["champs"] = $champ;

        if ($valide['anneescolaire'] and $valide['classe'] and $valide['nom'] and $valide['matricule']) {
            // On vérifie si le matricule existe déjà
            $RepoEleve = $this->entityManager->getRepository(className: Eleve::class); // On récupère le repository
            $eleve = $RepoEleve->findOneBy(criteria: ['matricule' => strtoupper(string: $valide['matricule'])]);
           
            if (!$eleve) {
                $objet["estValide"] = true;
            } else {
                if($id_objet AND $eleve->getId() == $id_objet)
                {
                    $objet["estValide"] = true;
                }else{
                    $erreurs['matricule'][] = "Ce matricule existe déjà";
                }
            }
        } else {
            foreach ($valide as $key => $data) {
                if (!$data) {
                    $erreurs[$key][] = "Veuillez renseigner ce champ.";
                }
            }
        }

        $objet["erreurs"] = $erreurs;

        return $objet;
    }

    /**
     * Summary of lien_a
     * @param int $id
     * @param string $nom
     * @return string
     */
    protected function lien(int $id, string $nom, string $matricule): string
    {
        return <<<HTML
    <div class="d-sm-inline-flex">
        <a href="#" class="text-white mr-1 btn btn-success btn-sm editBtn" title="Modifier" data-id="$id" data-toggle="modal" data-target="#ajouterBackdrop"><i class="typcn typcn-edit"></i></a>
        <a href="#" class="text-white mr-1 btn btn-secondary btn-sm versementBtn" title="Versement" data-id="$id" data-matricule="$matricule"><i class="typcn typcn-credit-card"></i></a>
        <a href="#" class="text-white mr-1 btn btn-warning btn-sm reductionBtn" title="Réduction" data-id="$id"><i class="typcn typcn-puzzle"></i></a>
        <a href="#" class="text-white btn btn-danger btn-sm deleteBtn" title="Supprimer" data-id="$id" data-nom="$nom"><i class="typcn typcn-trash"></i></a>
    </div>
HTML;
    }

}