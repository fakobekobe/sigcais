<?php

namespace App\Form;

use App\Entity\User;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\Email;
use Symfony\Component\Validator\Constraints\NotBlank;

class CompteTypeForm extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add(child: 'email', type: EmailType::class, options: [
                'label' => false,
                'trim' => true,
                'attr' => [
                    'autocomplete' => 'email',
                    'placeholder' => 'Email',
                    'autofocus' => true,
                    'class' => 'mb-3'
                ],
                'constraints' => [
                    new NotBlank,
                    new Email,
                ],
            ])
            ->add(child: 'nom', type: TextType::class, options: [
                'label' => false,
                'trim' => true,
                'attr' => [
                    'autocomplete' => 'off',
                    'placeholder' => 'Nom complet',
                ],
                'constraints' => [
                    new NotBlank,
                ],
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults(defaults: [
            'data_class' => User::class,
        ]);
    }
}
