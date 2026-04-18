<?php

namespace App\Kernel;

use App\Database\UserRepository;
use PDOException;
use Framework\Http\RequestInterface;
use Framework\Http\ResponseInterface;
use Framework\Kernel\AbstractKernel;
use Framework\Templating\TemplateEngineInterface;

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

        if ($request->getMethod() === 'POST') {
            $post = $request->getParsedBody() ?? [];
            $username = trim($post['username'] ?? '');
            $password = $post['password'] ?? '';

            if ($username !== '' && $password !== '') {
                try {
                    $this->userRepository->create($username, $password);
                    $message = 'Gebruiker geregistreerd.';
                } catch (PDOException) {
                    $message = 'Deze gebruikersnaam bestaat al.';
                }
            } else {
                $message = 'Vul gebruikersnaam en wachtwoord in.';
            }
        }

        return $this->renderPage('register.php', [
            'title' => 'Registreren',
            'message' => $message,
        ], 'Registreren');
    }
}