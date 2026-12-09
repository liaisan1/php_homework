<?php

namespace App\Form;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class LoginType extends AbstractType
{
    public function buildForm(
        FormBuilderInterface $builder,
        array $options
    ): void {
        $builder
            ->add('_username', EmailType::class, [
                'label' => 'Электронная почта',
                'attr' => [
                    'placeholder' => 'example@mail.ru',
                    'autocomplete' => 'email',
                ],
            ])
            ->add('_password', PasswordType::class, [
                'label' => 'Пароль',
                'attr' => [
                    'autocomplete' => 'current-password',
                ],
            ])
            ->add('submit', SubmitType::class, [
                'label' => 'Войти',
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'csrf_protection' => true,
            'csrf_field_name' => '_csrf_token',
            'csrf_token_id' => 'authenticate',
        ]);
    }

    public function getBlockPrefix(): string
    {
        return '';
    }
}