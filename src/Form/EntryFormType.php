<?php

namespace App\Form;

use App\Entity\Entry;
use App\Entity\User;
use App\Repository\EntryRepository;
use Doctrine\ORM\EntityRepository;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\DateTimeType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\Choice;

class EntryFormType extends AbstractType
{
    /**
     * @var EntryRepository
     */
    private $entryRepository;

    public function __construct(EntryRepository $entryRepository)
    {
        $this->entryRepository = $entryRepository;
    }

    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $user = $options['user'];

        $queryBuilder = $this->entryRepository->forUser(null, $user, true);
        $queryBuilder = $this->entryRepository->forFolders($queryBuilder);

        /** @var Entry[] $entries */
        $entries = $queryBuilder->orderBy('entry.title', 'ASC')->getQuery()->getResult();

        $staticFolders = [];
        $userFolders = [];
        foreach($entries as $entry) {
            $label = $entry->getTitle();

            if ($entry->isStatic()) {
                $staticFolders[$label] = $entry->getEntryToken();
            } else {
                $userFolders[$label] = $entry->getEntryToken();
            }
        }

        $builder
            ->add('entryToken')
            ->add('action', ChoiceType::class, [
                'choices' => [
                    'create' => 'create',
                    'edit' => 'edit',
                    'delete' => 'delete'
                ]
            ])
            ->add('timestampLocal', DateTimeType::class, [
                'widget' => 'single_text'
            ])
            ->add('timestampUtcOffset')
            ->add('entryType', ChoiceType::class, [
                'choices' => [
                    'note' => 'note',
                    'folder' => 'folder'
                ]
            ])
            ->add('title')
            ->add('content')
            ->add('imageSaved')
            ->add('frequency')
            ->add('folderSetId', ChoiceType::class, [
                'choices' => [
                    '0' => 0,
                    '1' => 1,
                    '2' => 2,
                    '3' => 3,
                    '4' => 4
                ]
            ])
            ->add('isStatic')
            ->add('templateId')
            ->add('folderEntryId')
            ->add('folderToken', ChoiceType::class, [
                'placeholder' => 'Choose a folder',
                'label' => 'folder',
                'choices' => [
                    'Static Folders' => $staticFolders,
                    'User Folders' => $userFolders
                ]
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Entry::class,
            'user' => null
        ]);

        $resolver->setAllowedTypes('user', User::class);
    }
}
