<?php

namespace App\Kernel;

use App\Database\RecipeRepository;
use App\Model\Recipe;
use Framework\AccessControl\AuthorizationInterface;
use Framework\Http\RequestInterface;
use Framework\Http\ResponseInterface;
use Framework\Kernel\AbstractKernel;
use Framework\Templating\TemplateEngineInterface;

// controller voor de pagina waar nieuwe recepten kunnen worden toegevoegd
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
        // gebruiker ophalen
        $user = $request->getAttribute('user');

        // check of gebruiker rechten heeft
        $this->authorization->denyUnlessGranted($user, 'RECIPE_CREATE');

        $message = '';

        // formulier verwerken
        if ($request->getMethod() === 'POST') {
            $post = $request->getParsedBody() ?? [];

            $title = trim($post['title'] ?? '');
            $description = trim($post['description'] ?? '');

            $image = $_FILES['image'] ?? null;

            // controleren of alles is ingevuld
            if ($title !== '' && $description !== '' && $image && $image['error'] === 0) {
                $extension = pathinfo($image['name'], PATHINFO_EXTENSION);
                $fileName = uniqid('recipe_', true) . '.' . $extension;

                $uploadDir = __DIR__ . '/../../public/uploads/';
                $targetPath = $uploadDir . $fileName;

                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0777, true);
                }

                if (move_uploaded_file($image['tmp_name'], $targetPath)) {
                    $recipe = new Recipe(null, $title, $description, $fileName);
                    $this->recipeRepository->save($recipe);

                    $message = 'Recept succesvol opgeslagen.';
                } else {
                    $message = 'Afbeelding uploaden is mislukt.';
                }
            } else {
                $message = 'Vul titel, beschrijving en een afbeelding in.';
            }
        }

        // pagina renderen
        return $this->renderPage(
            'create.php',
            [
                'title' => 'Nieuw recept toevoegen',
                'message' => $message,
            ],
            'Recept toevoegen'
        );
    }
}