<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\JsonResponse;
use App\Repository\ConfigurationRepository;
use Doctrine\ORM\EntityManagerInterface;
use App\Form\ConfigurationTypeForm;
use App\Traitement\Controller\TraitementController;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use Symfony\Component\Form\FormFactoryInterface;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route(path: '/configuration')]
final class ConfigurationController extends AbstractController
{
    private const PREFIX_NAME = 'app_configuration';
    private const VIEW = 'configuration/index.html.twig';

    private const PAGE = '_configuration';

    private ServiceEntityRepository $objetRepository;
    private TraitementController $controller;

    public function __construct(
        private EntityManagerInterface $em,
        private ManagerRegistry $registry,
        private FormFactoryInterface $formFactoryInterface
    ){
        $this->objetRepository = new ConfigurationRepository(registry: $this->registry);
        $this->controller = new TraitementController(formFactory: $formFactoryInterface);
    }

    #[Route(path: '', name: self::PREFIX_NAME , methods:["GET", "POST"])]
    #[IsGranted(attribute: "afficher" . self::PAGE)]
    public function index(Request $request): Response
    {   
        /**
         * Cette fonction index du controller permet l'affichage du template et l'ajout/modification des données
         */
        $data = [];
        if($request->isMethod(method: "POST"))
        {
            $all = $request->request->all(); // le tableau des données
            $file = $request->files->all(); // Le tableau des fichiers
            // On récupère les données du formulaire
            $data['denomination'] = $all['denomination'];
            $data['contact'] = $all['contact'];
            $data['image'] = $file['image'];
            $data['sms'] = ! empty($all['sms']) ? true : false ;

            return $this->controller->ajouter(
                request: $request, 
                objetRepo: $this->objetRepository, 
                em: $this->em,
                data: $data
            );
        }
        return $this->render(view: self::VIEW);       
    }

    #[Route(path: '/check', name: self::PREFIX_NAME . '_check', methods: ["GET","POST"])]
    #[IsGranted(attribute: "afficher" . self::PAGE)]
    public function check() : Response
    {
        /**
         * Cette méthode check permet le chargement des données pour l'affichage du formulaire
         */
        $data = [];
        $objet = $this->objetRepository->new();

        if($objet->getId())
        {
            $data['denomination'] = $objet->getDenomination();
            $data['contact'] = $objet->getContact();
            $data['sms'] = $objet->isSms();
        }

        return new JsonResponse(data: ['code' => 'SUCCES', 'data' => $data]);
    }

}
