<?php

namespace App\Form;

use App\Entity\Absence;
use App\Entity\Course;
use App\Entity\Student;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\DateTimeType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class AbsenceType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('date', DateTimeType::class, [
                'label' => 'Date',
                'widget' => 'single_text',
                'attr' => [
                    'max' => (new \DateTimeImmutable())->format('Y-m-d\\TH:i'),
                ],
            ])
            ->add('reason', TextType::class, [
                'label' => 'Motif',
            ])
            ->add('student', EntityType::class, [
                'label' => 'Étudiant',
                'class' => Student::class,
                'choice_label' => static fn (Student $student) => $student->__toString(),
                'placeholder' => 'Choisir un étudiant',
            ])
            ->add('course', EntityType::class, [
                'label' => 'Cours',
                'class' => Course::class,
                'choice_label' => 'title',
                'placeholder' => 'Choisir un cours',
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Absence::class,
        ]);
    }
}
