<?php

namespace App\Traitement\Model;

use Symfony\Component\Form\FormInterface;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use App\Traitement\Abstract\TraitementAbstract;
use Symfony\Component\HttpFoundation\JsonResponse;
use App\Traitement\Utilitaire\Utilitaire;

final class GroupeUtilisateurTraitement extends TraitementAbstract
{
    public function __construct(
        protected ?FormInterface $form = null,
        protected ?EntityManagerInterface $entityManager = null,
        protected ?ServiceEntityRepository $objetRepository = null
    ) {
        parent::__construct(form: $form, entityManager: $entityManager, objetRepository: $objetRepository);
    }

    // Redéfinition des méthodes de TraitementAbstract -------------------------
    public function traitementActionFormulaire(mixed $mixe = null): JsonResponse
    {
        $utilisateurs = $this->objetRepository->utilisateurs();
        $groupes = $this->objetRepository->groupes();

        $reponse = [];

        if ($groupes) {
            $reponse['groupe'] = Utilitaire::chaineFormulaire(tableau: $groupes, class: 'cocher_groupe', nom: 'getNom', input_name: 'groupe', type: 'groupe', data: $mixe, objetRepository: $this->objetRepository);
        } else {
            $reponse['groupe'] = '<h6>Aucun Groupe disponible</h6>';
        }

        if ($utilisateurs) {
            $reponse['utilisateur'] = Utilitaire::chaineFormulaire(tableau: $utilisateurs, class: 'cocher_gerant', nom: 'getNom', input_name: 'gerant', type: 'gerant', data: $mixe, objetRepository: $this->objetRepository);
        } else {
            $reponse['utilisateur'] = '<h6>Aucun Utilisateur disponible</h6>';
        }

        return new JsonResponse(data: [
            'code' => static::SUCCES,
            'html' => $reponse
        ]);
    }

    protected function getObjet(mixed $entity): array
    {
        $objet['id'] = $entity->getId();
        $objet['user'] = $entity->getUser()->getNom();
        $objet['groupe'] = $entity->getGroupe()->getNom();
        return $objet;
    }

    protected function chaine_data(array $tableau, ?string $propriete = null): string
    {
        $tableau = $this->objetRepository->getGroupeUtilisateur();
        $tab = "";
        $i = 0;
        $separateur = ';x;';
        $nb = count(value: $tableau);

        foreach ($tableau as $data) {
            $id = $data['id'];
            $groupe = ucfirst(string: htmlspecialchars(string: $data['groupe']));
            $utilisateurs = ucfirst(string: htmlspecialchars(string: $data['utilisateurs']));

            $i++;
            $v = ($i != $nb) ? '!x!' : '';
            $tab .= $i . $separateur .
                $groupe . $separateur .
                $utilisateurs . $separateur .
                $this->lien_a(id: $id, nom: $groupe) . $v;
        }

        return $tab;
    }

    public function traitementAjouterSucces(mixed $objet): JsonResponse
    {
        $code = self::ECHEC;

        if (!empty($objet['groupe']) and !empty($objet['gerant'])) {
            foreach ($objet['groupe'] as $id_groupe) {
                foreach ($objet['gerant'] as $id_utilisateur) {
                    if (
                        $utilisateur = $this->objetRepository->utilisateur(id_utilisateur: $id_utilisateur) and
                        $groupe = $this->objetRepository->groupe(id_groupe: $id_groupe)
                    ) {
                        if (!$this->objetRepository->existe(groupe: $groupe, user: $utilisateur)) {
                            $data = $this->objetRepository->new();
                            $data->setUser($utilisateur);
                            $data->setGroupe($groupe);
                            $this->entityManager->persist(object: $data);
                            // On ajoute les roles de l'utilisateurs
                            Utilitaire::AjouteDroitUtilisateur(id_groupe: $id_groupe, objetRepo: $this->objetRepository, utilisateurs: [$utilisateur]);
                            $this->entityManager->flush();

                            
                            $code = self::SUCCES;
                        }
                    }

                }
            }
        }

        return new JsonResponse(data: [
            'code' => $code,
        ]);
    }

    public function traitementActionSupprimer(mixed $mixe = null): JsonResponse
    {
        $objet['data'] = $this->objetRepository->findBy(criteria: ['groupe' => $mixe]);
        if ($objet['data']) {
            $objet['id_groupe'] = $mixe;
            return $this->traitementSuppressionSucces(objet: $objet);
        } else {
            return $this->traitementSuppressionEchec();
        }
    }

    protected function traitementSuppressionSucces(mixed $objet): JsonResponse
    {
        $utilisateurs = [];
        // On récupère tous les utilisateurs
        foreach ($objet['data'] as $data) {
            $utilisateurs[] = $data->getUser();
        }

        // On Supprime tous les roles du groupe de la liste des utilisateurs du groupe
        Utilitaire::SupprimeDroitUtilisateur(id_groupe: $objet['id_groupe'], objetRepo: $this->objetRepository, utilisateurs: $utilisateurs);
                           

        // On supprime tous les Utilisateurs du groupe dans GroupeUtilisateur
        foreach ($objet['data'] as $data) {
            $this->entityManager->remove(object: $data);
        }

        $this->entityManager->flush();

        return new JsonResponse(data: [
            'code' => self::SUCCES,
            'message' => "Votre données a bien été supprimée."
        ]);
    }

    public function traitementActionModifier(mixed $mixe = null, bool $select = false): JsonResponse
    {
        if ($mixe['data']) {
            return $this->traitementModifierSucces(objet: $mixe);
        }else{
            return $this->traitementModifierEchec(erreurs: []);
        }
    }

    public function traitementModifierSucces(mixed $objet = null): JsonResponse
    {
        // On supprime tous les utilisateurs du groupe
        $this->traitementActionSupprimer(mixe: $objet['id']);

        // On ajoute les utilisateurs dans le groupe
        $this->traitementAjouterSucces(objet: $objet['data']);

        return new JsonResponse(data: ['code' => self::SUCCES]);
    }

    public function traitementModifierEchec(array $erreurs): JsonResponse
    {
        return new JsonResponse(data: [
            'code' => self::ECHEC,
            'erreurs' => 'Aucune donnée sélectionnée',
        ]);
    }

    /**
     * @see AbstractTraitement
     */
    public function traitementActionAfficher(mixed $mixe = null) : JsonResponse
    {
        $code = self::ECHEC;
        $data = [];

        $objet = $this->objetRepository->groupe(id_groupe: $mixe);
        if($objet)
        {
            $data['nom'] = ucwords(string: htmlspecialchars(string: $objet->getNom())) ;
            $utilisateurs = $this->objetRepository->getUtilisateursByGroupe(id_groupe: $mixe);
            // On récupère les utilisateurs du groupe
            $liste = [];
            foreach($utilisateurs as $user)
            {
                $liste[] = ucwords(string: $user->getNom());
            }
            $data['utilisateurs'] = $liste;

            $code = self::SUCCES;
        }

        return new JsonResponse(data: [
            'code' => $code,
            'html' => $data,
        ]);
    }

    protected function lien_a(int $id, string $nom): string
    {
        return <<<HTML
    <div class="d-sm-inline-flex">
        <a href="#" class="text-white mr-1 text-success editBtn h1" title="Modifier" data-id="$id" data-toggle="modal" data-target="#ajouterBackdrop"><i class="typcn typcn-edit"></i></a>
        <a href="#" class="text-white mr-1 text-secondary showBtn h1" title="AFficher" data-id="$id" data-toggle="modal" data-target="#afficherBackdrop"><i class="typcn typcn-eye"></i></a>
        <a href="#" class="text-white text-danger deleteBtn h1" title="Supprimer" data-id="$id" data-nom="$nom"><i class="typcn typcn-trash"></i></a>
    </div>
HTML;
    }
}