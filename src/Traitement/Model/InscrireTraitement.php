<?php

namespace App\Traitement\Model;

use Symfony\Component\Form\FormInterface;
use Doctrine\ORM\EntityManagerInterface;
use App\Traitement\Abstract\TraitementAbstract;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Symfony\Component\HttpFoundation\JsonResponse;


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

        foreach($tableau as $data)
        {
            $valeur = number_format(
                    num: $data->getMontant(), 
                    decimals:0, 
                    decimal_separator:'', 
                    thousands_separator:' '
                );
            
            $annee = htmlentities(string: $data->getAnneeScolaire()->getAnnee());
            $classe = htmlentities(string: $data->getClasse()->getClasse());
            $nom = $annee . " : " . $classe . " : " . $valeur;

            $i++;
            $v = ($i != $nb) ? '!x!':'';
            $tab .=  $i . $separateur . 
            $annee . $separateur . 
            $classe . $separateur . 
            $valeur . $separateur . 
            $this->lien_a(id: $data->getId(), nom: $nom) . $v;
        }

        return $tab;
    }

    protected function getObjet(mixed $entity): array
    {
        $objet['id'] = $entity->getId();
        $objet['montant'] = $entity->getMontant();
        $objet['anneescolaire'] = $entity->getAnneeScolaire()->getId();
        $objet['classe'] = $entity->getClasse()->getId();
        return $objet;
    }

    /**
     * traitementActionAjouter est une méthode héritée de TraitementInterface
     * Elle traite l'action d'ajout d'un objet
     * @param mixed $mixe est un booléen qui indique si le formulaire est valide
     * @param mixed $objet est l'objet à gérer en cas de champ select
     * @return JsonResponse
     */
    public function traitementActionAjouter(mixed $mixe = null, mixed $objet = null) : JsonResponse
    {    
        $traitement = $this->traitementData(form: $this->form);
        if($traitement['estValide'])
        {
            return $this->traitementAjouterSucces(objet: $traitement['champs']);
        }else{
            return $this->traitementAjouterEchec(erreurs: $traitement['erreurs']);
        }
    }

    public function traitementAjouterSucces(mixed $objet): JsonResponse
    {
        dd($objet); // La suite ici
        $objet = $this->form->getData();
        $this->entityManager->persist(object: $objet);
        $this->entityManager->flush();
        return new JsonResponse(data: [
            'code' => self::SUCCES,
        ]);
    }

    /**
     * Summary of traitementData
     * @param \Symfony\Component\Form\FormInterface $form
     * @return array<array|bool>
     */
     * Cette fonction permet de traiter les données des champs du formulaire afin de vérifier 
     * la validité des données
     * @param form Le formulaire à manipuler
     * @return array Un tableau associatif qui contien 3 clés : 
     * estValide: vérifie si les données du formulaire sont valides
     * champs: les données des champs du formualire
     * erreurs: la liste des erreurs en cas d'invalidité du formulaire
     */
    private function traitementData(FormInterface $form): array
    {
        // Les variables
        $objet = [];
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

        if($valide['anneescolaire'] AND $valide['classe'] AND $valide['nom'] AND $valide['matricule'])
        {
            $objet["estValide"] = true;
        }else{
            foreach($valide as $key => $data)
            {
                if(!$data)
                {
                    $erreurs[$key][] = "Veuillez renseigner ce champ.";
                }
            }

            $objet["erreurs"] = $erreurs;
            $objet["estValide"] = false;
        }

        return $objet;
    }

}