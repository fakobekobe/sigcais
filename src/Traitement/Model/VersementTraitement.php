<?php

namespace App\Traitement\Model;

use Symfony\Component\Form\FormInterface;
use Doctrine\ORM\EntityManagerInterface;
use App\Traitement\Abstract\TraitementAbstract;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Symfony\Component\HttpFoundation\JsonResponse;
use App\Entity\Versement;
use Twig\Environment as TwigE;

final class VersementTraitement extends TraitementAbstract
{
    public function __construct(
        protected ?FormInterface $form = null,
        protected ?EntityManagerInterface $entityManager = null,
        protected ?ServiceEntityRepository $objetRepository = null,
        protected ?TwigE $twig = null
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
            $classe = htmlspecialchars(string: $data->getInscrire()->getClasse()->getClasse());
            $montant = number_format(num: $data->getMontant(),decimals: 0,decimal_separator: '', thousands_separator: ' ') ;
            $date = $data->getDateAffichage();

            $i++;
            $v = ($i != $nb) ? '!x!' : '';
            $tab .= $i . $separateur .
                $nomcomplet . $separateur .
                $matricule . $separateur .
                $classe . $separateur .
                $montant . $separateur .
                $date . $separateur .
                $this->lien_a(id: $data->getId(), nom: "Versement n°$i") . $v;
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
            // On récupère les infos du versement
            $liste['totalVersement']  = $this->objetRepository->findTotalVersementsByIdInscrire(id_inscrire: $data['id_inscrire']);          
            $inscrire = $this->objetRepository->findInscrireById(id_inscrire: $data['id_inscrire']);          
            $liste['scolariteTotal']  = $this->objetRepository->findFraisScolaire(id_classe:$inscrire->getClasse()->getId(), id_anneescolaire: $inscrire->getAnneeScolaire()->getId());          
            
            // On retourne le traitement echec lorsque les frais scolaire de cette classe ne sonts pas définies
            if($liste['scolariteTotal'] === null) return $this->traitementCheckEchec(message:"Veuillez définir les frais scolaire pour cette classe.");

            $liste['totalVerse']  = $this->objetRepository->findSommeVersementByInscrcire(id_inscrire: $data['id_inscrire']);          
            $liste['remise'] = $this->objetRepository->getSommeReductionByIdInscrire(id_inscrire: $data['id_inscrire']);          
            $liste['restePayer']  = $liste['scolariteTotal'] - ($liste['totalVerse'] + $liste['remise']);          
            
            $liste['data'] = $data;
            return $this->traitementCheckSucces(entity: $liste);
        }else{            
            return $this->traitementCheckEchec();
        } 
    }

    protected function traitementCheckEchec(string $message = "Ce matricule est incorrecte.") : JsonResponse
    {
        return new JsonResponse(data: [
            'code' => self::ECHEC,
            'message' => $message
        ]);
    }

    protected function getObjet(mixed $entity): array
    {
        $objet['id'] = $entity['data']['id_inscrire'];
        $objet['classe'] = htmlspecialchars(string: $entity['data']['classe']);
        $objet['nom'] = htmlspecialchars(string: $entity['data']['nom'] . ' ' . $entity['data']['prenoms']);

        $infos['totalVersement'] = $entity['totalVersement'];
        $infos['scolariteTotal'] = number_format(num: $entity['scolariteTotal'], decimals: 0, decimal_separator: '', thousands_separator: ' '); 
        $infos['totalVerse'] = number_format(num: $entity['totalVerse'], decimals: 0, decimal_separator: '', thousands_separator: ' ');
        $infos['remise'] = number_format(num: $entity['remise'], decimals: 0, decimal_separator: '', thousands_separator: ' ');
        $infos['restePayer'] = number_format(num: $entity['restePayer'], decimals: 0, decimal_separator: '', thousands_separator: ' ');

        $data['objet'] = $objet;
        $data['infos'] = $infos;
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
        $traitement = $this->traitementData_Versement(tableau: $objet);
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
         * @var Versement
         */
        $versement = $this->objetRepository->new();
        $versement->setInscrire(inscrire: $this->objetRepository->findInscrireById(id_inscrire: $objet['id']));
        $versement->setUser(user: $this->objetRepository->getUtilisateur());
        $versement->setMontant(montant: $objet['montant']);
        $versement->setDateVersement(dateVersement: new \DateTime(datetime: $objet['dateVersement']));
        $versement->setSupprimer(supprimer: false);

        $this->entityManager->persist(object: $versement);
        $this->entityManager->flush();

        // On gère l'envoie de SMS ici

        return new JsonResponse(data: [
            'code' => self::SUCCES,
        ]);
    }

    protected function traitementSuppressionSucces(mixed $objet) : JsonResponse
    {
        $objet->setSupprimer(supprimer: true);
        $this->entityManager->persist(object: $objet);
        $this->entityManager->flush();
        return new JsonResponse(data: [
            'code' => self::SUCCES,
            'message' => "Votre données a bien été supprimée."
        ]);
    }

    /**
     * traitementActionImprimer est une méthode héritée de TraitementInterface
     * Elle traite l'action de l'impression des données
     * @param mixed $mixe est l'id de l'objet à imprimer
     * @return JsonResponse
     */
    public function traitementActionImprimer(mixed $mixe = null) : JsonResponse
    {
        if($mixe)
        {
            $data['data'] = $this->objetRepository->imprimer_versement(id_versement: $mixe);
            $data['configuration'] = $this->objetRepository->getConfiguration();
            return $this->traitementImprimerSucces(mixe: $data);
        }else{
            return $this->traitementImprimerEchec();
        }
    }

    public function traitementImprimerSucces(mixed $mixe = null) : JsonResponse
    {
        return new JsonResponse(data: [
            'code' => self::SUCCES,
            'html' => $this->twig->render(name: "_includes/imprimer_versement.html.twig", context: [
                "data" => $mixe['data'], 
                "configuration" => $mixe['configuration'], 
                ])
        ]);
    }

    public function traitementImprimerEchec() : JsonResponse
    {
        return new JsonResponse(data: [
            'code' => self::ECHEC,
            'message' => "Impossible d'effectuer cette impression"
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
                        $remise = $this->objetRepository->getSommeReductionByIdInscrire(id_inscrire: $valide['id']);

                        // On détremine le reste à payer
                        $reste = $fraisScolaire - ($somme_versement + $remise);
                        if($reste >= $valide['montant'])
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
        <a href="#" class="mr-1 text-success printBtn h1" title="Imprimer" data-id="$id"><i class="typcn typcn-printer"></i></a>
        <a href="#" class="text-danger deleteBtn h1" title="Supprimer" data-id="$id" data-nom="$nom"><i class="typcn typcn-trash"></i></a>
    </div>
HTML;
    }

}