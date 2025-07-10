<?php

namespace App\Form;

use App\Entity\CategorieOperation;
use App\Entity\Operation;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\DateTimeType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
//use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;


class OperationTypeForm extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder    
            ->add(child: 'categorie', type: EntityType::class, options: [
                'class' => CategorieOperation::class,
                'choice_label' => 'categorie',
                'label' => false,
                'mapped' => false,
                'placeholder' => '--- Catégorie ---',
                'attr' => [
                    'class' => 'form-control'
                ]
            ])        
            ->add(child: 'type', type: ChoiceType::class, options: [
                'label' => false,
                'mapped' => false,
                'placeholder' => '--- Type ---',
            ])
            ->add(child: 'contenu', type: TextareaType::class, options: [
                'label' => false,
                'trim' => true,
                'attr' => [
                    'placeholder' => 'Votre contenu ici',
                    'autocomplete' => 'off',
                    'rows' => 13,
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
            //->add(child: 'Envoyer', type: SubmitType::class)
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults(defaults: [
            'data_class' => Operation::class,
        ]);
    }
}
