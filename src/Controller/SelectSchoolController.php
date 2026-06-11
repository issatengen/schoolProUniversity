<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class SelectSchoolController extends AbstractController
{
    #[Route('/select/school', name: 'app_select_school')]
    public function index(): Response
    {
        return $this->render('select_school/index.html.twig', [
            'controller_name' => 'SelectSchoolController',
        ]);
    }
}
