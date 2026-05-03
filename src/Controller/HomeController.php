<?php

namespace App\Controller;

use App\Repository\TodoRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class HomeController extends AbstractController
{
    #[Route('/home', name: 'app_home')]
    public function index(Request $request, TodoRepository $todoRepository): Response
    {
        $search = trim((string) $request->query->get('q', ''));

        $qb = $todoRepository->createQueryBuilder('t')
            ->leftJoin('t.user', 'u')
            ->addSelect('u')
            ->orderBy('t.id', 'DESC');

        if ('' !== $search) {
            $qb
                ->andWhere('LOWER(t.title) LIKE :search OR LOWER(t.description) LIKE :search')
                ->setParameter('search', '%'.mb_strtolower($search).'%');
        }

        $todos = $qb
            ->setMaxResults(50)
            ->getQuery()
            ->getResult();

        if ($this->getUser()) {
            $this->addFlash(
                'success',
                'You are logged in as '.$this->getUser()->getUserIdentifier()
            );
        }

        return $this->render('home/index.html.twig', [
            'todos' => $todos,
            'search' => $search,
        ]);
    }
}
