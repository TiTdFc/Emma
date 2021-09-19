<?php

namespace App\Form;

use App\Entity\EventDate;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Form\FormEvent;
use Symfony\Component\Form\FormEvents;
use Symfony\Component\OptionsResolver\OptionsResolver;

class DateInputFormType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options)
    {
        $builder
            ->add('y', TextType::class)
            ->add('m', TextType::class)
            ->add('d', TextType::class)
        ;

        $builder->addEventListener(
            FormEvents::SUBMIT,
            [$this, 'onSubmit']
        );
    }

    public function configureOptions(OptionsResolver $resolver)
    {
        $resolver->setDefaults(['data_class' => EventDate::class]);
    }

    public function onSubmit(FormEvent $event): void
    {
        /** @var EventDate $date */
        $date = $event->getData();

        // If there are no values provided, the form sets them to null
        // For backwards compatibility, we want empty strings as the default value.
        if (null === $date->y) {
            $date->y = '';
        }
        if (null === $date->m) {
            $date->m = '';
        }
        if (null === $date->d) {
            $date->d = '';
        }

        // If we have all fields set, set the "set" field to true
        // Again, this is for backwards compatibility since it's a public property. Some code depends on checking this value.
        if ($date->allDateFieldsSet()) {
            $date->set = true;
        } else {
            // All fields must be set, otherwise we don't consider it set at all.
            $date->clear();
        }
    }
}
