<?php

namespace App\Repository;

use App\Entity\Configuration;
use App\Entity\Inscrire;
use App\Entity\User;
use App\Entity\Versement;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use Doctrine\ORM\NoResultException;
use App\Traitement\Model\VersementTraitement;
use Symfony\Component\Form\FormInterface;
use Doctrine\ORM\EntityManagerInterface;
use App\Trait\TraitementTrait;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\ORM\Query\Parameter;
use Twig\Environment as TwigE;

/**
 * @extends ServiceEntityRepository<Versement>
 */
class VersementRepository extends ServiceEntityRepository
{
    use TraitementTrait;

    public function __construct(private ManagerRegistry $registry)
    {
        parent::__construct(registry: $registry, entityClass: Versement::class);
        $this->objetRepo = new InscrireRepository(registry: $registry);
    }

    public function new() : Versement
    {
        return new Versement;
    }

    public function initTraitement(?FormInterface $formInterface = null, 
    ?EntityManagerInterface $entityManager = null, 
    ?ServiceEntityRepository $repo = null,
    ?TwigE $twig = null) : void
    {
        $objetT = new VersementTraitement(form: $formInterface, entityManager: $entityManager, objetRepository: $repo, twig: $twig);
        $this->setTraitement(traitement: $objetT);
    }

    public function findByMatricule(string $matricule, int $id_anneescolaire) : ?array
    {
        $data = null;
        try{
            $data = $this->getObjetRepo()->findByMatricule(matricule: $matricule, id_anneescolaire: $id_anneescolaire);
        }catch(NoResultException $e){
            // exception capturer
        }
        return $data;
    }

    public function findFraisScolaire(int $id_classe, int $id_anneescolaire) : ?int
    {
        $retour = null;
        $this->setObjetRepo(repo: new FraisScolaireRepository(registry: $this->registry));
        $fraisscolaire = $this->getObjetRepo()->findOneBy(criteria: ['classe' => $id_classe, 'anneescolaire' => $id_anneescolaire]);
        if($fraisscolaire)
        {
            $retour = $fraisscolaire->getMontant();
        }
        return $retour;
    }

    public function findInscrireById(int $id_inscrire) : ?Inscrire
    {
        $this->setObjetRepo(repo: new InscrireRepository(registry: $this->registry));
        return $this->getObjetRepo()->findOneBy(criteria: ['id' => $id_inscrire]);
    }

    public function findSommeVersementByInscrcire(int $id_inscrire, ?bool $supprimer = null) : int
    {
        $supprimer = $supprimer ?: false;
        $somme = $this->createQueryBuilder(alias: 'v')
            ->select(  'SUM(v.montant) as somme')
            ->Where('v.inscrire = :id_inscrire AND v.supprimer = :supprimer')
            ->setParameters(parameters: new ArrayCollection(elements: [
                new Parameter(name: 'id_inscrire', value: $id_inscrire),
                new Parameter(name: 'supprimer', value: $supprimer)
            ]))
            ->getQuery()
            ->getOneOrNullResult()
        ;

        return $somme['somme'] ?: 0;
    }

    public function findSommeVersementByInscrcireDate(int $id_inscrire, string $date, ?bool $supprimer = null) : int
    {
        $supprimer = $supprimer ?: false;
        $somme = $this->createQueryBuilder(alias: 'v')
            ->select(  'SUM(v.montant) as somme')
            ->Where('v.inscrire = :id_inscrire AND v.dateVersement <= :date AND v.supprimer = :supprimer')
            ->setParameters(parameters: new ArrayCollection(elements: [
                new Parameter(name: 'id_inscrire', value: $id_inscrire),
                new Parameter(name: 'supprimer', value: $supprimer),
                new Parameter(name: 'date', value: $date),
            ]))
            ->getQuery()
            ->getOneOrNullResult()
        ;

        return $somme['somme'] ?: 0;
    }

    public function getUtilisateur() : User
    {
        $this->setObjetRepo(repo: new UserRepository(registry: $this->registry));
        return $this->getObjetRepo()->findOneBy(criteria: ['id'=> 1]);
    }

    public function getConfiguration() : ?Configuration
    {
        $this->setObjetRepo(repo: new ConfigurationRepository(registry: $this->registry));
        return $this->getObjetRepo()->getConfiguration();
    }

    /**
     * findTotalVersementsByIdInscrire permet de récupérer le total des versements d'un inscrire
     * @param int $id_inscrire 
     * @return int
     */
    public function findTotalVersementsByIdInscrire(int $id_inscrire, ?bool $supprimer = null) : int
    {
        $supprimer = $supprimer ?: false;
        $totalversements = $this->createQueryBuilder(alias: 'v')
            ->select(  'COUNT(v.id) as totalVersements')
            ->Where('v.inscrire = :id_inscrire AND v.supprimer = :supprimer')
            ->setParameters(parameters: new ArrayCollection(elements: [
                new Parameter(name: 'id_inscrire', value: $id_inscrire),
                new Parameter(name: 'supprimer', value: $supprimer)
            ]))
            ->getQuery()
            ->getOneOrNullResult()
        ;

        return $totalversements['totalVersements'] ?: 0;        
    }

    /**
     * imprimer_versement permet de récupérer les données pour l'impression du versement
     * @param int $id_versement est l'ID du versement à manipuler
     * @return array les le tableau des données
     */
    public function imprimer_versement(int $id_versement) : array
    {
        $data = [];

        // On récupère le versement
        $versement = $this->findOneBy(criteria: ['id' => $id_versement]);

        $data['id'] = $id_versement;
        $data['nom'] = $versement->getInscrire()->getEleve()->getNomComplet();
        $data['matricule'] = $versement->getInscrire()->getEleve()->getMatricule();
        $data['classe'] = $versement->getInscrire()->getClasse()->getClasse();
        $data['date'] = $versement->getDateAffichage();
        $data['montant'] = number_format(num: $versement->getMontant(),
                                        decimals: 0, 
                                        decimal_separator: '', 
                                        thousands_separator: ' ');                                                      

        $montantverse = $this->findSommeVersementByInscrcireDate(id_inscrire: $versement->getInscrire()->getId(), date: $versement->getDateDB());
        $data['montantverse'] = number_format(num: $montantverse,
                                        decimals: 0, 
                                        decimal_separator: '', 
                                        thousands_separator: ' ');

        $scolarite = $this->findFraisScolaire(id_classe: $versement->getInscrire()->getClasse()->getId(),
                                                id_anneescolaire: $versement->getInscrire()->getAnneescolaire()->getId());
        $data['scolarite'] = number_format(num: $scolarite,
                                        decimals: 0, 
                                        decimal_separator: '', 
                                        thousands_separator: ' ');
        
        // On récupère la somme de la remise
        $this->setObjetRepo(repo: new ReductionRepository(registry: $this->registry));
        $remise = $this->getObjetRepo()->getSommeReductionByIdInscrire($versement->getInscrire()->getId());

        $data['remise'] = number_format(num: $remise,
                                        decimals: 0, 
                                        decimal_separator: '', 
                                        thousands_separator: ' ');

        $reste = $scolarite  - ($montantverse + $remise);
        $data['restepayer'] = number_format(num: $reste,
                                        decimals: 0, 
                                        decimal_separator: '', 
                                        thousands_separator: ' ');
        

        return $data;
    }

    public function getSommeReductionByIdInscrire(int $id_inscrire) : int
    {
        $this->setObjetRepo(repo: new ReductionRepository(registry: $this->registry));
        return $this->getObjetRepo()->getSommeReductionByIdInscrire( id_inscrire: $id_inscrire);
    }

    public function getPointDeCaisse(
        ?int $id_utilisateur = null, 
        ?int $id_classe = null, 
        ?int $id_anneescolaire = null,
        ?string $date_debut = null,
        ?string $date_fin = null,
        ) : array
    {
        // Les paramètres
        $requete = "v.supprimer = 0";
        $parametres = [];

        if($date_debut)
        {
            $requete .= " AND v.dateVersement between :date_debut AND :date_fin";
            $parametres[] = new Parameter(name: 'date_debut', value: $date_debut);
            $parametres[] = new Parameter(name: 'date_fin', value: $date_fin);
        }

        if($id_classe and $id_anneescolaire)
        {
            $requete .= " AND i.classe = :id_classe AND i.anneescolaire = :id_anneescolaire";
            $parametres[] = new Parameter(name: 'id_classe', value: $id_classe);
            $parametres[] = new Parameter(name: 'id_anneescolaire', value: $id_anneescolaire);
        }

        if($id_utilisateur)
        {
            $requete .= " AND v.utilisateur = :id_utilisateur";
            $parametres[] = new Parameter(name: 'id_utilisateur', value: $id_utilisateur);
        }

        return $this->createQueryBuilder(alias: 'v')
            ->select("CONCAT(e.nom, ' ', e.prenoms) AS nomComplet, e.matricule, c.classe, v.montant, v.dateVersement, u.nom AS utilisateur")
            ->leftJoin(join: 'v.user', alias: 'u')
            ->leftJoin(join: 'v.inscrire', alias: 'i')
            ->leftJoin(join: 'i.eleve', alias: 'e')
            ->leftJoin(join: 'i.classe', alias: 'c')
            ->where($requete)
            ->setParameters(new ArrayCollection(elements: $parametres))
            ->getQuery()
            ->getResult()
            ;
    }

}
