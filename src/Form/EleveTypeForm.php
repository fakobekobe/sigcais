<?php

namespace App\Form;

use App\Entity\Anneescolaire;
use App\Entity\Classe;
use App\Entity\Inscrire;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\NotBlank;
use Symfony\Component\Form\Extension\Core\Type\DateTimeType;
use Symfony\Component\Form\Extension\Core\Type\TextType;

class EleveTypeForm extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        if ($options['annee']) {
            $builder->add(child: 'anneescolaire', type: EntityType::class, options: [
                'class' => Anneescolaire::class,
                'choice_label' => 'annee',
                'label' => false,
                'placeholder' => '--- Année scolaire ---',
                'attr' => [
                        'class' => 'form-control'
                    ],
                'constraints' => [
                    new NotBlank,
                ],
            ]);
        }

        $builder->add(child: 'classe', type: EntityType::class, options: [
            'class' => Classe::class,
            'choice_label' => 'classe',
            'label' => false,
            'placeholder' => '--- Classe ---',
            'attr' => [
                    'class' => 'form-control'
                ],
            'constraints' => [
                new NotBlank,
            ]
        ])
            ->add(child: 'submit', type: SubmitType::class)
        ;


    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults(['annee' => true]);
    }
}
