<?php

namespace App\Controller;

use App\Entity\User;
use App\Form\RegistrationForm;
use App\Security\AppUserAuthenticator;
use App\Security\EmailVerifier;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bridge\Twig\Mime\TemplatedEmail;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Mime\Address;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Contracts\Translation\TranslatorInterface;
use SymfonyCasts\Bundle\VerifyEmail\Exception\VerifyEmailExceptionInterface;

class RegistrationController extends AbstractController
{
    public function __construct(private EmailVerifier $emailVerifier)
    {
    }

    #[Route(path: '/register', name: 'app_register')]
    public function register(Request $request, UserPasswordHasherInterface $userPasswordHasher, Security $security, EntityManagerInterface $entityManager): Response
    {
        $user = new User();
        $form = $this->createForm(type: RegistrationForm::class, data: $user, options: [
            'attr' => ['class' => "user"]
        ]);
        $form->handleRequest(request: $request);

        if ($form->isSubmitted() && $form->isValid()) {
            /** @var string $plainPassword */
            $plainPassword = $form->get(name: 'plainPassword')->getData();

            // encode the plain password
            $user->setPassword(password: $userPasswordHasher->hashPassword(user: $user, plainPassword: $plainPassword));
            $user->setActif(actif: true);
            $entityManager->persist(object: $user);
            $entityManager->flush();

            // generate a signed url and email it to the user
            $this->emailVerifier->sendEmailConfirmation(verifyEmailRouteName: 'app_verify_email', user: $user,
                email: (new TemplatedEmail())
                    ->from(addresses: new Address(address: 'admin@sigcais.com', name: 'Admin'))
                    ->to(addresses: (string) $user->getEmail())
                    ->subject(subject: 'Confirmez votre Email')
                    ->htmlTemplate(template: 'registration/confirmation_email.html.twig')
            );

            // do anything else you need here, like send an email

            return $security->login(user: $user, authenticatorName: AppUserAuthenticator::class, firewallName: 'main');
        }

        return $this->render(view: 'registration/register.html.twig',
         parameters: [
            'registrationForm' => $form,
        ]);
    }

    #[Route(path: '/verify/email', name: 'app_verify_email')]
    public function verifyUserEmail(Request $request, TranslatorInterface $translator): Response
    {
        $this->denyAccessUnlessGranted(attribute: 'IS_AUTHENTICATED_FULLY');

        // validate email confirmation link, sets User::isVerified=true and persists
        try {
            /** @var User $user */
            $user = $this->getUser();
            $this->emailVerifier->handleEmailConfirmation(request: $request, user: $user);
        } catch (VerifyEmailExceptionInterface $exception) {
            $this->addFlash(type: 'verify_email_error', message: $translator->trans(id: $exception->getReason(), parameters: [], domain: 'VerifyEmailBundle'));

            return $this->redirectToRoute(route: 'app_register');
        }

        // @TODO Change the redirect on success and handle or remove the flash message in your templates
        $this->addFlash(type: 'success', message: 'Votre adresse email a été vérifié avec succès.');

        return $this->redirectToRoute(route: 'app_tableaudebord');
    }
}
