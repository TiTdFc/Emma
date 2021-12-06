<?php

namespace App\Form;

use App\Entity\Entry;
use App\Entity\User;
use App\Form\Model\FilterEntryModel;
use App\Repository\EntryRepository;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\DateTimeType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class FilterEntryFormType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('entryType', ChoiceType::class, [
                'choices' => [
                    'All' => 'all',
                    'Note' => 'note',
                    'Folder' => 'folder'
                ]
            ])
            ->add('content', TextType::class, [
                'required' => false
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
                                   'data_class' => FilterEntryModel::class,
                               ]);
    }
}
