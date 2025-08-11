<?php

namespace App\Controller;

use App\Form\ChangePasswordForm;
use App\Form\CompteTypeForm;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route(path: '/compte')]
final class CompteController extends AbstractController
{
    private const PAGE = '_compte';

    public function __construct(private EntityManagerInterface $em){
    }

    #[Route(path: '', name: 'app_compte', methods: ['GET', 'POST'])]
    #[IsGranted(attribute: "afficher" . self::PAGE)]
    public function index(Request $request): Response
    {
        $user = $this->getUser();
        $form = $this->createForm(type: CompteTypeForm::class, data: $user, options: []);
        $form->handleRequest(request: $request);

        if($form->isSubmitted() and $form->isValid())
        {
            $this->em->flush();
            return $this->redirectToRoute(route: 'app_tableaudebord');
        }
        return $this->render(view: 'compte/index.html.twig', parameters: [
            'form' => $form->createView(),
        ]);
    }

    #[Route(path:"/changer-mot-de-passe", name:"app_compte_change_password", methods: ['GET', 'POST'])]
    #[IsGranted(attribute: "afficher" . self::PAGE)]
    public function changerMotDePasse(
        Request $request, 
        UserPasswordHasherInterface $passwordHasher,
        UrlGeneratorInterface $generateUrl) : Response
    {
        $form = $this->createForm(type: ChangePasswordForm::class, data: null, options: [
            'afficher_mot_de_passe_courant' => true,
        ]);
        $form->handleRequest(request: $request);
        if($form->isSubmitted() and $form->isValid())
        {
            $motDePasse = $form->get(name: 'plainPassword')->getData();
            /**
             * @var \App\Entity\User
             */
            $user = $this->getUser();
            $user->setPassword(password: $passwordHasher->hashPassword(user: $user, plainPassword: $motDePasse));
            $this->em->flush();

            // On crée le path de logout avec le csrf_token 
            $path = $generateUrl->generate(name: 'app_logout');
            $path = $path . "?_csrf_token=" . $request->request->get(key: '_csrf_token');

            // On déconnecte l'utilisateur et il est redirigée vers la page de login
            return new RedirectResponse(url: $path);
        }
        return $this->render(view: 'compte/changer_mot_de_passe.html.twig', parameters: [
            'form' => $form->createView(),
        ]);
    }
}
