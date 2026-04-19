<?php

namespace App\Kernel;

use App\Database\RecipeRepository;
use Framework\AccessControl\AuthorizationInterface;
use Framework\Http\RequestInterface;
use Framework\Http\Response;
use Framework\Http\ResponseInterface;
use Framework\Kernel\AbstractKernel;
use Framework\Templating\TemplateEngineInterface;

// controller voor het verwijderen van een recept
class DeleteRecipeKernel extends AbstractKernel
{
    public function __construct(
        TemplateEngineInterface $templateEngine,
        private RecipeRepository $recipeRepository,
        private AuthorizationInterface $authorization
    ) {
        parent::__construct($templateEngine);
    }

    public function handle(RequestInterface $request): ResponseInterface
    {
        // gebruiker ophalen en checken of hij mag verwijderen
        $user = $request->getAttribute('user');
        $this->authorization->denyUnlessGranted($user, 'RECIPE_DELETE');

        // id uit de URL halen
        $id = (int) $request->getAttribute('id');

        // recept ophalen en verwijderen
        $recipe = $this->recipeRepository->get($id);
        $this->recipeRepository->remove($recipe);

        // na verwijderen terugsturen naar receptenpagina
        return (new Response())
            ->withStatusCode(302)
            ->withHeader('Location', '/recipe');
    }
}