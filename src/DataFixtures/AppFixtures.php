<?php

namespace App\DataFixtures;

use App\Entity\Absence;
use App\Entity\Course;
use App\Entity\Student;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class AppFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $students = [];
        for ($i = 1; $i <= 3; ++$i) {
            $student = (new Student())
                ->setFirstName('Prenom ' . $i)
                ->setLastName('Nom ' . $i)
                ->setEmail('student' . $i . '@exemple.com');
            $manager->persist($student);
            $students[] = $student;
        }

        $courses = [];
        for ($i = 1; $i <= 3; ++$i) {
            $course = (new Course())
                ->setTitle('Cours ' . $i)
                ->setDescription('Description du cours ' . $i);
            $manager->persist($course);
            $courses[] = $course;
        }

        // Génère quelques absences de démonstration
        for ($i = 0; $i < 5; ++$i) {
            $absence = (new Absence())
                ->setDate(new \DateTime('-' . $i . ' days'))
                ->setReason('Motif ' . ($i + 1))
                ->setStudent($students[array_rand($students)])
                ->setCourse($courses[array_rand($courses)]);
            $manager->persist($absence);
        }

        $manager->flush();
    }
}
