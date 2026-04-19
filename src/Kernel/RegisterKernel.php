<?php

namespace App\Kernel;

use App\Database\UserRepository;
use PDOException;
use Framework\Http\RequestInterface;
use Framework\Http\ResponseInterface;
use Framework\Kernel\AbstractKernel;
use Framework\Templating\TemplateEngineInterface;

// controller voor registreren van nieuwe gebruikers
class RegisterKernel extends AbstractKernel
{
    public function __construct(
        TemplateEngineInterface $templateEngine,
        private UserRepository $userRepository
    ) {
        parent::__construct($templateEngine);
    }

    public function handle(RequestInterface $request): ResponseInterface
    {
        $message = '';

        // formulier verwerken
        if ($request->getMethod() === 'POST') {
            $post = $request->getParsedBody() ?? [];

            $username = trim($post['username'] ?? '');
            $password = $post['password'] ?? '';

            // controleren of alles is ingevuld
            if ($username !== '' && $password !== '') {
                try {
                    // gebruiker opslaan in de database
                    $this->userRepository->create($username, $password);
                    $message = 'Gebruiker geregistreerd.';
                } catch (PDOException) {
                    // fout als gebruikersnaam al bestaat
                    $message = 'Deze gebruikersnaam bestaat al.';
                }
            } else {
                $message = 'Vul gebruikersnaam en wachtwoord in.';
            }
        }

        // pagina renderen
        return $this->renderPage(
            'register.php',
            [
                'title' => 'Registreren',
                'message' => $message,
            ],
            'Registreren'
        );
    }
}