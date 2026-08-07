<?php

namespace App\Controller;

use App\Entity\Permission;
use App\Form\PermissionForm;
use App\Repository\PermissionRepository;
use App\Repository\RoleRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpFoundation\StreamedResponse;

#[Route('/permission')]
final class PermissionController extends AbstractController
{
    #[Route(name: 'app_permission_index', methods: ['GET'])]
    public function index(PermissionRepository $permissionRepository, RoleRepository $roleRepository): Response
    {
        return $this->render('permission/index.html.twig', [
            'permissions' => $permissionRepository->findAll(),
            'roles' => $roleRepository->findAll(),
        ]);
    }

    #[Route('/new', name: 'app_permission_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $permission = new Permission();
        $form = $this->createForm(PermissionForm::class, $permission);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($permission);
            $entityManager->flush();

            return $this->redirectToRoute('app_permission_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('permission/new.html.twig', [
            'permission' => $permission,
            'form' => $form,
        ]);
    }#[Route('/Export', name: 'export_permissions', methods: ['GET'])]
    public function export(EntityManagerInterface $entityManager, RoleRepository $roleRepository): Response
    {
    
        // Export permissions to CSV
        $permissions = $entityManager->getRepository(Permission::class)->findAll();
        $response = new StreamedResponse(function() use ($permissions) {
            $handle = fopen('php://output', 'w+');
            fputcsv(
                $handle, 
                [
                    'ID', 
                    'Code', 
                    'Level', 
                    'Actions'
                ]
            );
            foreach ($permissions as $permission) {
                fputcsv($handle, [
                    $permission->getId(),
                    $permission->getCode(),
                    $permission->getLevel(),
                    $permission->getActions(),
                ]);
            }
            fclose($handle);
        });
        $response->headers->set('Content-Type', 'text/csv');
        $response->headers->set('Content-Disposition', 'attachment;filename="permissions.csv"');
        return $response;
    }

    #[Route('/import', name: 'import_permissions', methods: ['POST'])]
    public function import(Request $request, EntityManagerInterface $entityManager): Response
    {
        // 1. Récupérer le fichier depuis la requête HTTP
        $file = $request->files->get('csv_file');

        // Vérifier si un fichier a bien été soumis
        if (!$file) {
            $this->addFlash('error', 'Veuillez sélectionner un fichier CSV.');
            return $this->redirectToRoute('app_permission_index'); // Ajustez vers votre page d'accueil/index
        }

        // 2. Ouvrir le fichier en lecture
        if (($handle = fopen($file->getRealPath(), 'r')) !== false) {
            
            // Ignorer la première ligne si elle contient les entêtes (ID, Code, Label...)
            fgetcsv($handle, 1000, ',');

            // 3. Boucler sur chaque ligne du CSV
            while (($data = fgetcsv($handle, 1000, ',')) !== false) {
                // $data[0] = ID, $data[1] = Code, $data[2] = Label, $data[3] = Role, $data[4] = Actions
                
                $permission = new Permission();
                $permission->setCode($data[1]);
                $permission->setLevel($data[2]); 
                $permission->setActions($data[4]);

                $entityManager->persist($permission);
            }

            fclose($handle);
            
            // 4. Enregistrer le tout en base de données
            $entityManager->flush();
            $this->addFlash('success', 'Les permissions ont été importées avec succès !');
        } else {
            $this->addFlash('error', 'Impossible d\'ouvrir le fichier CSV.');
        }

        return $this->redirectToRoute('app_role_index');
    }

    #[Route('/{id}', name: 'app_permission_show', methods: ['GET'])]
    public function show(Permission $permission): Response
    {
        return $this->render('permission/show.html.twig', [
            'permission' => $permission,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_permission_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Permission $permission, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(PermissionForm::class, $permission);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('app_permission_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('permission/edit.html.twig', [
            'permission' => $permission,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_permission_delete', methods: ['POST'])]
    public function delete(Request $request, Permission $permission, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$permission->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($permission);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_permission_index', [], Response::HTTP_SEE_OTHER);
    }
}
