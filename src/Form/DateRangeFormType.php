<?php

declare(strict_types=1);

namespace App\Form;

use App\Form\Model\DateRangeModel;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class DateRangeFormType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options)
    {
        $builder
            ->add('start',DateType::class, [
                'widget' => 'single_text',
                'view_timezone' => $options['timezone'],
                'required' => false,
            ])
            ->add('end',DateType::class, [
                'widget' => 'single_text',
                'view_timezone' => $options['timezone'],
                'required' => false,

            ])
            ->add('timezone', TextType::class, [
                'required' => false
            ]);
    }

    public function configureOptions(OptionsResolver $resolver)
    {
        $resolver->setDefaults(['data_class' => DateRangeModel::class]);
        $resolver->setRequired('timezone');
    }
}
