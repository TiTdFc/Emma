<?php

namespace App\Form;

use App\Form\Model\ApiTimestampModel;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Form\FormEvent;
use Symfony\Component\Form\FormEvents;
use Symfony\Component\OptionsResolver\OptionsResolver;

class ApiTimestampFormType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options)
    {
        $builder
            ->add('timestampLocal', TextType::class)
            ->add('timestampUtcOffset', TextType::class)
        ;

        $builder->addEventListener(
            FormEvents::PRE_SUBMIT,
            [$this, 'onPreSubmit']
        );
    }

    public function configureOptions(OptionsResolver $resolver)
    {
        $resolver->setDefaults(['data_class' => ApiTimestampModel::class]);
    }

    /**
     * The mobile app sends data with a mixture of camelCase and snake_case.
     * This function checks for the various types and converts them to use camelCase.
     *
     * This function will also ignore any and all other fields except those relevant to timestamp data.
     *
     * @param FormEvent $formEvent
     */
    public function onPreSubmit(FormEvent $formEvent) {
        /** @var \stdClass|array $data */
        $data = $formEvent->getData();
        $finalData = [];

        if (is_array($data)) {
            if (array_key_exists('timestamp_local', $data)) {
                $finalData['timestampLocal'] = $data['timestamp_local'];
            }

            if (array_key_exists('timestamp_utcoffset', $data)) {
                $finalData['timestampUtcOffset'] = $data['timestamp_utcoffset'];
            }
        } else {
            if (property_exists($data, 'timestamp_local')) {
                $finalData['timestampLocal'] = $data->timestamp_local;
            }

            if (property_exists($data, 'timestamp_utcoffset')) {
                $finalData['timestampUtcOffset'] = $data->timestamp_utcoffset;
            }
        }

        $formEvent->setData($finalData);
    }
}
