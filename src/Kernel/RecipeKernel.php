<?php

namespace App\Kernel;

use App\Database\RecipeRepository;
use Framework\Http\RequestInterface;
use Framework\Http\ResponseInterface;
use Framework\Kernel\AbstractKernel;
use Framework\Templating\TemplateEngineInterface;

class RecipeKernel extends AbstractKernel
{
    public function __construct(
        TemplateEngineInterface $templateEngine,
        private RecipeRepository $recipeRepository
    ) {
        parent::__construct($templateEngine);
    }

    public function handle(RequestInterface $request): ResponseInterface
    {
        $recipes = $this->recipeRepository->findAll();

        return $this->renderPage('recipe.php', [
            'title' => 'Receptenoverzicht',
            'recipes' => $recipes,
        ], 'Recepten');
    }
}