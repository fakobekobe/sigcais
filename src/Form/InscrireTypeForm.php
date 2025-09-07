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

class InscrireTypeForm extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add(child: 'anneescolaire', type: EntityType::class, options: [
                'class' => Anneescolaire::class,
                'choice_label' => 'annee',
                'label' => false,
                'disabled' => true,
                'placeholder' => '--- Année scolaire ---',
                'attr' => [
                    'class' => 'form-control'
                ],
                'constraints' => [
                    new NotBlank,
                ],
            ])
            ->add(child: 'classe', type: EntityType::class, options: [
                'class' => Classe::class,
                'choice_label' => 'classe',
                'required' => false,
                'label' => false,
                'placeholder' => '--- Classe ---',
                'attr' => [
                    'class' => 'form-control'
                ],
                'constraints' => [
                    new NotBlank,
                ]
                ])
                ->add(child:'submit', type:SubmitType::class)
                ;

            if($options['inscription'])
            {
                $builder
                    ->add(child: 'nom', type: TextType::class, options: [
                    'label' => false,
                    'trim' => true,
                    'mapped' => false,
                    'empty_data' => '',
                    'attr' => [
                        'placeholder' => 'Nom',
                        'autocomplete' => 'off',
                    ],
                    'constraints' => [
                        new NotBlank,
                    ]
                ])
                ->add(child: 'prenoms', type: TextType::class, options: [
                    'label' => false,
                    'trim' => true,
                    'mapped' => false,
                    'empty_data' => '',
                    'attr' => [
                        'placeholder' => 'Prénoms',
                        'autocomplete' => 'off',
                    ]
                ])
                ->add(child: 'matricule', type: TextType::class, options: [
                    'label' => false,
                    'trim' => true,
                    'mapped' => false,
                    'attr' => [
                        'placeholder' => 'Matricule',
                        'autocomplete' => 'off',
                    ],
                    'constraints' => [
                        new NotBlank,
                    ]
                ])
                ->add(child: 'contact', type: TextType::class, options: [
                    'label' => false,
                    'trim' => true,
                    'mapped' => false,
                    'empty_data' => '',
                    'attr' => [
                        'placeholder' => 'Contact élève',
                        'autocomplete' => 'off',
                    ]
                ])
                ->add(child: 'contactparent', type: TextType::class, options: [
                    'label' => false,
                    'trim' => true,
                    'mapped' => false,
                    'empty_data' => '',
                    'attr' => [
                        'placeholder' => 'Contact parent',
                        'autocomplete' => 'off',
                    ]
                ])
                ->add(child: 'dateInscription', type: DateTimeType::class, options: [
                    'label' => false,
                    'attr' => [
                        'placeholder' => "Date et Heure",
                    ]
                ]);
            }
            
        
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Inscrire::class,
            'inscription' => true,
        ]);
    }
}
