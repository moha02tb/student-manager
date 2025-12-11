<?php

namespace App\Controller;

use App\Entity\User;
use App\Form\ChangePasswordType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/account')]
class AccountController extends AbstractController
{
    #[Route('/password', name: 'account_password', methods: ['GET', 'POST'])]
    #[IsGranted('ROLE_USER')]
    public function changePassword(
        Request $request,
        UserPasswordHasherInterface $passwordHasher,
        EntityManagerInterface $entityManager
    ): Response {
        $user = $this->getUser();
        if (!$user instanceof User) {
            throw $this->createAccessDeniedException('Utilisateur non reconnu.');
        }

        $form = $this->createForm(ChangePasswordType::class);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $current = (string) $form->get('currentPassword')->getData();
            $newPassword = (string) $form->get('newPassword')->getData();

            if (!$passwordHasher->isPasswordValid($user, $current)) {
                $form->get('currentPassword')->addError(
                    new \Symfony\Component\Form\FormError('Mot de passe actuel incorrect.')
                );
            } else {
                $user->setPassword($passwordHasher->hashPassword($user, $newPassword));
                $user->setMustChangePassword(false);
                $entityManager->flush();

                $this->addFlash('success', 'Mot de passe mis à jour.');
                return $this->redirectToRoute('redirect_by_role');
            }
        }

        return $this->render('account/password.html.twig', [
            'form' => $form->createView(),
        ]);
    }
}
