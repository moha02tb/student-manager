<?php

namespace App\DataFixtures;

use App\Entity\User;
use App\Entity\Student;
use App\Entity\Prof;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class UserFixtures extends Fixture
{
    public function __construct(private readonly UserPasswordHasherInterface $passwordHasher)
    {
    }

    public function load(ObjectManager $manager): void
    {
        // Professeur démo
        $profUser = new User();
        $profUser->setEmail('prof@demo.test');
        $profUser->setRoles(['ROLE_PROF']);
        $profUser->setPassword($this->passwordHasher->hashPassword($profUser, 'prof123'));
        $manager->persist($profUser);

        $prof = new Prof();
        $prof->setFirstName('Marie');
        $prof->setLastName('Durand');
        $prof->setEmail('prof@demo.test');
        $prof->setUser($profUser);
        $manager->persist($prof);

        // Étudiant démo
        $studentUser = new User();
        $studentUser->setEmail('student@demo.test');
        $studentUser->setRoles(['ROLE_STUDENT']);
        $studentUser->setPassword($this->passwordHasher->hashPassword($studentUser, 'student123'));
        $manager->persist($studentUser);

        $student = new Student();
        $student->setFirstName('Alex');
        $student->setLastName('Martin');
        $student->setEmail('student@demo.test');
        $student->setUser($studentUser);
        $manager->persist($student);

        $manager->flush();
    }
}
