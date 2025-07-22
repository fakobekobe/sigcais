<?php

namespace App\Traitement\Model;

use ArrayIterator;
use Symfony\Component\Form\FormInterface;
use Doctrine\ORM\EntityManagerInterface;
use App\Traitement\Abstract\TraitementAbstract;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use App\Traitement\Trait\TraitementTrait;
use Symfony\Component\HttpFoundation\JsonResponse;
use App\Entity\Reduction;

final class ReductionTraitement extends TraitementAbstract
{
    use TraitementTrait;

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
            $nomcomplet = htmlspecialchars(string: $data->getInscrire()->getEleve()->getNomComplet());
            $matricule = htmlspecialchars(string: $data->getInscrire()->getEleve()->getMatricule());
            $montant = number_format(num: $data->getMontantReduction()->getMontant(), decimals: 0, decimal_separator: '', thousands_separator: ' ');
            $i++;
            $v = ($i != $nb) ? '!x!' : '';
            $tab .= $i . $separateur .
                $nomcomplet . $separateur .
                $matricule . $separateur .
                $montant . $separateur .
                $this->lien_a(id: $data->getId(), nom: "Réduction n°$i") . $v;
        }

        return $tab;
    }

    /**
     * traitementActionCheck est une méthode héritée de TraitementInterface
     * Elle traite l'action du chargement des données du formulaire de modification
     * @param mixed $mixe est un id
     * @return JsonResponse
     */
    public function traitementActionCheck(mixed $mixe = null): JsonResponse
    {
        // A modifier id_anneescolaire : 18 
        $data = is_array(value: $mixe) ? $mixe : $this->objetRepository->versement()->findByMatricule(matricule: strtoupper(string: $mixe), id_anneescolaire: 18);

        if ($data !== null) {
            return $this->traitementCheckSucces(entity: $data);
        } else {
            return $this->traitementCheckEchec();
        }
    }

    protected function traitementCheckEchec(string $message = "Ce matricule est incorrecte."): JsonResponse
    {
        return new JsonResponse(data: [
            'code' => self::ECHEC,
            'message' => $message
        ]);
    }

    protected function getObjet(mixed $entity): array
    {
        $data = [];

        if(count(value: $entity) == 1)
        {
            // Cas de l'action vérification
            // On récupère le matricule et l'id MontantReduction grâce à l'id reduction
            $data = $this->objetRepository->findByIdInscrireVerification(id_reduction: $entity[0]);
            
        }else{
            // Cas de l'action check
            $data['id'] = $entity['id_inscrire'];
        }
        
        return $data;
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
        $traitement = $this->traitementData(tableau: $objet);
        if ($traitement['estValide']) {
            return $this->traitementAjouterSucces(objet: $traitement['champs']);
        } else {
            return $this->traitementAjouterEchec(erreurs: $traitement['erreurs']);
        }
    }

    public function traitementAjouterSucces(mixed $objet): JsonResponse
    {
        // On persiste un versement
        /**
         * @var Reduction
         */
        $reduction = $this->objetRepository->new();     
        $reduction->setInscrire(inscrire: $this->objetRepository->versement()->findInscrireById(id_inscrire: $objet['id']));
        $reduction->setMontantReduction(montantReduction: $this->objetRepository->getMontantReduction(id: $objet['montantReduction']));

        $this->entityManager->persist(object: $reduction);
        $this->entityManager->flush();

        return new JsonResponse(data: [
            'code' => self::SUCCES,
        ]);
    }

    /**
     * traitementData permet de traiter les données des champs du formulaire afin de vérifier
     * la validité des données
     * @param array $tableau Les données du formulaire à valider
     * @return array<array|bool> Un tableau associatif qui contien 3 clés : 
     * estValide: vérifie si les données du formulaire sont valides
     * champs: les données des champs du formualire
     * erreurs: la liste des erreurs en cas d'invalidité du formulaire
     */
    private function traitementData(array $tableau): array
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

        $champ['montantReduction'] = (int) $tableau['montantReduction'];
        $valide['montantReduction'] = $champ['montantReduction'];

        $objet["champs"] = $champ;

        if ($valide['id'] and $valide['matricule'] and $valide['montantReduction']) {
            // On récupère l'inscrire
            $inscrire = $this->objetRepository->versement()->findInscrireById(id_inscrire: $valide['id']);

            if ($inscrire) {
                $objet["estValide"] = true;
            } else {
                $erreurs[] = "Cet élève n'existe pas.";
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
        <a href="#" class="text-white mr-1 btn btn-success btn-sm editBtn" title="Modifier" data-id="$id"><i class="typcn typcn-edit"></i></a>
        <a href="#" class="text-white btn btn-danger btn-sm deleteBtn" title="Supprimer" data-id="$id" data-nom="$nom"><i class="typcn typcn-trash"></i></a>
    </div>
HTML;
    }
}