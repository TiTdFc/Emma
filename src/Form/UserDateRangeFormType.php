<?php

declare(strict_types=1);

namespace App\Form;

use App\Form\Model\UserDateRangeModel;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\HiddenType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class UserDateRangeFormType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options)
    {
        $builder
            ->add('start',DateType::class, [
                'widget' => 'single_text',
                'required' => false,
            ])
            ->add('end',DateType::class, [
                'widget' => 'single_text',
                'required' => false,
            ])
            ->add('username', HiddenType::class, [
                'required' => false,
            ])
            ->add('password', HiddenType::class, [
                'required' => false,
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver)
    {
        $resolver->setDefaults(['data_class' => UserDateRangeModel::class]);
    }
}
