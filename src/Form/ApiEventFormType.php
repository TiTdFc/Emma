<?php

declare(strict_types=1);

namespace App\Form;

use App\Form\Model\CreateEventModel;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Form\FormEvent;
use Symfony\Component\Form\FormEvents;
use Symfony\Component\OptionsResolver\OptionsResolver;

class ApiEventFormType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options)
    {
        $builder
            ->add('eventId', IntegerType::class)
            ->add('eventToken', TextType::class)
            ->add('timestampLocal', TextType::class)
            ->add('timestampUtcOffset', TextType::class)
            ->add('action', TextType::class)
            ->add('eventType', TextType::class)
            ->add('eventDate', TextType::class)
            ->add('noSpecifiedTime', IntegerType::class)
            ->add('startTime', TextType::class)
            ->add('endTime', TextType::class)
            ->add('taskTitle', TextType::class)
            ->add('taskDescription', TextType::class)
            ->add('priority', IntegerType::class)
            ->add('reminderPrior', IntegerType::class)
            ->add('reminderPriorSixth', IntegerType::class)
            ->add('reminderPriorQuarter', IntegerType::class)
            ->add('reminderPriorHalf', IntegerType::class)
            ->add('reminderPriorWhole', IntegerType::class)
            ->add('reminderAtEvent', IntegerType::class)
            ->add('completed', IntegerType::class)
            ->add('recurring', IntegerType::class)
            ->add('recurringStartDate', TextType::class)
            ->add('recurringEndDate', TextType::class)
            ->add('recurringFrequency', TextType::class)
            ->add('recurringSunday', IntegerType::class)
            ->add('recurringMonday', IntegerType::class)
            ->add('recurringTuesday', IntegerType::class)
            ->add('recurringWednesday', IntegerType::class)
            ->add('recurringThursday', IntegerType::class)
            ->add('recurringFriday', IntegerType::class)
            ->add('recurringSaturday', IntegerType::class)
            ->add('recurringHide', IntegerType::class)
            ->add('isHealthTrack', IntegerType::class)
            ->add('healthTrackGoal', TextType::class)
            ->add('healthTrackData', TextType::class)
            ->add('healthTrackType', TextType::class)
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
        $resolver->setDefaults(['data_class' => CreateEventModel::class]);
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
