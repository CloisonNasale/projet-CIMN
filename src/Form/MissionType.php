<?php

namespace App\Form;

use App\Entity\Client;
use App\Entity\EtatMission;
use App\Entity\Mission;
use App\Entity\Salarie;
use App\Entity\TypeMission;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\MoneyType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class MissionType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('dateDebut', DateType::class, [
                'widget' => 'single_text',
                'label' => 'Date de début'
            ])
            ->add('dateFin', DateType::class, [
                'widget' => 'single_text',
                'label' => 'Date de fin',
                'required' => false
            ])
            ->add('description', TextareaType::class, [
                'label' => 'Description',
                'attr' => ['rows' => 5]
            ])
            ->add('budget', MoneyType::class, [
                'label' => 'Budget',
                'currency' => 'EUR'
            ])
            ->add('client', EntityType::class, [
                'class' => Client::class,
                'choice_label' => 'nomClient',
                'label' => 'Client'
            ])
            ->add('typeMission', EntityType::class, [
                'class' => TypeMission::class,
                'choice_label' => 'libelleTypeMission',
                'label' => 'Type de mission'
            ])
            ->add('etatMission', EntityType::class, [
                'class' => EtatMission::class,
                'choice_label' => 'libelleEtatMission',
                'label' => 'État'
            ])
            ->add('responsable', EntityType::class, [
                'class' => Salarie::class,
                'choice_label' => 'nomComplet',
                'label' => 'Responsable'
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Mission::class,
        ]);
    }
}
