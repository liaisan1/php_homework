<?php

namespace App\Controller;

use App\Entity\Recipe;
use App\Entity\User;
use App\Form\RecipeType;
use App\Service\RecipeService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class RecipeController extends AbstractController
{
    #[Route('/', name: 'recipe_index', methods: ['GET'])]
    public function index(RecipeService $recipeService): Response
    {
        $recipes = $recipeService->getAll();
        $categories = $recipeService->getCategories();

        return $this->render('recipe/index.html.twig', [
            'recipes' => $recipes,
            'categories' => $categories,
        ]);
    }

    #[Route('/recipe/new', name: 'recipe_new', methods: ['GET', 'POST'])]
    public function new(
        Request $request,
        RecipeService $recipeService
    ): Response {
        $user = $this->getUser();

        if (!$user instanceof User) {
            throw $this->createAccessDeniedException();
        }

        $recipe = new Recipe();

        $form = $this->createForm(RecipeType::class, $recipe);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $imageFile = $form->get('imageFile')->getData();

            $recipeService->setAuthor($recipe, $user);
            $recipeService->save($recipe, $imageFile);

            return $this->redirectToRoute('recipe_index');
        }

        return $this->render('recipe/new.html.twig', [
            'form' => $form->createView(),
        ]);
    }

    #[Route(
        '/recipe/{id}/edit',
        name: 'recipe_edit',
        requirements: ['id' => '\d+'],
        methods: ['GET', 'POST']
    )]
    public function edit(
        int $id,
        Request $request,
        RecipeService $recipeService
    ): Response {
        $recipe = $recipeService->getById($id);

        if ($recipe === null) {
            throw $this->createNotFoundException('Рецепт не найден');
        }

        $user = $this->getUser();

        if (
            !$user instanceof User ||
            !$recipeService->isAuthor($recipe, $user)
        ) {
            throw $this->createAccessDeniedException(
                'Нельзя редактировать чужой рецепт'
            );
        }

        $form = $this->createForm(RecipeType::class, $recipe);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $imageFile = $form->get('imageFile')->getData();

            $recipeService->save($recipe, $imageFile);

            return $this->redirectToRoute('recipe_show', [
                'id' => $recipe->getId(),
            ]);
        }

        return $this->render('recipe/edit.html.twig', [
            'form' => $form->createView(),
            'recipe' => $recipe,
        ]);
    }

    #[Route(
        '/recipe/{id}/delete',
        name: 'recipe_delete',
        requirements: ['id' => '\d+'],
        methods: ['POST']
    )]
    public function delete(
        int $id,
        Request $request,
        RecipeService $recipeService
    ): Response {
        $recipe = $recipeService->getById($id);

        if ($recipe === null) {
            throw $this->createNotFoundException('Рецепт не найден');
        }

        $user = $this->getUser();

        if (
            !$user instanceof User ||
            !$recipeService->isAuthor($recipe, $user)
        ) {
            throw $this->createAccessDeniedException(
                'Нельзя удалять чужой рецепт'
            );
        }

        if (!$this->isCsrfTokenValid(
            'delete_recipe_' . $recipe->getId(),
            $request->request->getString('_token')
        )) {
            throw $this->createAccessDeniedException('Неверный токен');
        }

        $recipeService->delete($recipe);

        return $this->redirectToRoute('recipe_index');
    }

    #[Route(
        '/recipe/{id}',
        name: 'recipe_show',
        requirements: ['id' => '\d+'],
        methods: ['GET']
    )]
    public function show(
        int $id,
        RecipeService $recipeService
    ): Response {
        $recipe = $recipeService->getById($id);

        if ($recipe === null) {
            throw $this->createNotFoundException('Рецепт не найден');
        }

        return $this->render('recipe/show.html.twig', [
            'recipe' => $recipe,
        ]);
    }
}