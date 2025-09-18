<?php

namespace App\Traitement\Model;

use Symfony\Component\Form\FormInterface;
use Doctrine\ORM\EntityManagerInterface;
use App\Traitement\Abstract\TraitementAbstract;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Symfony\Component\HttpFoundation\JsonResponse;
use App\Entity\Eleve;
use App\Entity\Inscrire;


final class EleveTraitement extends TraitementAbstract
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
        $liste = $this->objetRepository->getListeInscrits_Annee_Classe(anneescolaire: $objet['anneescolaire'], classe: $objet['classe']);
        $data = [];
        if($liste)
        {
            $cpt = 0;
            foreach($liste as $inscrire)
            {
                $data[$cpt]['id'] = $inscrire->getEleve()->getId();
                $data[$cpt]['matricule'] = $inscrire->getEleve()->getMatricule();
                $data[$cpt]['nomComplet'] = $inscrire->getEleve()->getNomComplet();
                $cpt++;
            }
        }
        return new JsonResponse(data: [
            'code' => self::SUCCES,
            'data' => $data,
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
    private function traitementData(FormInterface $form): array
    {
        // Les variables
        $objet = [];
        $objet["estValide"] = false;
        $objet['erreurs'] = "";
        $champ = [];

        $champ['anneescolaire'] = (($form->all())['anneescolaire'])->getData();
        $champ['classe'] = (($form->all())['classe'])->getData();

        $objet["champs"] = $champ;

        if ($champ['anneescolaire'] and $champ['classe']) {
            $objet["estValide"] = true;
        }else{
            $objet['erreurs'] = 'Veuillez renseigner les champs.';
        }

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
        <a href="#" class="mr-1 text-success editBtn h1" title="Modifier" data-id="$id" data-toggle="modal" data-target="#ajouterBackdrop"><i class="typcn typcn-edit"></i></a>
        <a href="#" class="mr-1 text-secondary versementBtn h1" title="Versement" data-matricule="$matricule"><i class="typcn typcn-credit-card"></i></a>
        <a href="#" class="mr-1 text-warning reductionBtn h1" title="Réduction" data-matricule="$matricule"><i class="typcn typcn-puzzle"></i></a>
        <a href="#" class="text-danger deleteBtn h1" title="Supprimer" data-id="$id" data-nom="$nom"><i class="typcn typcn-trash"></i></a>
    </div>
HTML;
    }

}