<?php

namespace App\Form;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;
use Symfony\Component\Form\Extension\Core\Type\RepeatedType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Security\Core\Validator\Constraints\UserPassword;
use Symfony\Component\Validator\Constraints\Length;
use Symfony\Component\Validator\Constraints\NotBlank;

class ChangePasswordForm extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        if($options['afficher_mot_de_passe_courant']){
            $builder
                ->add(child:'mot_de_passe_courant', type: PasswordType::class, options:[
                    'mapped' => false,
                    'label' => 'Mot de passe courant',
                    'attr' => [
                        'autofocus' => true,
                    ], 
                    'constraints' => [
                        new NotBlank,
                        new UserPassword
                    ],
                ]);
        }

        $builder
            ->add(child: 'plainPassword', type: RepeatedType::class, options: [
                'type' => PasswordType::class,
                'options' => [
                    'attr' => [
                        'autocomplete' => 'new-password',
                    ],
                ],
                'first_options' => [
                    'constraints' => [
                        new NotBlank(options: [
                            'message' => 'Veuillez entrer un mot de passe',
                        ]),
                        new Length(exactly: [
                            'min' => 12,
                            'minMessage' => 'Votre mot de passe doit faire au minimum {{ limit }} charactères',
                            // max length allowed by Symfony for security reasons
                            'max' => 4096,
                        ]),
                    ],
                    'label' => 'Nouveau mot de passe',
                ],
                'second_options' => [
                    'label' => 'Confirmez mot de passe',
                ],
                'invalid_message' => 'Le mot de passe est différent',
                'mapped' => false,
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults(defaults: [
            'afficher_mot_de_passe_courant' => false,
        ]);
    }
}
