<?php

namespace App\Controller;

use App\Service\RecipeService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Asset\Packages;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

class RecipeApiController extends AbstractController
{
    #[Route('/api/recipes', name: 'api_recipes', methods: ['GET'])]
    public function index(
        Request $request,
        RecipeService $recipeService,
        Packages $assets
    ): JsonResponse {
        $categoryId = $request->query->getInt('category');

        if ($categoryId > 0) {
            $recipes = $recipeService->getByCategory($categoryId);
        } else {
            $recipes = $recipeService->getAll();
        }

        $data = [];

        foreach ($recipes as $recipe) {
            $data[] = [
                'id' => $recipe->getId(),
                'title' => $recipe->getTitle(),
                'description' => $recipe->getDescription(),
                'category' => $recipe->getCategory()->getName(),
                'author' => $recipe->getAuthor()->getName(),
                'image' => $recipe->getImage()
                    ? $assets->getUrl('uploads/recipes/' . $recipe->getImage())
                    : null,
            ];
        }

        return $this->json($data);
    }
}