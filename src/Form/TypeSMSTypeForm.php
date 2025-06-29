<?php

namespace App\Form;

use App\Entity\TypeSMS;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;

class TypeSMSTypeForm extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add(child: 'message', type: TextareaType::class, options: [
                'label' => false,
                'trim' => true,
                'help' => 'Les variables: [ecole], [eleve], [classe], [montant], [date_versement], [date_echeance], [solde], [slogan]',
                "help_attr" => [
                    'class' => 'text-danger'
                ],
                'attr' => [
                    'autofocus' => true,
                    'placeholder' => 'Votre message',
                    'rows' => 20,
                ]
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults(defaults: [
            'data_class' => TypeSMS::class,
        ]);
    }
}
