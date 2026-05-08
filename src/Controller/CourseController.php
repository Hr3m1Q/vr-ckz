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
     * @return list<array{slug: string, title: string, tone: string, image: string}>
     */
    private function getCourses(): array
    {
        return [
            [
                'slug' => 'technik-budowlanki',
                'title' => 'Technik budownictwa',
                'tone' => 'steel',
                'image' => 'prev/cegy_2.png',
            ],
            [
                'slug' => 'technik-mechanika',
                'title' => 'Technik mechanik',
                'tone' => 'precision',
                'image' => 'prev/logo_samochod.png',
            ],
            [
                'slug' => 'technik-elektryka',
                'title' => 'Technik elektryk',
                'tone' => 'energy',
                'image' => 'prev/piorun_logo.png',
            ],
        ];
    }
}
