<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class TaskController extends AbstractController
{
    private const TASKS = [
        1 => [
            'id' => 1, 
            'title' => 'Symfonyのルーティングを学ぶ', 
            'description' => 'Attributesルーティングの書き方を理解する', 
            'done' => true
        ],
        2 => [
            'id' => 2, 
            'title' => 'Twigの継承を試す', 
            'description' => 'base.html.twigをextendsして各ページを作る', 
            'done' => false
        ],
        3 => [
            'id' => 3, 
            'title' => 'debug:routerで確認する', 
            'description' => '自分が書いたRouteとの対応関係を確認する', 
            'done' => false
        ],
    ];
    #[Route('/tasks', name: 'task_index')]
    public function index(): Response
    {
        return $this->render('task/index.html.twig', [
            'tasks' => self::TASKS, // 後でDoctrineから取得する形に置き換える
        ]);
    }

    #[Route('/tasks/new', name: 'task_new')]
    public function new(): Response
    {
        return $this->render('task/new.html.twig');
    }

    #[Route('/tasks/{id}', name: 'task_show', requirements: ['id' => '\d+'])]
    public function show(int $id): Response
    {
        if (!isset(self::TASKS[$id])) {
            throw $this->createNotFoundException(sprintf('Task #%d is not found.', $id));
        }

        return $this->render('task/show.html.twig', [
            'task' => self::TASKS[$id],
        ]);
    }
}
