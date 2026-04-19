<?php

namespace App\Kernel;

use App\Database\RecipeRepository;
use App\Model\Recipe;
use Framework\AccessControl\AuthorizationInterface;
use Framework\Http\RequestInterface;
use Framework\Http\ResponseInterface;
use Framework\Http\UploadedFileInterface;
use Framework\Kernel\AbstractKernel;
use Framework\Templating\TemplateEngineInterface;

// kernel voor recepten toevoegen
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
        // checken of de gebruiker het mag
        $user = $request->getAttribute('user');
        $this->authorization->denyUnlessGranted($user, 'RECIPE_CREATE');

        $message = '';

        // het formulier verwerken
        if ($request->getMethod() === 'POST') {
            $post = $request->getParsedBody() ?? [];

            $title = trim($post['title'] ?? '');
            $description = trim($post['description'] ?? '');

            $uploadedFiles = $request->getUploadedFiles();
            $image = $uploadedFiles['image'] ?? null;

            if (
                $title !== ''
                && $description !== ''
                && $image instanceof UploadedFileInterface
                && $image->getError() === UPLOAD_ERR_OK
            ) {
                $originalName = $image->getClientFilename() ?? 'upload';
                $extension = pathinfo($originalName, PATHINFO_EXTENSION);
                $fileName = uniqid('recipe_', true) . ($extension ? '.' . $extension : '');

                $uploadDir = __DIR__ . '/../../public/uploads';
                $targetPath = $uploadDir . '/' . $fileName;

                try {
                    // afbeelding opslaan
                    $image->moveTo($targetPath);

                    // recept opslaan
                    $recipe = new Recipe(null, $title, $description, $fileName);
                    $this->recipeRepository->save($recipe);

                    $message = 'Recept succesvol opgeslagen.';
                } catch (\RuntimeException|\InvalidArgumentException) {
                    $message = 'Afbeelding uploaden is mislukt.';
                }
            } else {
                $message = 'Vul titel, beschrijving en een afbeelding in.';
            }
        }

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