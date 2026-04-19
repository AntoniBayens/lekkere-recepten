<?php

namespace App\Kernel;

use App\Database\RecipeRepository;
use Framework\AccessControl\AuthorizationInterface;
use Framework\Http\RequestInterface;
use Framework\Http\ResponseInterface;
use Framework\Kernel\AbstractKernel;
use Framework\Templating\TemplateEngineInterface;

// kernel voor recept bewerken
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
        // check of gebruiker dit mag
        $user = $request->getAttribute('user');
        $this->authorization->denyUnlessGranted($user, 'RECIPE_EDIT');

        // id ophalen
        $id = (int) $request->getAttribute('id');

        // recept ophalen
        $recipe = $this->recipeRepository->get($id);

        $message = '';

        // formulier verwerken
        if ($request->getMethod() === 'POST') {
            $post = $request->getParsedBody() ?? [];

            $title = trim($post['title'] ?? '');
            $description = trim($post['description'] ?? '');

            if ($title !== '' && $description !== '') {
                $recipe->title = $title;
                $recipe->description = $description;

                $this->recipeRepository->save($recipe);
                $message = 'Recept aangepast.';
            } else {
                $message = 'Vul titel en beschrijving in.';
            }
        }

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