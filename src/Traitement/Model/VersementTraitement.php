<?php

namespace App\Traitement\Model;

use Symfony\Component\Form\FormInterface;
use Doctrine\ORM\EntityManagerInterface;
use App\Traitement\Abstract\TraitementAbstract;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Symfony\Component\HttpFoundation\JsonResponse;
use App\Entity\Eleve;
use App\Entity\Inscrire;

final class VersementTraitement extends TraitementAbstract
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
            $classe = htmlentities(string: $data->getClasse()->getClasse());
            $date = $data->getDateAffichage();
            $eleve = $data->getEleve();
            $nomcomplet = htmlentities(string: $eleve->getNomComplet());
            $matricule = htmlentities(string: $eleve->getMatricule());
            $contact = htmlentities(string: $eleve->getContact());
            $contactparent = htmlentities(string: $eleve->getContactparent());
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
                $this->lien_a(id: $data->getId(), nom: $nom) . $v;
        }

        return $tab;
    }

    /**
     * traitementActionCheck est une méthode héritée de TraitementInterface
     * Elle traite l'action du chargement des données du formulaire de modification
     * @param mixed $mixe est un id
     * @return JsonResponse
     */
    public function traitementActionCheck(mixed $mixe = null) : JsonResponse
    {       
        // A modifier id_anneescolaire : 18         
        $data = $this->objetRepository->findByMatricule(matricule:strtoupper(string: $mixe), id_anneescolaire: 18);
        if($data !== null)
        {
            return $this->traitementCheckSucces(entity: $data);
        }else{
            return $this->traitementCheckEchec();
        } 
    }

    protected function getObjet(mixed $entity): array
    {
        $objet['id'] = $entity['id_inscrire'];
        $objet['classe'] = $entity['classe'];
        $objet['nom'] = htmlentities(string: $entity['nom'] . ' ' . $entity['prenoms']);
        return $objet;
    }

    protected function traitementCheckEchec() : JsonResponse
    {
        return new JsonResponse(data: [
            'code' => self::ECHEC,
            'message' => "Ce matricule est incorrecte."
        ]);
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
        $traitement = $this->traitementData_Versement(tableau: $objet);
        if ($traitement['estValide']) {
            return $this->traitementAjouterSucces(objet: $traitement['champs']);
        } else {
            return $this->traitementAjouterEchec(erreurs: $traitement['erreurs']);
        }
    }

    public function traitementAjouterSucces(mixed $objet): JsonResponse
    {
        // Travail à faire ici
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
        $this->entityManager->persist(object: $eleve);
        $this->entityManager->flush();

        
        $data->setEleve(eleve: $eleve);
        $this->entityManager->persist(object: $data);
        $this->entityManager->flush();

        return new JsonResponse(data: [
            'code' => self::SUCCES,
        ]);
    }

    /**
     * traitementData_Versement permet de traiter les données des champs du formulaire afin de vérifier
     * la validité des données
     * @param array $tableau Les données du formulaire à valider
     * @return array<array|bool> Un tableau associatif qui contien 3 clés : 
     * estValide: vérifie si les données du formulaire sont valides
     * champs: les données des champs du formualire
     * erreurs: la liste des erreurs en cas d'invalidité du formulaire
     */
    private function traitementData_Versement(array $tableau): array
    {
        // Les variables
        $objet = [];
        $objet["estValide"] = false;
        $champ = [];
        $erreurs = [];
        $valide = [];

        $champ['id'] = (int) $tableau['id'];
        $valide['id'] = $champ['id'];

        $champ['matricule'] = $tableau['matricule'];
        $valide['matricule'] = $champ['matricule'];

        $champ['montant'] = (int) $tableau['montant'];
        $valide['montant'] = $champ['montant'];

        $champ['dateVersement'] = $tableau['dateVersement'];

        $objet["champs"] = $champ;

        if ($valide['id'] and $valide['matricule'] and $valide['montant']) {
            // On vérifie si le montant est correcte
            $somme_versement = $this->objetRepository->findSommeVersementByInscrcire(id_inscrire: $valide['id']) ;
           
            if (!$somme_versement) {
                $objet["estValide"] = true;
            } else {

                // On récupère l'inscrire
                $inscrire = $this->objetRepository->findInscrireById(id_inscrire: $valide['id']);

                if($inscrire)
                {
                    // On récupère les frais scolaire
                    $fraisScolaire = $this->objetRepository->findFraisScolaire(
                        id_classe: $inscrire->getClasse()->getId(),
                    id_anneescolaire: $inscrire->getAnneeScolaire()->getId()
                    );

                    if($fraisScolaire)
                    {
                        // On récupère la somme des montants de réduction de l'élève
                        // A définir plus tard

                        // On détremine le reste à payer
                        $reste = $fraisScolaire - $somme_versement; // + la remise
                        if($reste <= $valide['montant'])
                        {
                            $objet["estValide"] = true;

                        }else{
                            $erreurs[] = "Vous avez entré un montant supérieur au reste à payer.";
                        }

                    }else{
                        $erreurs[] = "Veuillez ajouter les frais scolaire de cet inscrit.";
                    }
                }else{
                    $erreurs[] = "Cet élève n'existe pas.";
                }
            }
        } else {
            $erreurs[] = "Veuillez renseigner tous les champs.";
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
    protected function lien_a(int $id, string $nom): string
    {
        return <<<HTML
    <div class="d-sm-inline-flex">
        <a href="#" class="text-white mr-1 btn btn-success btn-sm editBtn" title="Modifier" data-id="$id" data-toggle="modal" data-target="#ajouterBackdrop"><i class="typcn typcn-edit"></i></a>
        <a href="#" class="text-white mr-1 btn btn-secondary btn-sm versementBtn" title="Versement" data-id="$id"><i class="typcn typcn-credit-card"></i></a>
        <a href="#" class="text-white mr-1 btn btn-warning btn-sm reductionBtn" title="Réduction" data-id="$id"><i class="typcn typcn-puzzle"></i></a>
        <a href="#" class="text-white btn btn-danger btn-sm deleteBtn" title="Supprimer" data-id="$id" data-nom="$nom"><i class="typcn typcn-trash"></i></a>
    </div>
HTML;
    }

}