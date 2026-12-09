<?php

namespace App\Form;

use App\Entity\Category;
use App\Entity\Recipe;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\Image;

class RecipeType extends AbstractType
{
    public function buildForm(
        FormBuilderInterface $builder,
        array $options
    ): void {
        $builder
            ->add('title', null, [
                'label' => 'Название рецепта',
            ])
            ->add('description', TextareaType::class, [
                'label' => 'Описание',
            ])
            ->add('ingredients', TextareaType::class, [
                'label' => 'Ингредиенты',
            ])
            ->add('instructions', TextareaType::class, [
                'label' => 'Способ приготовления',
            ])
            ->add('category', EntityType::class, [
                'class' => Category::class,
                'choice_label' => 'name',
                'label' => 'Категория',
            ])
            ->add('imageFile', FileType::class, [
                'label' => 'Фотография блюда',
                'mapped' => false,
                'required' => false,
                'help' => 'JPG, PNG или WebP — до 5 МБ',
                'attr' => [
                    'accept' => 'image/jpeg,image/png,image/webp',
                ],
                'constraints' => [
                    new Image(
                        maxSize: '5M',
                        mimeTypes: [
                            'image/jpeg',
                            'image/png',
                            'image/webp',
                        ],
                        mimeTypesMessage: 'Выберите изображение JPG, PNG или WebP.',
                        maxSizeMessage: 'Размер фотографии не должен превышать 5 МБ.'
                    ),
                ],
            ])
            ->add('save', SubmitType::class, [
                'label' => 'Сохранить рецепт',
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Recipe::class,
        ]);
    }
}