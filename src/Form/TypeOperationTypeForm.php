<?php

namespace App\Form;

use App\Entity\CategorieOperation;
use App\Entity\TypeOperation;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\NotBlank;
use Symfony\Component\Form\Extension\Core\Type\TextType;

class TypeOperationTypeForm extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add(child: 'categorie', type: EntityType::class, options: [
                'class' => CategorieOperation::class,
                'choice_label' => 'categorie',
                'label' => false,
                'placeholder' => 'Catégorie',
                'attr' => [
                    'class' => 'form-control'
                ],
                'constraints' => [
                    new NotBlank,
                ],
            ])
            ->add(child: 'type', type: TextType::class, options: [
                'label' => false,
                'trim' => true,
                'attr' => [
                    'placeholder' => 'Type',
                    'autocomplete' => 'off',                
                ]
            ])            
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults(defaults: [
            'data_class' => TypeOperation::class,
        ]);
    }
}
