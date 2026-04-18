<?php

namespace App\Kernel;

use App\Database\RecipeRepository;
use App\Model\Recipe;
use Framework\AccessControl\AuthorizationInterface;
use Framework\AccessControl\UserInterface;
use Framework\Http\RequestInterface;
use Framework\Http\ResponseInterface;
use Framework\Kernel\AbstractKernel;
use Framework\Templating\TemplateEngineInterface;

class CreateRecipeKernel extends AbstractKernel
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
        /** @var UserInterface $user */
        $user = $request->getAttribute('user');
        $this->authorization->denyUnlessGranted($user, 'RECIPE_CREATE');

        $message = '';

        if ($request->getMethod() === 'POST') {
            $post = $request->getParsedBody() ?? [];
            $title = trim($post['title'] ?? '');
            $description = trim($post['description'] ?? '');

            if ($title !== '' && $description !== '') {
                $recipe = new Recipe(null, $title, $description);
                $this->recipeRepository->save($recipe);
                $message = 'Recept succesvol opgeslagen.';
            } else {
                $message = 'Vul zowel een titel als een beschrijving in.';
            }
        }

        return $this->renderPage('create.php', [
            'title' => 'Nieuw recept toevoegen',
            'message' => $message,
        ], 'Recept toevoegen');
    }
}