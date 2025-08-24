<?php

namespace App\Traitement\Model;

use Symfony\Component\Form\FormInterface;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use App\Traitement\Abstract\TraitementAbstract;
use Symfony\Component\HttpFoundation\JsonResponse;
use App\Traitement\Utilitaire\Utilitaire;

final class DroitGroupePageTraitement extends TraitementAbstract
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
        $droits = $this->objetRepository->droits();
        $groupes = $this->objetRepository->groupes();
        $pages = $this->objetRepository->pages();

        $reponse = [];
        
        if ($groupes) {
            $reponse['groupe'] = Utilitaire::chaineFormulaire(tableau: $groupes, class: 'cocher_groupe', nom: 'getNom', input_name: 'groupe', type: 'groupe', data: $mixe, objetRepository: $this->objetRepository);
        } else {
            $reponse['groupe'] = '<h6>Aucun Groupe disponible</h6>';
        }

        if ($droits) {
            $reponse['droit'] = Utilitaire::chaineFormulaire(tableau: $droits, class: 'cocher_droit', nom: 'getNom', input_name: 'droit', type: 'droit', data: $mixe, objetRepository: $this->objetRepository);
        } else {
            $reponse['droit'] = '<h6>Aucun Droit disponible</h6>';
        }

        if ($pages) {
            $reponse['page'] = Utilitaire::chaineFormulaire(tableau: $pages, class: 'cocher_page', nom: 'getNom', input_name: 'page', type: 'page', data: $mixe, objetRepository: $this->objetRepository);
        } else {
            $reponse['page'] = '<h6>Aucun Page disponible</h6>';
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
        $tableau = $this->objetRepository->getDroitGroupePage();
        $tab = "";
        $i = 0;
        $separateur = ';x;';
        $nb = count(value: $tableau);

        foreach ($tableau as $data) {
            $id = $data['id'];
            $groupe = ucfirst(string: htmlspecialchars(string: $data['groupe']));
            $droit = ucfirst(string: htmlspecialchars(string: $data['droit']));
            $pages = ucfirst(string: htmlspecialchars(string: $data['pages']));
            $nom = $groupe . ' : ' . $droit;

            $i++;
            $v = ($i != $nb) ? '!x!' : '';
            $tab .= $i . $separateur .
                $groupe . $separateur .
                $droit . $separateur .
                $pages . $separateur .
                $this->lien_a(id: $id, nom: $nom) . $v;
        }

        return $tab;
    }

    public function traitementAjouterSucces(mixed $objet): JsonResponse
    {
        $code = self::ECHEC;
        $utilisateurEnCours = null;
        if(!empty($objet['user'])) $utilisateurEnCours = $objet['user'];

        if (!empty($objet['groupe']) and !empty($objet['droit']) and !empty($objet['page'])) {
            foreach ($objet['groupe'] as $id_groupe) {
                foreach($objet['droit'] as $id_droit)
                {
                    foreach ($objet['page'] as $id_page) {
                        if (
                            $page = $this->objetRepository->page(id_page: $id_page) and
                            $droit = $this->objetRepository->droit(id_droit: $id_droit) and
                            $groupe = $this->objetRepository->groupe(id_groupe: $id_groupe)
                            ) {
                                if (!$this->objetRepository->existe(groupe: $groupe, droit: $droit, page: $page)) {
                                    $data = $this->objetRepository->new();
                                    $data->setGroupe($groupe);
                                    $data->setDroit($droit);
                                    $data->setPage($page);
                                    $this->entityManager->persist(object: $data);
                                    $this->entityManager->flush();

                                    // On ajoute les roles de l'utilisateurs
                                    Utilitaire::AjouteDroitUtilisateur(id_groupe: $id_groupe, objetRepo: $this->objetRepository, utilisateurEnCours: $utilisateurEnCours);
                            
                                    $code = self::SUCCES;
                                }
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
        $id_droit_groupe_page = $mixe;
        if(is_array(value: $mixe))
        {
            $id_droit_groupe_page = $mixe['id'];
        }

        $data = $this->objetRepository->findOneBy(criteria: ['id' => $id_droit_groupe_page]);
        if($data)
        {
            $objet['id_groupe'] = $data->getGroupe()->getId();
            $objet['id_droit'] = $data->getDroit()->getId();
            $objet['data'] = $this->objetRepository->findBy(criteria: ['groupe' => $data->getGroupe()->getId(), 'droit' => $data->getDroit()->getId()]);
            if(is_array(value: $mixe))
            {
                $objet['user'] = $mixe['user'];
            }
            
            return $this->traitementSuppressionSucces(objet: $objet);
        }else{
            return $this->traitementSuppressionEchec();
        }
    }

    protected function traitementSuppressionSucces(mixed $objet): JsonResponse
    {
        $utilisateurEnCours = null;
        if(!empty($objet['user'])) $utilisateurEnCours = $objet['user'];
        
        // On Supprime tous les roles du groupe de la liste des utilisateurs du groupe
        Utilitaire::SupprimeDroitUtilisateur(id_groupe: $objet['id_groupe'], objetRepo: $this->objetRepository, id_droit: $objet['id_droit'], utilisateurEnCours: $utilisateurEnCours);
        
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
        $this->traitementActionSupprimer(mixe: $objet); 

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
}