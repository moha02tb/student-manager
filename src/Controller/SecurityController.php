<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Authentication\AuthenticationUtils;

class SecurityController extends AbstractController
{
    #[Route('/login', name: 'app_login', methods: ['GET', 'POST'])]
    public function login(AuthenticationUtils $authenticationUtils): Response
    {
        if ($this->getUser()) {
            return $this->redirectToRoute('redirect_by_role');
        }

        return $this->render('security/login.html.twig', [
            'last_username' => $authenticationUtils->getLastUsername(),
            'error' => $authenticationUtils->getLastAuthenticationError(),
        ]);
    }

    #[Route('/login/redirect', name: 'redirect_by_role', methods: ['GET'])]
    public function redirectByRole(): Response
    {
        $user = $this->getUser();

        if ($user instanceof \App\Entity\User && $user->isMustChangePassword()) {
            return $this->redirectToRoute('account_password');
        }

        if ($this->isGranted('ROLE_PROF')) {
            return $this->redirectToRoute('course_index');
        }

        if ($this->isGranted('ROLE_STUDENT')) {
            return $this->redirectToRoute('student_index');
        }

        return $this->redirectToRoute('home');
    }

    #[Route('/logout', name: 'app_logout')]
    public function logout(): void
    {
        throw new \LogicException('This method is intercepted by the firewall logout key.');
    }
}
