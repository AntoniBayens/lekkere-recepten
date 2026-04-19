<?php

namespace App\Kernel;

use App\Database\RecipeRepository;
use Framework\AccessControl\AuthorizationInterface;
use Framework\Http\RequestInterface;
use Framework\Http\ResponseInterface;
use Framework\Kernel\AbstractKernel;
use Framework\Templating\TemplateEngineInterface;

// controller voor het bewerken van een recept
class EditRecipeKernel extends AbstractKernel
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
        // gebruiker ophalen en controleren of hij mag bewerken
        $user = $request->getAttribute('user');
        $this->authorization->denyUnlessGranted($user, 'RECIPE_EDIT');

        // id uit de URL halen
        $id = (int) $request->getAttribute('id');

        // bestaand recept ophalen
        $recipe = $this->recipeRepository->get($id);

        $message = '';

        // formulier verwerken
        if ($request->getMethod() === 'POST') {
            $post = $request->getParsedBody() ?? [];

            $title = trim($post['title'] ?? '');
            $description = trim($post['description'] ?? '');

            // checken of alles is ingevuld
            if ($title !== '' && $description !== '') {
                $recipe->title = $title;
                $recipe->description = $description;

                $this->recipeRepository->save($recipe);
                $message = 'Recept aangepast.';
            } else {
                $message = 'Vul zowel een titel als een beschrijving in.';
            }
        }

        // pagina renderen
        return $this->renderPage(
            'edit.php',
            [
                'title' => 'Recept bewerken',
                'recipe' => $recipe,
                'message' => $message,
            ],
            'Recept bewerken'
        );
    }
}