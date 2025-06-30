<?php

namespace App\Form;

use App\Entity\AnneeScolaire;
use App\Entity\Classe;
use App\Entity\FraisScolaire;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\NotBlank;

class FraisScolaireTypeForm extends AbstractType
{    
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder            
            ->add(child: 'anneescolaire', type: EntityType::class, options: [
                'class' => AnneeScolaire::class,
                'choice_label' => 'annee',
                'label' => false,
                'disabled' => true,
                'placeholder' => 'Année scolaire',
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
                'label' => false,
                'placeholder' => 'Classe',
                'attr' => [
                    'class' => 'form-control'
                ],
                'constraints' => [
                    new NotBlank,
                ]
            ])
            ->add(child: 'montant', type: IntegerType::class, options: [
                'label' => false,
                'trim' => true,
                'attr' => [
                    'placeholder' => 'Montant',
                    'autocomplete' => 'off',
                    'min' => 0,
                ]
            ])
            //->add(child:"Envoyer", type: SubmitType::class)
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => FraisScolaire::class,
        ]);
    }
}
