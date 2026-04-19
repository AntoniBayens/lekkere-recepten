<?php

namespace App\Kernel;

use App\Database\RecipeRepository;
use Framework\Http\RequestInterface;
use Framework\Http\ResponseInterface;
use Framework\Kernel\AbstractKernel;
use Framework\Templating\TemplateEngineInterface;

// controller voor de receptenpagina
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
        // alle recepten ophalen uit de database
        $recipes = $this->recipeRepository->findAll();

        // gebruiker ophalen uit het request
        $user = $request->getAttribute('user');

        // pagina renderen met recepten en gebruiker
        return $this->renderPage(
            'recipe.php',
            [
                'title' => 'Receptenoverzicht',
                'recipes' => $recipes,
                'user' => $user,
            ],
            'Recepten'
        );
    }
}