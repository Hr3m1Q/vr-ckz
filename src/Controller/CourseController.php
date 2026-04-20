<?php

declare(strict_types=1);

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class CourseController extends AbstractController
{
    #[Route('/courses', name: 'app_courses')]
    public function index(): Response
    {
        return $this->render('course/index.html.twig', [
            'courses' => $this->getCourses(),
        ]);
    }

    #[Route('/courses/{slug}', name: 'app_course_show')]
    public function show(string $slug): Response
    {
        return $this->render('course/show.html.twig', [
            'slug' => $slug,
        ]);
    }

    /**
     * @return list<array{slug: string, title: string, tone: string}>
     */
    private function getCourses(): array
    {
        return [
            ['slug' => 'mechanik', 'title' => 'Kurs mechanik', 'tone' => 'steel'],
            ['slug' => 'elektryk', 'title' => 'Kurs elektryk', 'tone' => 'energy'],
            ['slug' => 'elektronik', 'title' => 'Kurs elektronik', 'tone' => 'circuit'],
            ['slug' => 'mechatronik', 'title' => 'Kurs mechatronik', 'tone' => 'hybrid'],
            ['slug' => 'spawacz', 'title' => 'Kurs spawacz', 'tone' => 'weld'],
            ['slug' => 'cnc', 'title' => 'Kurs operator CNC', 'tone' => 'precision'],
        ];
    }
}
