<?php

declare(strict_types=1);

namespace Controllers;

use App\Request;
use App\Response;
use App\View;
use Models\ContactRepository;

class HomeController
{
    public function __construct(
        private View $view,
        private ContactRepository $contacts
    ) {
    }

    public function index(Request $request, array $params = []): Response
    {
        $allContacts = $this->contacts->findAll();

        $html = $this->view->renderWithLayout('home/index', [
            'title' => 'Accueil - Carnet de contacts',
            'contactCount' => count($allContacts),
        ]);

        return new Response($html);
    }
}
