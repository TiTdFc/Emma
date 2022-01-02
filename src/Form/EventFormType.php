<?php

declare(strict_types=1);

namespace App\Form;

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
                'widget' => 'single_text'
            ])
            ->add('endTime', TimeType::class, [
                'input' => 'datetime',
                'widget' => 'single_text'
            ])
            ->add('title', TextType::class, [
                'attr' => [
                    'placeholder' => 'Tap Here'
                ]
            ])
            ->add('description', TextareaType::class, [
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
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => EventModel::class
        ]);
    }
}
