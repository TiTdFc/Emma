<?php

declare(strict_types=1);

namespace App\Form;

use App\Form\Model\CreateEntryModel;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Form\FormEvent;
use Symfony\Component\Form\FormEvents;
use Symfony\Component\OptionsResolver\OptionsResolver;

class ApiEntryFormType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options)
    {
        $builder
            ->add('participantId', IntegerType::class)
            ->add('token', TextType::class, [
                'required' => false
            ])
            ->add('timestampLocal', TextType::class)
            ->add('timestampUtcOffset', TextType::class)
            ->add('title', TextType::class)
            ->add('content', TextType::class)
            ->add('entryToken', TextType::class)
            ->add('entryType', TextType::class)
            ->add('action', TextType::class)
            ->add('imageSaved', IntegerType::class)
            ->add('entryId', IntegerType::class)
            ->add('folderToken', TextType::class)
            ->add('frequency', IntegerType::class)
            ->add('templateId', IntegerType::class)
            ->add('folderSetId', IntegerType::class)
            ->add('isStatic', IntegerType::class)
        ;

        $builder->addEventListener(
            FormEvents::PRE_SUBMIT,
            [$this, 'onPreSubmit']
        );
    }

    public function configureOptions(OptionsResolver $resolver)
    {
        $resolver->setDefaults(['data_class' => CreateEntryModel::class]);
    }

    /**
     * The mobile app sends data with a mixture of camelCase and snake_case.
     * This function checks for the various types and converts them to use camelCase.
     *
     * @param FormEvent $formEvent
     */
    public function onPreSubmit(FormEvent $formEvent) {
        $data = (array)$formEvent->getData();

        if (array_key_exists('timestamp_local', $data)) {
            $data['timestampLocal'] = $data['timestamp_local'];
            unset($data['timestamp_local']);
        }

        if (array_key_exists('timestamp_utcoffset', $data)) {
            $data['timestampUtcOffset'] = $data['timestamp_utcoffset'];
            unset($data['timestamp_utcoffset']);
        }

        $formEvent->setData($data);
    }
}
