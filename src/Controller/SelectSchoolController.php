<?php

namespace App\Controller;

use App\Entity\School;
use App\Entity\SchoolYear;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

final class SelectSchoolController extends AbstractController
{
    #[Route('/', name: 'app_select_school')]
    public function index(Request $request, EntityManagerInterface $entityManager): Response
    {
        if ($this->getUser() == null) {
            return $this->redirectToRoute('app_login');
        }
        return $this->render('select_school/index.html.twig', [
            'schools' => $entityManager->getRepository(School::class)->findAll(),
        ]);
    }
    // src/Controller/SelectSchoolController.php

    #[Route('/set-school-context/{id}', name: 'app_set_school_context')]
    public function setSchoolContext(int $id, Request $request, EntityManagerInterface $em): Response
    {
        if(!$this->getUser()){
            return $this->redirectToRoute('app_login');
        }
        
        // Vérifier
        $school = $em->getRepository(School::class)->find($id);
        
        if (!$school) {
            $this->addFlash('error', 'Établissement non trouvé');
            return $this->redirectToRoute('app_select_school');
        }
        
        // Vérifier que l'utilisateur a bien accès à cette école
        $hasAccess = false;
        foreach ($this->getUser()->getUserSchoolAssignments() as $sr) {
            if ($sr->getSchool()->getId() === $school->getId()) {
                $hasAccess = true;
                break;
            }
        }
        
        if (!$hasAccess) {
            $this->addFlash('error', 'Vous n\'avez pas accès à cet établissement');
            return $this->redirectToRoute('app_select_school');
        }
        
        // Stocker l'école en session
        $request->getSession()->set('current_school_id', $school->getId());
        $request->getSession()->set('current_school_name', $school->getName());
        
        // Définir l'année scolaire par défaut si disponible
        $currentSchoolYear = $em->getRepository(SchoolYear::class)->findOneBy(
            // ['school' => $school],
            ['id' => 'DESC']
        );

        
        if ($currentSchoolYear) {
            $request->getSession()->set('current_school_year_id', $currentSchoolYear->getId());
        }

        
        $this->addFlash('success', 'Vous travaillez maintenant ');
        
        return $this->redirectToRoute('app_dashboard');
    }
}
