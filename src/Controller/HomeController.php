<?php

namespace App\Controller;

use App\Repository\AbsenceRepository;
use App\Repository\CourseRepository;
use App\Repository\StudentRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class HomeController extends AbstractController
{
    #[Route('/', name: 'home', methods: ['GET'])]
    public function index(StudentRepository $studentRepository, CourseRepository $courseRepository, AbsenceRepository $absenceRepository): Response
    {
        $isProf = $this->isGranted('ROLE_PROF');
        $isStudent = $this->isGranted('ROLE_STUDENT');

        $student = null;
        $studentAbsences = [];

        if ($isStudent && $this->getUser()) {
            $student = $studentRepository->findOneBy(['user' => $this->getUser()]);
            if ($student) {
                $studentAbsences = $absenceRepository->findAbsencesByStudentEmail($student->getEmail());
            }
        }

        return $this->render('home/index.html.twig', [
            'studentsCount' => $studentRepository->count([]),
            'coursesCount' => $courseRepository->count([]),
            'absencesCount' => $absenceRepository->count([]),
            'isProf' => $isProf,
            'isStudent' => $isStudent,
            'student' => $student,
            'studentAbsences' => $studentAbsences,
        ]);
    }
}
