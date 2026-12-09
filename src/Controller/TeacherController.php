<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class TeacherController extends AbstractController
{
    /**
     * @Route("/teacher/{name}", name="app_teacher_show")
     */
    public function showTeacher($name)
    {
        return $this->render('teacher/showTeacher.html.twig', [
            'name' => $name,
        ]);
    }
}