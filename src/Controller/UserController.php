<?php

namespace App\Controller;

use App\Entity\User;
use App\Form\UserForm;
use App\Repository\UserRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\DependencyInjection\Attribute\Autowire;

#[Route('/user')]
final class UserController extends AbstractController
{

    #[Route(name: 'app_user_index', methods: ['GET'])]
    public function index(UserRepository $userRepository): Response
    {
        if ($this->getUser() == null) {
            return $this->redirectToRoute('app_login');
        }
        // Determine current user's roles in a safe way. The User entity exposes getRoles()
        $currentUser = $this->getUser();
        $roles = [];
        if (method_exists($currentUser, 'getRoles')) {
            $roles = $currentUser->getRoles();
        }

        // Accept both raw codes (e.g. 'ADMIN') or Symfony-style (e.g. 'ROLE_ADMIN')
        $allowed = ['ADMIN', 'SUPERADMIN', 'ROLE_ADMIN', 'ROLE_SUPERADMIN'];
        $hasAccess = (bool)array_intersect($roles, $allowed);
        if (!$hasAccess) {
            $this->addFlash('error', 'You do not have permission to access this page.');
            return $this->redirectToRoute('app_dashboard');
        }
        $userSchool = $this->getUser()->getSchool()->first();
        if (!$userSchool) {
            return $this->render('user/index.html.twig', [
                'users' => [], // No school? No users to show.
            ]);
        }

        // 3. Use the custom repository method
        return $this->render('user/index.html.twig', [
            'users' => $userRepository->findBySchool($userSchool)
        ]);
    }

    public function allUserOrderedBySchool(UserRepository $userRepository): Response
    {
        $allowed = 'SUPERADMIN';
        $roles = $this->getUser()->getRoles();
        if (!in_array($allowed, $roles)) {
            $this->addFlash('error', 'You do not have permission to access this page.');
            return $this->redirectToRoute('/');
        }
        $users = $userRepository->findBy([], ['school' => 'ASC']);

        return $this->render('user/index.html.twig', [
            'users' => $users,
        ]);
    }

    #[Route('/new', name: 'app_user_new', methods: ['GET', 'POST'])]
    public function new(
        Request $request, 
        EntityManagerInterface $entityManager,
        #[Autowire('img/users')] string $location,
        // include password during create

        ): Response
    {
        $user = new User();
        $form = $this->createForm(UserForm::class, $user, ['is_edit' => true]);
        $form->handleRequest($request);

        $picture = $form->get('picture')->getData();
        if($picture){
            $newPicture = uniqid('pic_lgx_', true) .'.'. $picture->guessExtension();
            $picture->move($location, $newPicture);
            $user->setPicture($newPicture);
        }

        if ($form->isSubmitted() && $form->isValid()) {
            $password = $user->getUserName(). '0000';
            $user->setPassword(password_hash($password, PASSWORD_DEFAULT));
            $entityManager->persist($user);
            if ($entityManager->flush() === null) {
                $this->addFlash('success', 'The user has been created successfully.');

                return $this->redirectToRoute('app_user_index', [], Response::HTTP_SEE_OTHER);

            } else {
                $this->addFlash('error', 'There was an error creating the user. Please try again.');
                return $this->redirectToRoute('app_user_new', [], Response::HTTP_SEE_OTHER);
            }

        }

        return $this->render('user/new.html.twig', [
            'user' => $user,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_user_show', methods: ['GET'])]
    public function show(User $user): Response
    {
        return $this->render('user/show.html.twig', [
            'user' => $user,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_user_edit', methods: ['GET', 'POST'])]
    public function edit(
        Request $request, 
        User $user, 
        EntityManagerInterface $entityManager,
        #[Autowire('img/users')] string $location,
        ): Response
    {
        $form = $this->createForm(UserForm::class, $user, ['is_edit' => true]);
        $form->handleRequest($request);

        $picture = $form->get('picture')->getData();
        if($picture){
            $oldPicture = $user->getPicture();
            if($oldPicture){
                $oldPath = $location . '/' . $oldPicture;
                if(file_exists($oldPath)){
                    unlink($oldPath);
                }
            }
            $newPicture = uniqid('pic_lgx_', true) .'.'. $picture->guessExtension();
            $picture->move($location, $newPicture);
            $user->setPicture($newPicture);
        }

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();
            if ($entityManager->flush() === null) {
                $this->addFlash('success', 'The user has been updated successfully.');
            } else {
                $this->addFlash('error', 'There was an error updating the user. Please try again.');
                return $this->redirectToRoute('app_user_edit', ['id' => $user->getId()], Response::HTTP_SEE_OTHER);
            }

            return $this->redirectToRoute('app_user_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('user/edit.html.twig', [
            'user' => $user,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_user_delete', methods: ['POST'])]
    public function delete(Request $request, User $user, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete' . $user->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($user);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_user_index', [], Response::HTTP_SEE_OTHER);
    }
    #[Route('/{id}/change-password', name: 'app_user_change_password', methods: ['GET', 'POST'])]
    public function updatePassword(Request $request, User $user, EntityManagerInterface $entityManager): Response
    {
        // Récupération correcte des données POST
        $oldPassword = $request->request->get('oldPassword');
        $newPassword = $request->request->get('newPassword');
        $confirmPassword = $request->request->get('confirmPassword');

        // Vérification que les champs ne sont pas vides
        if (empty($oldPassword) || empty($newPassword) || empty($confirmPassword)) {
            $this->addFlash('error', 'All fields are required.');
            return $this->redirectToRoute('app_user_edit', ['id' => $user->getId()]);
        }

        // Vérification de l'ancien mot de passe
        $currentPassword = $user->getPassword();
        if (!password_verify($oldPassword, $currentPassword)) {
            $this->addFlash('error', 'Current password is incorrect.');
            return $this->redirectToRoute('app_user_show', ['id' => $user->getId()]);
        }

        // Vérification que les nouveaux mots de passe correspondent
        if ($newPassword !== $confirmPassword) {
            $this->addFlash('error', 'New password and confirmation do not match.');
            return $this->redirectToRoute('app_user_show', ['id' => $user->getId()]);
        }

        // Vérification que le nouveau mot de passe est différent de l'ancien
        if (password_verify($newPassword, $currentPassword)) {
            $this->addFlash('error', 'New password must be different from current password.');
            return $this->redirectToRoute('app_user_show', ['id' => $user->getId()]);
        }

        // Validation de la force du mot de passe (optionnel)
        if (strlen($newPassword) < 8) {
            $this->addFlash('error', 'New password must be at least 8 characters long.');
            return $this->redirectToRoute('app_user_show', ['id' => $user->getId()]);
        }

        // Mise à jour du mot de passe
        $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
        $user->setPassword($hashedPassword);
        
        try {
            $entityManager->flush();
            $this->addFlash('success', 'Password updated successfully.');
        } catch (\Exception $e) {
            $this->addFlash('error', 'An error occurred while updating the password.');
        }

        return $this->redirectToRoute('app_user_show', ['id' => $user->getId()]);
    }
    #[Route('/{id}/reset-password', name: 'app_user_reset_password', methods: ['POST'])]
    public function resetPassword(Request $request, User $user, EntityManagerInterface $entityManager): Response
    {        
        $thisUser = $this->getUser();
        $thisUserPassword = $thisUser->getPassword();
        $admin_pass = $request->request->get('admin_pass');
        if (!password_verify($admin_pass ,$thisUserPassword)) {
            $this->addFlash('error', 'Incorrect password');
            return $this->redirectToRoute('app_user_show', ['id' => $user->getId()]);
        }
        $newPassword = $user->getUserName() . '0000';
        $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
        $user->setPassword($hashedPassword);

        
        try {
            $entityManager->flush();
            $this->addFlash('success', 'Password reset successfully.');
        } catch (\Exception $e) {
            $this->addFlash('error', 'An error occurred while resetting the password.');
        }

        return $this->redirectToRoute('app_user_show', ['id' => $user->getId()]);
    }
}