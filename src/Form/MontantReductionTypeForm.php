<?php

namespace App\Form;

use App\Entity\MontantReduction;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;

class MontantReductionTypeForm extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add(child: 'montant', type: IntegerType::class, options: [
                'label' => false,
                'trim' => true,
                'attr' => [
                    'autofocus' => true,
                    'placeholder' => 'Montant',
                    'autocomplete' => 'off',
                    'min' => 0,
                ]
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults(defaults: [
            'data_class' => MontantReduction::class,
        ]);
    }
}
