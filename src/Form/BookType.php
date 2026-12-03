<?php

namespace App\Form;

use App\Entity\Author;
use App\Entity\Book;
use App\Entity\Genre;
use App\Form\DataTransformer\IsbnTransformer;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Event\PreSetDataEvent;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\LanguageType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\UrlType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Form\FormEvents;
use Symfony\Component\OptionsResolver\OptionsResolver;

class BookType extends AbstractType
{
    public function __construct(
        private readonly IsbnTransformer $isbnTransformer,
    ) {}

    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('title', TextType::class)
            ->add('isbn', TextType::class, [
                'required' => false,
            ])
            ->add('summary', TextareaType::class, [
                'required' => false,
                'max_chars' => 2000
            ])
            ->add('publicationDate', DateType::class, [
                'widget' => 'single_text',
                'input' => 'datetime_immutable',
                'required' => false,
            ])
            ->add('language', LanguageType::class, [
                'required' => false,
                'preferred_choices' => ['en', 'fr', 'de', 'es'],
            ])
            ->add('coverUrl', UrlType::class, [
                'required' => false,
            ])
            // multiple without expanded → <select multiple>, still usable with 200 authors
            ->add('authors', EntityType::class, [
                'class' => Author::class,
                'choice_label' => 'name',
                'multiple' => true,
            ])
            ->add('genres', EntityType::class, [
                'class' => Genre::class,
                'choice_label' => 'name',
                'multiple' => true,
            ])
        ;

        $builder->addEventListener(FormEvents::PRE_SET_DATA, function (PreSetDataEvent $event): void {
            if (null === $event->getData()?->getId()) {
                return;
            }

            $event->getForm()->add('isbn', TextType::class, [
                'disabled' => true,
                'help' => 'Summaries were fetched for this ISBN.',
            ]);
        });

        $builder->get('isbn')
            ->addModelTransformer($this->isbnTransformer);

        // The field only exists if the user has the permission: hiding the form_row in Twig
        // is not enough (form_end would render the remaining field, and it would stay submittable)
        if ($options['can_change_availability']) {
            $builder->add('available', CheckboxType::class, [
                'required' => false,
            ]);
        }
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Book::class,
            'can_change_availability' => false,
        ]);
        $resolver->setAllowedTypes('can_change_availability', 'bool');
    }
}
