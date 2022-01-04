<?php

declare(strict_types=1);

namespace App\Form;

use App\Form\Model\CreateInteractionModel;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Form\FormEvent;
use Symfony\Component\Form\FormEvents;
use Symfony\Component\OptionsResolver\OptionsResolver;

class ApiInteractionFormType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options)
    {
        $builder
            ->add('interactionId', IntegerType::class)
            ->add('timestampLocal', TextType::class)
            ->add('timestampUtcOffset', TextType::class)
            ->add('elementId', IntegerType::class)
            ->add('interaction', TextType::class)
            ->add('itemType', TextType::class, [
                'required' => false
            ])
            ->add('itemToken', TextType::class, [
                'required' => false,
            ])
            // The mobile app sends this for some reason
            ->add('participantId', IntegerType::class, [
                'required' => false
            ])
            // The mobile app sends this for some reason
            ->add('token', TextType::class, [
                'required' => false,
            ])
        ;

        $builder->addEventListener(
            FormEvents::PRE_SUBMIT,
            [$this, 'onPreSubmit']
        );
    }

    public function configureOptions(OptionsResolver $resolver)
    {
        $resolver->setDefaults(['data_class' => CreateInteractionModel::class]);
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
