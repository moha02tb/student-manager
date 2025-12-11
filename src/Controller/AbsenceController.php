<?php

namespace App\Controller;

use App\Entity\Absence;
use App\Form\AbsenceType;
use App\Repository\AbsenceRepository;
use App\Repository\StudentRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/absence', name: 'absence_')]
class AbsenceController extends AbstractController
{
    #[Route('', name: 'index', methods: ['GET'])]
    public function index(Request $request, AbsenceRepository $absenceRepository, StudentRepository $studentRepository): Response
    {
        $page = max(1, (int) $request->query->get('page', 1));
        $limit = 10;

        if ($this->isGranted('ROLE_STUDENT')) {
            $student = $studentRepository->findOneBy(['user' => $this->getUser()]);

            if (!$student) {
                $this->addFlash('error', 'Votre compte n\'est pas encore lie a un etudiant.');

                return $this->redirectToRoute('home');
            }

            $result = $absenceRepository->paginateForStudent($student, $page, $limit);
        } else {
            $result = $absenceRepository->paginate($page, $limit);
        }
        $totalPages = (int) ceil($result['total'] / $limit);

        return $this->render('absence/index.html.twig', [
            'absences' => $result['items'],
            'total' => $result['total'],
            'page' => $page,
            'totalPages' => $totalPages,
        ]);
    }

    #[Route('/new', name: 'new', methods: ['GET', 'POST'])]
    #[IsGranted('ROLE_PROF')]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $absence = new Absence();
        $form = $this->createForm(AbsenceType::class, $absence);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($absence);
            $entityManager->flush();

            $this->addFlash('success', 'Absence enregistrée.');

            return $this->redirectToRoute('absence_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('absence/new.html.twig', [
            'absence' => $absence,
            'form' => $form->createView(),
        ]);
    }

    #[Route('/{id}', name: 'show', methods: ['GET'])]
    public function show(Absence $absence, StudentRepository $studentRepository): Response
    {
        if ($this->isGranted('ROLE_STUDENT')) {
            $student = $studentRepository->findOneBy(['user' => $this->getUser()]);

            if (!$student || $absence->getStudent()?->getId() !== $student->getId()) {
                throw $this->createAccessDeniedException('Vous ne pouvez consulter que vos propres absences.');
            }
        }

        return $this->render('absence/show.html.twig', [
            'absence' => $absence,
        ]);
    }

    #[Route('/{id}/edit', name: 'edit', methods: ['GET', 'POST'])]
    #[IsGranted('ROLE_PROF')]
    public function edit(Request $request, Absence $absence, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(AbsenceType::class, $absence);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            $this->addFlash('success', 'Absence mise à jour.');

            return $this->redirectToRoute('absence_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('absence/edit.html.twig', [
            'absence' => $absence,
            'form' => $form->createView(),
        ]);
    }

    #[Route('/{id}', name: 'delete', methods: ['POST'])]
    #[IsGranted('ROLE_PROF')]
    public function delete(Request $request, Absence $absence, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete' . $absence->getId(), $request->request->get('_token'))) {
            $entityManager->remove($absence);
            $entityManager->flush();

            $this->addFlash('success', 'Absence supprimée.');
        }

        return $this->redirectToRoute('absence_index', [], Response::HTTP_SEE_OTHER);
    }

    #[Route('/student/{email}', name: 'by_student_email', methods: ['GET'])]
    #[IsGranted('ROLE_PROF')]
    public function byStudentEmail(AbsenceRepository $absenceRepository, string $email): Response
    {
        $absences = $absenceRepository->findAbsencesByStudentEmail($email);

        return $this->render('absence/list.html.twig', [
            'absences' => $absences,
            'email' => $email,
        ]);
    }
}
