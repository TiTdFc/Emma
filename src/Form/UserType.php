<?php

namespace App\Form;

use App\Entity\User;
use Doctrine\DBAL\Types\DateType;
use phpDocumentor\Reflection\Types\Null_;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\BirthdayType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\CollectionType;
use Symfony\Component\Form\Extension\Core\Type\HiddenType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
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
            ->add('program', ChoiceType::class, array(
                'attr' => array('class' => 'form-field'),
                'label_attr' => array('class' => 'form-label'),
                'choices' => array(
                    '' => '',
                    'Davis' => 'davis',
                    'Emma' => 'emma'
                ),
//                'preferred_choices' => array(1),
                'required' => true,
            ))
            ->add('davisId', IntegerType::class, array(
                'attr' => array('class' => 'form-control'),
                'label_attr' => array('class' => 'form-label'),
                'label' => 'Davis ID',
                'required' => false
            ))
            ->add('name', TextType::class, array(
                'attr' => array('class' => 'form-control'),
                'label_attr' => array('class' => 'form-label'),
                'label' => 'Name',
                'required' => false
            ))
            ->add('email', TextType::class, array(
                'attr' => array('class' => 'form-control'),
                'label_attr' => array('class' => 'form-label'),
                'label' => 'Email',
                'required' => false
            ))
            ->add('birthday', BirthdayType::class, array(
                'attr' => array('class' => 'form-control'),
                'label_attr' => array('class' => 'form-label'),
                'label' => 'Birthday',
                'required' => false,
                'widget' => 'single_text'
            ))
            ->add('medicalConditions', TextareaType::class, array(
                'attr' => array('class' => 'form-control'),
                'label_attr' => array('class' => 'form-label'),
                'label' => 'Medical Conditions',
                'required' => false
            ))
            ->add('medications', TextareaType::class, array(
                'attr' => array('class' => 'form-control'),
                'label_attr' => array('class' => 'form-label'),
                'label' => 'Medications',
                'required' => false
            ))
            ->add('allergies', TextareaType::class, array(
                'attr' => array('class' => 'form-control'),
                'label_attr' => array('class' => 'form-label'),
                'label' => 'Allergies',
                'required' => false
            ))
            ->add('address', TextareaType::class, array(
                'attr' => array('class' => 'form-control'),
                'label_attr' => array('class' => 'form-label'),
                'label' => 'Address',
                'required' => false
            ))
            ->add('homePhone', TextType::class, array(
                'attr' => array('class' => 'form-control'),
                'label_attr' => array('class' => 'form-label'),
                'label' => 'Home Phone',
                'required' => false
            ))
            ->add('cellPhone', TextType::class, array(
                'attr' => array('class' => 'form-control'),
                'label_attr' => array('class' => 'form-label'),
                'label' => 'Cell Phone',
                'required' => false
            ))
            ->add('doctorName', TextType::class, array(
                'attr' => array('class' => 'form-control'),
                'label_attr' => array('class' => 'form-label'),
                'label' => 'Doctor Name',
                'required' => false
            ))
            ->add('doctorPhone', TextType::class, array(
                'attr' => array('class' => 'form-control'),
                'label_attr' => array('class' => 'form-label'),
                'label' => 'Doctor Phone',
                'required' => false
            ))
            ->add('alt1Name', TextType::class, array(
                'attr' => array('class' => 'form-control'),
                'label_attr' => array('class' => 'form-label'),
                'label' => 'Alternate Contact Name',
                'required' => false
            ))
            ->add('alt1Relation', TextType::class, array(
                'attr' => array('class' => 'form-control'),
                'label_attr' => array('class' => 'form-label'),
                'label' => 'Alternate Contact Relationship to Individual',
                'required' => false
            ))
            ->add('alt1Phone', TextType::class, array(
                'attr' => array('class' => 'form-control'),
                'label_attr' => array('class' => 'form-label'),
                'label' => 'Alternate Contact Phone',
                'required' => false
            ))
            ->add('alt1AltPhone', TextType::class, array(
                'attr' => array('class' => 'form-control'),
                'label_attr' => array('class' => 'form-label'),
                'label' => 'Alternate Contact Alt Phone',
                'required' => false
            ))
            ->add('participantType', IntegerType::class, array(
                'attr' => array('class' => 'form-control'),
                'label_attr' => array('class' => 'form-label'),
                'label' => 'Participant Type',
                'required' => false
            ))
		    ->add('deactivated', ChoiceType::class, array(
			    'attr' => array('class' => 'form-field'),
			    'label_attr' => array('class' => 'form-label'),
			    'choices' => array(
				    '' => null,
				    'No' => null,
				    'Yes' => 1
			    ),
//                'preferred_choices' => array(1),
			    'required' => true,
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
