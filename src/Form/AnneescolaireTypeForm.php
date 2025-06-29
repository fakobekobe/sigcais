<?php

namespace App\Form;

use App\Entity\Anneescolaire;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\TextType;

class AnneescolaireTypeForm extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add(child: 'annee', type: TextType::class, options: [
                'label' => false,
                'trim' => true,
                'attr' => [
                    'autofocus' => true,
                    'placeholder' => 'Année scolaire. Ex: 2025-2026',
                    'autocomplete' => 'off',
                ]
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults(defaults: [
            'data_class' => Anneescolaire::class,
        ]);
    }
}
