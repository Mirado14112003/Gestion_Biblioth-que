<?php

namespace App\Form;

use App\Entity\Auteur;
use App\Entity\Categorie;
use App\Entity\Livre;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class LivreType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('titre', TextType::class, ['label' => 'Titre du livre'])
            ->add('isbn', TextType::class, ['label' => 'Code ISBN'])
            ->add('editeur', TextType::class, ['label' => 'Éditeur', 'required' => false])
            ->add('datePublication', DateType::class, [
                'widget' => 'single_text',
                'label' => 'Date de publication',
                'required' => false,
            ])
            ->add('nbPages', IntegerType::class, ['label' => 'Nombre de pages', 'required' => false])
            ->add('stockTotal', IntegerType::class, ['label' => 'Stock total d\'exemplaires'])
            ->add('stockDisponible', IntegerType::class, [
                'label' => 'Stock disponible',
                'disabled' => true,
                'help' => 'Calculé automatiquement (égal au stock total à la création, ajusté ensuite par les emprunts/retours).',
            ])
            ->add('resume', TextareaType::class, ['label' => 'Résumé', 'required' => false])
            ->add('auteur', EntityType::class, [
                'class' => Auteur::class,
                'choice_label' => fn(Auteur $auteur) => $auteur->getNomComplet(),
                'label' => 'Auteur',
            ])
            ->add('categorie', EntityType::class, [
                'class' => Categorie::class,
                'choice_label' => 'nom',
                'label' => 'Catégorie',
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Livre::class,
        ]);
    }
}