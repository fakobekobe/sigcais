<?php

namespace App\Repository;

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

    public function __construct(ManagerRegistry $registry, private ?RequestStack $requestStack = null)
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

}
