<?php

declare(strict_types=1);

namespace MauticPlugin\MauticTabdealBundle\Form\Type;

use Mautic\CoreBundle\Form\Type\FormButtonsType;
use MauticPlugin\MauticTabdealBundle\Entity\TabdealSettings;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

/**
 * @extends AbstractType<TabdealSettings>
 */
class TabdealSettingsType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder->add('buttons', FormButtonsType::class);
        $builder->add(
            'isChecked',
            CheckboxType::class,
            [
                'label' => 'mautic.tabdeal.form.is_checked',
                'required' => false,
                'label_attr' => ['class' => 'control-label'],
                'attr' => ['class' => 'form-control'],
            ]
        );
        $builder->add(
            'textFieldOne',
            TextType::class,
            [
                'label' => 'mautic.tabdeal.form.text_field_one',
                'required' => false,
                'label_attr' => ['class' => 'control-label'],
                'attr' => ['class' => 'form-control'],
            ]
        );
        $builder->add(
            'textFieldTwo',
            TextType::class,
            [
                'label' => 'mautic.tabdeal.form.text_field_two',
                'required' => false,
                'label_attr' => ['class' => 'control-label'],
                'attr' => ['class' => 'form-control'],
            ]
        );
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => TabdealSettings::class,
        ]);
    }
}
