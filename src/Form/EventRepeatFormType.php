<?php

declare(strict_types=1);

namespace App\Form;

use App\Entity\Event;
use App\Form\Model\EventRepeatModel;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\DateTimeType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class EventRepeatFormType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('repeatInterval', ChoiceType::class, [
                'choices' => [
                    'None' => Event::RECURRING_NONE,
                    'Daily' => Event::RECURRING_DAILY,
                    'Weekly' => Event::RECURRING_WEEKLY,
                    'Monthly' => Event::RECURRING_MONTHLY,
                    'Yearly' => Event::RECURRING_YEARLY
                ]
            ])
            ->add('daysOfWeek', ChoiceType::class, [
                'label' => 'Weekdays',
                'choices' => [
                    'Sun' => 0,
                    'Mon' => 1,
                    'Tue' => 2,
                    'Wed' => 3,
                    'Thu' => 4,
                    'Fri' => 5,
                    'Sat' => 6
                ],
                'multiple' => true,
                'required' => false,
            ])
            ->add('endRepeat', DateType::class, [
                'widget' => 'single_text',
                'label' => 'Stop Repeat',
                'required' => false,
            ])
            ->add('hideOnCalendar', CheckboxType::class, [
                'label' => 'Hide Repeated Event From Calendar?',
                'required' => false
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults(['data_class' => EventRepeatModel::class]);
    }
}