<?php

namespace App\Traitement\Model;

use Symfony\Component\Form\FormInterface;
use Doctrine\ORM\EntityManagerInterface;
use App\Traitement\Abstract\TraitementAbstract;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use App\Entity\User;
use App\Traitement\Utilitaire\Utilitaire;

final class UserTraitement extends TraitementAbstract
{
    public function __construct(
        protected ?FormInterface $form = null,
        protected ?EntityManagerInterface $entityManager = null,
        protected ?ServiceEntityRepository $objetRepository = null,
        protected ?UserPasswordHasherInterface $userPasswordHasher = null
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
            $nom = ucwords(string: htmlspecialchars(string: $data->getNom())) ;
            $email = $data->getEmail();
            $estActif = $data->isActif() ? 'Oui' : 'Non';
            $estVerifie = $data->isVerified() ? 'Oui' : 'Non';

            $i++;
            $v = ($i != $nb) ? '!x!' : '';
            $tab .= $i . $separateur .
                $nom . $separateur .
                $email . $separateur .
                $estActif . $separateur .
                $estVerifie . $separateur .
                $this->lien_a(id: $data->getId(), nom: $nom) . $v;
        }

        return $tab;
    }

    protected function getObjet(mixed $entity): array
    {
        $objet['id'] = $entity->getId();
        $objet['nom'] = $entity->getNom();
        $objet['email'] = $entity->getEmail();
        $objet['actif'] = $entity->isActif();//? 1 : 0;
        return $objet;
    }

    public function traitementAjouterSucces(mixed $objet): JsonResponse
    {
        /**
         * @var User
         */
        $objet = $this->form->getData();
        $objet->setPassword(password: $this->userPasswordHasher->hashPassword(user: $objet, plainPassword: $this->form->get(name: 'plainPassword')->getData()));
        $this->entityManager->persist(object: $objet);
        $this->entityManager->flush();
        return new JsonResponse(data: [
            'code' => self::SUCCES,
        ]);
    }

    public function traitementAjouterEchec(mixed $erreurs): JsonResponse
    {
        if (!$erreurs)
            $erreurs = ['plainPassword_first' => ['0' => "Mot de passe invalide"]];
        return new JsonResponse(data: [
            'code' => self::ECHEC,
            'erreurs' => $erreurs,
        ]);
    }

    public function traitementActionModifier(mixed $mixe = null, bool $select = false): JsonResponse
    {
        if ($this->form->isSubmitted() and $this->form->isValid()) {
            return $this->traitementModifierSucces();
        } else {
            // traitementAjouterEchec = traitementModifierEchec (c'est le même code)
            return $this->traitementAjouterEchec(erreurs: Utilitaire::getErreur(form: $this->form));
        }
    }

    public function traitementModifierSucces(mixed $objet = null): JsonResponse
    {
        /**
         * @var User
         */
        $objet = $this->form->getData();
        $objet->setPassword(password: $this->userPasswordHasher->hashPassword(user: $objet, plainPassword: $this->form->get(name: 'plainPassword')->getData()));
        $this->entityManager->flush();

        return new JsonResponse(data: [
            'code' => self::SUCCES,
        ]);
    }

    /**
     * @see AbstractTraitement
     */
    public function traitementActionAfficher(mixed $mixe = null) : JsonResponse
    {
        $code = self::ECHEC;
        $data = [];

        $objet = $this->objetRepository->findOneBy(criteria: ['id' => $mixe]);
        if($objet)
        {
            $data['nomComplet'] = ucwords(string: htmlspecialchars(string: $objet->getNom())) ;
            $data['email'] = $objet->getEmail();
            $data['actif'] = $objet->isActif() ? 'Oui' : 'Non';
            $data['verifie'] = $objet->isVerified() ? 'Oui' : 'Non';
            // On récupère les groupes de l'utilisateur
            $groupes = $this->objetRepository->getGroupesByUtilisateur(id_utilisateur: $mixe);
            $data['groupes'] = $groupes;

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