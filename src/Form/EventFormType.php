<?php

declare(strict_types=1);

namespace App\Form;

use App\Entity\Event;
use App\Form\Model\EventModel;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\DateTimeType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\TimeType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\Choice;

class EventFormType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('date', DateType::class, [
                'widget' => 'single_text'
            ])
            ->add('startTime', TimeType::class, [
                'input' => 'datetime',
                'widget' => 'single_text',
                'required' => false,
            ])
            ->add('endTime', TimeType::class, [
                'input' => 'datetime',
                'widget' => 'single_text',
                'required' => false
            ])
            ->add('title', TextType::class, [
                'required' => true,
                'empty_data' => '',
                'attr' => [
                    'placeholder' => 'Tap Here'
                ]
            ])
            ->add('description', TextareaType::class, [
                'required' => true,
                'empty_data' => '',
                'attr' => [
                    'placeholder' => 'Tap Here'
                ]
            ])
            ->add('highPriority', ChoiceType::class, [
                'label' => 'Is this event high priority?',
                'choices' => [
                    'NO' => false,
                    'YES' => true
                ],
                'expanded' => true,
                'multiple' => false,
            ])
            ->add('reminders', ChoiceType::class, [
                'label' => 'Reminder(s)',
                'choices' => [
                    'None' => 'none',
                    'Start Time' => 'start',
                    '10 min' => '10',
                    '15 min' => '15',
                    '30 min' => '30',
                    '60 min' => '60',
                ],
                'expanded' => true,
                'multiple' => true,
            ])
            ->add('healthTrackType', ChoiceType::class, [
                'label' => 'Is this event for health tracking?',
                'choices' => [
                    'None' => 'none', // We don't use the Event's constant, because it is an empty string.
                    'Physical' => Event::TRACK_TYPE_PHYSICAL,
                    'Cognitive' => Event::TRACK_TYPE_MENTAL,
                    'Wellbeing' => Event::TRACK_TYPE_WELLBEING,
                    'Weight' => Event::TRACK_TYPE_WEIGHT,
                    'Blood Pressure' => Event::TRACK_TYPE_BLOOD_PRESSURE,
                    'Medication' => Event::TRACK_TYPE_MEDICATION,
                    'Cognitive Testing' => Event::TRACK_TYPE_COGNITIVE,
                    'Health' => Event::TRACK_TYPE_HEALTH,
                    'Emotion' => Event::TRACK_TYPE_EMOTION
                ],
            ])
            ->add('repeat', EventRepeatFormType::class)
            ->add('modifyAllFutureEvents', CheckboxType::class, [
                'attr' => [
                    // Identify it easily in js
                    'class' => "js-modify-all-future-events"
                ],
                'required' => false
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => EventModel::class
        ]);
    }
}
