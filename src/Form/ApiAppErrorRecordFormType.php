<?php

declare(strict_types=1);

namespace App\Form;

use App\Form\Model\CreateAppErrorRecordModel;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class ApiAppErrorRecordFormType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options)
    {
        $builder
            ->add('createdAt', TextType::class)
            ->add('utcOffset', TextType::class)
            ->add('title', TextType::class)
            ->add('message', TextType::class, [
                'empty_data' => ''
            ])
            ->add('userId', IntegerType::class)
        ;
    }

    public function configureOptions(OptionsResolver $resolver)
    {
        $resolver->setDefaults(['data_class' => CreateAppErrorRecordModel::class]);
    }
}
