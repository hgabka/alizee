<?php

namespace App\Controller;

use App\Entity\User;
use Hgabka\UserBundle\Controller\AbstractLoginController;
use Hgabka\UserBundle\Form\AdminLoginForm;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Core\User\UserInterface;

final class AdminLoginController extends AbstractLoginController
{
    #[Route('/admin/login', name: 'admin_login')]
    public function loginAction(?UserInterface $user = null): Response
    {
        if ($user instanceof User) {
            return $this->redirectToRoute('sonata_admin_dashboard');
        }

        $form = $this->createForm(AdminLoginForm::class, [
            'email' => $this->authenticationUtils->getLastUsername(),
        ]);

        return $this->render('security/login.html.twig', [
            'last_username' => $this->authenticationUtils->getLastUsername(),
            'form' => $form->createView(),
            'error' => $this->authenticationUtils->getLastAuthenticationError(),
            'resetting_url' => $this->resettingUrl(),
        ]);
    }

    #[Route('/admin/logout', name: 'admin_logout')]
    public function logoutAction(): void
    {
        // Left empty intentionally because this will be handled by Symfony.
    }
}
