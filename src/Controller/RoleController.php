<?php

namespace App\Controller;

use App\Entity\Role;
use App\Form\RoleForm;
use App\Repository\RoleRepository;
use App\Entity\Permission;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Symfony\Component\HttpFoundation\StreamedResponse;

#[Route('/role')]
final class RoleController extends AbstractController
{

    #[Route(name: 'app_role_index', methods: ['GET'])]
    public function index(RoleRepository $roleRepository): Response
    {
        if ($this->getUser() == null) {
            return $this->redirectToRoute('app_login');
        }
        return $this->render('role/index.html.twig', [
            'roles' => $roleRepository->findAll(),
        ]);
    }

    #[Route('/new', name: 'app_role_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        if ($this->getUser() == null) {
            return $this->redirectToRoute('app_login');
        }
        $role = new Role();
        $form = $this->createForm(RoleForm::class, $role);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($role);
            $entityManager->flush();
            $this->addFlash('success', 'The role has been created successfully.');

            return $this->redirectToRoute('app_role_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('role/new.html.twig', [
            'role' => $role,
            'form' => $form,
        ]);
    }

    #[Route('/Export', name: 'export_roles', methods: ['GET'])]
    public function export(EntityManagerInterface $entityManager, RoleRepository $roleRepository): Response
    {
        $roles = $roleRepository->findAll();    

        // Implement export logic here, for example, generating a CSV or Excel file with the roles data.
        $response = new StreamedResponse(function() use ($roles) {
            $fp = fopen('php://output', 'w');
            fputcsv($fp, ['ID', 'Code', 'Label', 'Description']);
            foreach ($roles as $role) {
                fputcsv(
                    $fp, 
                    [
                        $role->getId(), 
                        $role->getRoleCode(), 
                        $role->getRoleLabel(), 
                        $role->getRoleDescription()
                    ]
                );
            }
            fclose($fp);
        });
        $response->headers->set('Content-Type', 'text/csv');
        $response->headers->set('Content-Disposition', 'attachment;filename="roles.csv"');
        return $response;
    }

    #[Route('/import', name: 'import_roles', methods: ['POST'])]
    public function import(Request $request, EntityManagerInterface $entityManager): Response
    {
        // 1. Récupérer le fichier depuis la requête HTTP
        $file = $request->files->get('csv_file');

        // Vérifier si un fichier a bien été soumis
        if (!$file) {
            $this->addFlash('error', 'Veuillez sélectionner un fichier CSV.');
            return $this->redirectToRoute('app_permission_index');
        }

        // 2. Ouvrir le fichier en lecture
        if (($handle = fopen($file->getRealPath(), 'r')) !== false) {
            
            // Ignorer la première ligne si elle contient les entêtes (ID, Code, Label...)
            fgetcsv($handle, 1000, ',');

            // 3. Boucler sur chaque ligne du CSV
            while (($data = fgetcsv($handle, 1000, ',')) !== false) {
                // $data[0] = ID, $data[1] = Code, $data[2] = Label, $data[3] = Role, $data[4] = Actions
                
                $role = new Role();
                $role->setRoleCode($data[1]);
                $role->setRoleLabel($data[2]); // Votre propriété "Lavel"
                $role->setRoleDescription($data[3]);

                $entityManager->persist($role);
            }

            fclose($handle);
            
            // 4. Enregistrer le tout en base de données
            $entityManager->flush();
            $this->addFlash('success', 'Les roles ont été importées avec succès !');
        } else {
            $this->addFlash('error', 'Impossible d\'ouvrir le fichier CSV.');
        }

        return $this->redirectToRoute('app_permission_index');
    }


    #[Route('/{id}', name: 'app_role_show', methods: ['GET'])]
    public function show(Role $role): Response
    {
        if ($this->getUser() == null) {
            return $this->redirectToRoute('app_login');
        }
        return $this->render('role/show.html.twig', [
            'role' => $role,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_role_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Role $role, EntityManagerInterface $entityManager): Response
    {
        if ($this->getUser() == null) {
            return $this->redirectToRoute('app_login');
        }
        $form = $this->createForm(RoleForm::class, $role);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();
            $this->addFlash('success', 'The role has been updated successfully.');

            return $this->redirectToRoute('app_role_index', [], Response::HTTP_SEE_OTHER);
        } else {
            $this->addFlash('error', 'There was an error updating the role. Please try again.');
        }

        return $this->render('role/edit.html.twig', [
            'role' => $role,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_role_delete', methods: ['POST'])]
    public function delete(Request $request, Role $role, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete' . $role->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($role);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_role_index', [], Response::HTTP_SEE_OTHER);
    }
}
