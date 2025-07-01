<?php

namespace App\Form;

use App\Entity\Operation;
use App\Entity\TypeOperation;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\DateTimeType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\NotBlank;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;


class OperationTypeForm extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder            
            ->add(child: 'type', type: EntityType::class, options: [
                'class' => TypeOperation::class,
                'choice_label' => 'type',
                'label' => false,
                'placeholder' => '--- Type ---',
                'attr' => [
                    'class' => 'form-control'
                ]
            ])
            ->add(child: 'contenu', type: TextareaType::class, options: [
                'label' => false,
                'trim' => true,
                'attr' => [
                    'placeholder' => 'Votre contenu ici',
                    'autocomplete' => 'off',
                    'rows' => 10,
                ]
            ])
            ->add(child: 'montant', type: IntegerType::class, options: [
                'label' => false,
                'attr' => [
                    'placeholder' => 'Montant',
                    'autocomplete' => 'off',
                    'min' => 1,
                ]
            ])
            ->add(child: 'dateEnre', type: DateTimeType::class, options: [
                'label' => false,
                'attr' => [
                    'placeholder' => "Date et Heure",
                ]
            ])
            ->add(child: 'Envoyer', type: SubmitType::class)
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults(defaults: [
            'data_class' => Operation::class,
        ]);
    }
}
