<?php

namespace App\Repository;

use App\Entity\Anneescolaire;
use App\Entity\Classe;
use App\Entity\Inscrire;
use App\Entity\Reduction;
use App\Entity\Versement;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use App\Traitement\Model\InscrireTraitement;
use Symfony\Component\Form\FormInterface;
use Doctrine\ORM\EntityManagerInterface;
use App\Trait\TraitementTrait;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\ORM\Query\Parameter;
use Symfony\Component\HttpFoundation\RequestStack;


/**
 * @extends ServiceEntityRepository<Inscrire>
 */
class InscrireRepository extends ServiceEntityRepository
{
    use TraitementTrait;
    private AnneescolaireRepository $anneeRepo;

    public function __construct(private ManagerRegistry $registry, private ?RequestStack $requestStack = null)
    {
        parent::__construct(registry: $registry, entityClass: Inscrire::class);
        $this->anneeRepo = new AnneescolaireRepository(registry: $registry);
    }

    public function new() : Inscrire
    {
        $objet = new Inscrire;
        $anneescolaire = $this->anneeRepo->getAnneeScolaireEnCours(request: $this->requestStack);
        $objet->setAnneescolaire(anneescolaire: $anneescolaire);
        $objet->setDateInscription(dateInscription: new \DateTime);
        return $objet;
    }

    public function getAnneescolaire(int $id_anneescolaire) : ?Anneescolaire
    {
        $this->setObjetRepo(repo: new AnneescolaireRepository(registry: $this->registry));
        return $this->getObjetRepo()->getAnneescolaire(id_anneescolaire: $id_anneescolaire);
    }

    public function versement(): Versement
    {
        $objet = new Versement;
        $objet->setDateVersement(dateVersement: new \DateTime);
        return $objet;
    }

    public function reduction(): Reduction
    {
        return new Reduction;
    }

    public function initTraitement(?FormInterface $formInterface = null, ?EntityManagerInterface $entityManager = null, ?ServiceEntityRepository $repo = null) : void
    {
        $objetT = new InscrireTraitement(form: $formInterface, entityManager: $entityManager, objetRepository: $repo);
        $this->setTraitement(traitement: $objetT);
    }

    /**
     * findByMatricule permet de récupérer un tableau contenant l'id_inscrire, le nom et le prénoms et
     * la classe de l'élève
     * @param string $matricule le matricule de l'élève à rechercher
     * @param int $id_anneescolaire l'année scolaire en cours
     * @return array contenu les données de l'élève
     */
    public function findByMatricule(string $matricule, int $id_anneescolaire) : array
    {
        return $this->createQueryBuilder(alias: 'i')
            ->select(['i.id as id_inscrire','c.classe', 'e.nom', 'e.prenoms'])
            ->leftJoin(join: 'i.eleve', alias: 'e')
            ->leftJoin(join: 'i.classe', alias: 'c')
            ->where('e.matricule = :matricule AND i.anneescolaire = :id_anneescolaire')
            ->setParameters(new ArrayCollection([
                new Parameter(name: 'matricule', value: $matricule),
                new Parameter(name: 'id_anneescolaire', value: $id_anneescolaire)
            ]))
            ->getQuery()
            ->getSingleResult()
        ;

    }

    public function getClasses(): array
    {
        $this->setObjetRepo(repo: new ClasseRepository(registry: $this->registry));
        return $this->getObjetRepo()->getClasses();
    }

    public function utilisateurs() : array
    {
        $this->setObjetRepo(repo: new UserRepository(registry: $this->registry));
        return $this->getObjetRepo()->utilisateurs();
    }

    public function getPointDeCaisse(
        ?int $id_utilisateur = null, 
        ?int $id_classe = null, 
        ?int $id_anneescolaire = null,
        ?string $date_debut = null,
        ?string $date_fin = null,
        ) : array
    {
        $this->setObjetRepo(repo: new VersementRepository(registry: $this->registry));
        return $this->getObjetRepo()->getPointDeCaisse(
            id_utilisateur: $id_utilisateur,
            id_classe: $id_classe,
            id_anneescolaire: $id_anneescolaire,
            date_debut: $date_debut,
            date_fin : $date_fin
        );
    }

    public function getListeInscrits_Annee_Classe(Anneescolaire $anneescolaire, Classe $classe) : array
    {
        return $this->findBy(criteria: ['anneescolaire' => $anneescolaire, 'classe' => $classe]);
    }

    public function inscrire_existe(int $eleve) : bool
    {
        $anneescolaire = $this->anneeRepo->getAnneeScolaireEnCours(request: $this->requestStack);
        return $this->findOneBy(criteria: [
            'anneescolaire' => $anneescolaire->getId(),
            'eleve' => $eleve,
        ]) ? true : false;
    }

}
