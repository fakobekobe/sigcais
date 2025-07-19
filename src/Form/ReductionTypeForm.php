<?php

namespace App\Form;

use App\Entity\MontantReduction;
use App\Entity\Reduction;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\HiddenType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\NotBlank;


class ReductionTypeForm extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->setAction(action:'reduction/ajouter')
            ->add(child: 'id', type: HiddenType::class, options: [
                'mapped' => false,
            ])
            ->add(child: 'matricule', type: TextType::class, options: [
                'mapped' => false,
                'label' => false,
                'attr' => [
                    'placeholder' => 'Matricule',
                    'autocomplete' => 'off', 
                ]
            ])
            ->add(child: 'montantReduction', type: EntityType::class, options: [
                'class' => MontantReduction::class,
                'choice_label' => 'montant',
                'label' => false,
                'placeholder' => '--- Montant ---',
                'attr' => [
                    'class' => 'form-control'
                ],
                'constraints' => [
                    new NotBlank,
                ],
            ])
            //->add(child: 'envoyer', type: SubmitType::class)
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Reduction::class,
        ]);
    }
}
