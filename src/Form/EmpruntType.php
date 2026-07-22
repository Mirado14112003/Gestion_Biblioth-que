<?php

namespace App\Form;

use App\Entity\Emprunt;
use App\Entity\Livre;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\DateTimeType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class EmpruntType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('nomEmprunteur', TextType::class, [
                'label' => 'Nom complet de l\'emprunteur',
                'attr' => ['class' => 'form-control'],
            ])
            ->add('emailEmprunteur', EmailType::class, [
                'label' => 'Email de l\'emprunteur',
                'attr' => ['class' => 'form-control'],
            ])
            ->add('livre', EntityType::class, [
                'class' => Livre::class,
                'choice_label' => fn(Livre $livre) => $livre->getTitre() . ' (Dispo: ' . $livre->getStockDisponible() . ')',
                'label' => 'Livre à emprunter',
                'attr' => ['class' => 'form-select'],
            ])
            ->add('dateEmprunt', DateTimeType::class, [
                'label' => 'Date d\'emprunt',
                'widget' => 'single_text',
                'attr' => ['class' => 'form-control'],
            ])
            ->add('dateRetourPrevue', DateTimeType::class, [
                'label' => 'Date de retour prévue',
                'widget' => 'single_text',
                'attr' => ['class' => 'form-control'],
            ])
            ->add('remarques', TextareaType::class, [
                'label' => 'Remarques (optionnel)',
                'required' => false,
                'attr' => ['class' => 'form-control', 'rows' => 3],
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Emprunt::class,
        ]);
    }
}