<?php

namespace App\Form;

use App\Entity\CategorieOperation;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\TextType;

class CategorieOperationTypeForm extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add(child: 'categorie', type: TextType::class, options: [
                'label' => false,
                'trim' => true,
                'attr' => [
                    'autofocus' => true,
                    'placeholder' => 'Catégorie. Ex: Entrée',
                    'autocomplete' => 'off',
                ]
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => CategorieOperation::class,
        ]);
    }
}
