<?php

namespace App\Form\Extension;

use Symfony\Component\Form\AbstractTypeExtension;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\FormInterface;
use Symfony\Component\Form\FormView;
use Symfony\Component\OptionsResolver\Options;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\Length;

final class MaxCharsExtension extends AbstractTypeExtension
{
    public static function getExtendedTypes(): iterable
    {
        return [TextareaType::class];
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->define('max_chars')->default(null)->allowedTypes('null', 'int');

        $resolver->addNormalizer('constraints', static function (Options $options, array $constraints): array {
            return null === $options['max_chars']
                ? $constraints
                : [...$constraints, new Length(max: $options['max_chars'])];
        });
    }

    public function buildView(FormView $view, FormInterface $form, array $options): void
    {
        if (null === $options['max_chars']) {
            return;
        }

        $view->vars['attr']['maxlength'] = $options['max_chars'];
        $view->vars['help'] ??= 'Up to %max% characters.';
        $view->vars['help_translation_parameters']['%max%'] = $options['max_chars'];
    }
}
