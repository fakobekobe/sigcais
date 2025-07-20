<?php

namespace App\Form;

use App\Entity\Versement;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\HiddenType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\DateTimeType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;

class VersementTypeForm extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->setAction(action:'/versements/ajouter')
            ->add(child: 'id', type: HiddenType::class, options: [
                'mapped' => false,
            ])
            ->add(child: 'matricule', type: TextType::class, options: [
                'label' => false,
                'trim' => true,
                'mapped' => false,
                'attr' => [
                    'autofocus' => true,
                    'placeholder' => 'Matricule',
                    'autocomplete' => 'off',
                ]
            ])
            ->add(child: 'nom', type: TextType::class, options: [
                'label' => false,
                'trim' => true,
                'mapped' => false,
                'disabled' => true,
                'attr' => [
                    'placeholder' => 'Nom et prénoms',
                    'autocomplete' => 'off',
                ]
            ])
            ->add(child: 'classe', type: TextType::class, options: [
                'label' => false,
                'trim' => true,
                'mapped' => false,
                'disabled' => true,
                'attr' => [
                    'placeholder' => 'Classe',
                    'autocomplete' => 'off',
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
            ->add(child: 'dateVersement', type: DateTimeType::class, options: [
                'label' => false,
            ])
            //->add(child: 'envoyer', type: SubmitType::class)
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults(defaults: [
            'data_class' => Versement::class,
        ]);
    }
}
