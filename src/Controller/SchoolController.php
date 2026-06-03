<?php

namespace App\Controller;

use App\Entity\School;
use App\Form\SchoolForm;
use App\Repository\SchoolRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\DependencyInjection\Attribute\Autowire;

#[Route('/schools')] 
final class SchoolController extends AbstractController
{
    #[Route(name: 'app_school_index', methods: ['GET'])]
    public function index(SchoolRepository $schoolRepository): Response
    {
        return $this->render('school/index.html.twig', [
            'schools' => $schoolRepository->findAll(),
        ]);
    }

    #[Route('/new', name: 'app_school_new', methods: ['GET', 'POST'])]
    public function new(
        Request $request, 
        EntityManagerInterface $entityManager,
        #[Autowire('img/schools')] string $location
        ): Response
    {
        $school = new School();
        $form = $this->createForm(SchoolForm::class, $school);
        $form->handleRequest($request);

        $image = $form->get('logo')->getData();
        if ($image) {
            $newFilename = uniqid() . '.' . $image->guessExtension();
            $image->move($location, $newFilename);
            $school->setLogo($newFilename);
        }

        $stamp = $form->get('stamp')->getData();
        if ($stamp) {
            $newFilename = uniqid() . '.' . $stamp->guessExtension();
            $stamp->move($location, $newFilename);
            $school->setStamp($newFilename);
        }


        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($school);
            $entityManager->flush();

            return $this->redirectToRoute('app_school_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('school/new.html.twig', [
            'school' => $school,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_school_show', methods: ['GET'])]
    public function show(School $school): Response
    {
        return $this->render('school/show.html.twig', [
            'school' => $school,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_school_edit', methods: ['GET', 'POST'])]
    public function edit(
        Request $request,
        School $school,
        EntityManagerInterface $entityManager,
        #[Autowire('img/schools')] string $location
        ): Response
    {
        $form = $this->createForm(SchoolForm::class, $school);
        $form->handleRequest($request);

        $image = $form->get('logo')->getData();
        if($image){
            $oldLogo = $school->getLogo();
            if($oldLogo){
                $oldPath = $location .'/'. $oldLogo;
                if(file_exists($oldPath)){
                    unlink($oldPath);
                }
            }
            $newImage = uniqid('logo_lgx_', true) . '.' . $image->guessExtension();
            $image->move($location, $newImage);
            $school->setLogo($newImage);
        }

        $stamp = $form->get('stamp')->getData();
        if ($stamp) {
            $oldStamp = $school->getStamp();
            if($oldStamp){
                $oldStampPath = $location . '/' . $oldStamp;
                if(file_exists($oldStampPath)){
                    unlink($oldStampPath);
                }
            }
            $newFilename = uniqid() . '.' . $stamp->guessExtension();
            $stamp->move($location, $newFilename);
            $school->setStamp($newFilename);
        }

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('app_school_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('school/edit.html.twig', [
            'school' => $school,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_school_delete', methods: ['POST'])]
    public function delete(Request $request, School $school, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete' . $school->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($school);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_school_index', [], Response::HTTP_SEE_OTHER);
    }
}
