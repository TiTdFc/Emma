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
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => EventModel::class
        ]);
    }
}
