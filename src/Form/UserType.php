<?php

namespace App\Form;

use App\Entity\User;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CollectionType;
use Symfony\Component\Form\Extension\Core\Type\HiddenType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\TimezoneType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class UserType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options)
    {
	    $builder
            ->add('username', TextType::class, array(
                'attr' => array('class' => 'form-control'),
                'label_attr' => array('class' => 'form-label')
            ))
		    ->add('password', PasswordType::class, array(
			    'attr' => array('class' => 'form-control'),
			    'label_attr' => array('class' => 'form-label',
			                          'name' => '_password'),
		    ))
		    ->add('roles', CollectionType::class, array(
			    'entry_type' => TextType::class,
			    'allow_add' => false,
			    'attr' => array('class' => 'form-field'),
			    'label_attr' => array('class' => 'form-label'),
		    ))
	    ;
    }

    public function configureOptions(OptionsResolver $resolver)
    {
        $resolver->setDefaults([
            'data_class' => User::class,
        ]);
    }
}
