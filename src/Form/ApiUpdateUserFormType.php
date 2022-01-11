<?php

declare(strict_types=1);

namespace App\Form;

use App\Form\Model\ApiUpdateUserModel;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\DateTimeType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Form\FormEvent;
use Symfony\Component\Form\FormEvents;
use Symfony\Component\OptionsResolver\OptionsResolver;

class ApiUpdateUserFormType extends AbstractType
{
    // TODO make sure missing values are okay
    // TODO comment on alt fields in user class so we know what they are
    // TODO make sure backwards compatible
    public function buildForm(FormBuilderInterface $builder, array $options)
    {
        $builder
            ->add('name', TextType::class)
            ->add('username', TextType::class)
            ->add('studyId', TextType::class)
            ->add('email', IntegerType::class)
            ->add('alternateEmail', TextType::class)
            ->add('lastLoginLocal', DateTimeType::class, [
                'html5' => false,
                'format' => 'Y-m-d H:i:s',
                'widget' => 'single_text'
            ])
            ->add('lastLoginUtcOffset', TextType::class)
            ->add('lastUpdatedLocal', DateTimeType::class, [
                'html5' => false,
                'format' => 'Y-m-d H:i:s',
                'widget' => 'single_text'
            ])
            ->add('lastUpdatedUtcOffset', TextType::class)
            ->add('birthday', DateTimeType::class, [
                'html5' => false,
                'format' => 'Y-m-d',
                'widget' => 'single_text'
            ])
            ->add('medicalConditions', TextType::class)
            ->add('medications', TextType::class)
            ->add('medications', TextType::class)
            ->add('allergies', TextType::class)
            ->add('address', TextType::class)
            ->add('homePhone', TextType::class)
            ->add('cellPhone', TextType::class)
            ->add('doctorName', TextType::class)
            ->add('doctorPhone', TextType::class)
            ->add('alt1Name', TextType::class)
            ->add('alt1Relation', TextType::class)
            ->add('alt1Phone', TextType::class)
            ->add('alt1AltPhone', TextType::class)
            ->add('alt1Email', TextType::class)
            ->add('alt2Name', TextType::class)
            ->add('alt2Relation', TextType::class)
            ->add('alt2Phone', TextType::class)
            ->add('alt2AltPhone', TextType::class)
            ->add('alt2Email', TextType::class)
            ->add('golPEX', TextType::class)
            ->add('golMEX', TextType::class)
            ->add('golWEX', TextType::class)
            ->add('golWEIGHT', TextType::class)
            ->add('golBP', TextType::class)
            ->add('golCOGT', TextType::class)
            ->add('golRATE', TextType::class)
            ->add('golERATE', TextType::class)
        ;

        $builder->addEventListener(
            FormEvents::PRE_SUBMIT,
            [$this, 'onPreSubmit']
        );
    }

    public function configureOptions(OptionsResolver $resolver)
    {
        $resolver->setDefaults(['data_class' => ApiUpdateUserModel::class]);
    }

    /**
     * The mobile app sends data with a mixture of camelCase and snake_case.
     * This function checks for the various types and converts them to use camelCase.
     *
     * @param FormEvent $formEvent
     */
    public function onPreSubmit(FormEvent $formEvent) {
        $data = (array)$formEvent->getData();

        foreach(self::keyMappings as $oldKey => $newKey) {
            if (array_key_exists($oldKey, $data)) {
                $data[$newKey] = $data[$oldKey];
                unset($data[$oldKey]);
            }
        }

        $formEvent->setData($data);
    }

    const keyMappings = [
        'lastLogin_local' => 'lastLoginLocal',
        'lastLogin_utcoffset' => 'lastLoginUtcOffset',
        'lastUpdated_local' => 'lastUpdatedLocal',
        'lastUpdated_utcoffset' => 'lastUpdatedUtcOffset'
    ];
}