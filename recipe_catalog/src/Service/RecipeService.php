<?php

namespace App\Service;

use App\Entity\Category;
use App\Entity\Recipe;
use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Psr\Log\LoggerInterface;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\HttpFoundation\File\UploadedFile;

class RecipeService
{
    public function __construct(
        private EntityManagerInterface $entityManager,
        private LoggerInterface $logger,
        #[Autowire('%kernel.project_dir%')]
        private string $projectDir
    ) {
    }

    public function getAll(): array
    {
        return $this->entityManager
            ->getRepository(Recipe::class)
            ->findAll();
    }

    public function getById(int $id): ?Recipe
    {
        return $this->entityManager
            ->getRepository(Recipe::class)
            ->find($id);
    }

    public function getCategories(): array
    {
        return $this->entityManager
            ->getRepository(Category::class)
            ->findAll();
    }

    public function getByCategory(int $categoryId): array
    {
        return $this->entityManager
            ->getRepository(Recipe::class)
            ->findBy(['category' => $categoryId]);
    }

    public function save(
        Recipe $recipe,
        ?UploadedFile $imageFile = null
    ): void {
        $isNew = $recipe->getId() === null;

        if ($imageFile !== null) {
            $this->uploadImage($recipe, $imageFile);
        }

        $this->entityManager->persist($recipe);
        $this->entityManager->flush();

        $this->logger->info(
            $isNew ? 'Рецепт создан' : 'Рецепт отредактирован',
            [
                'id' => $recipe->getId(),
                'title' => $recipe->getTitle(),
            ]
        );
    }

    private function uploadImage(
        Recipe $recipe,
        UploadedFile $imageFile
    ): void {
        $directory = $this->projectDir . '/public/uploads/recipes';

        $extension = match ($imageFile->getMimeType()) {
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp',
            default => throw new \InvalidArgumentException(
                'Недопустимый формат изображения'
            ),
        };

        $fileName = bin2hex(random_bytes(16)) . '.' . $extension;

        $imageFile->move($directory, $fileName);

        $recipe->setImage($fileName);

        $this->logger->info('Фотография загружена', [
            'file' => $fileName,
        ]);
    }

    public function delete(Recipe $recipe): void
    {
        $id = $recipe->getId();
        $title = $recipe->getTitle();

        $this->entityManager->remove($recipe);
        $this->entityManager->flush();

        $this->logger->info('Рецепт удалён', [
            'id' => $id,
            'title' => $title,
        ]);
    }

    public function setAuthor(Recipe $recipe, User $user): void
    {
        $recipe->setAuthor($user);
    }

    public function isAuthor(Recipe $recipe, User $user): bool
    {
        return $recipe->getAuthor()->getId() === $user->getId();
    }
}