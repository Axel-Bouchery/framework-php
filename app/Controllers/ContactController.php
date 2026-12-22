<?php

declare(strict_types=1);

namespace Controllers;

use App\Request;
use App\Response;
use App\View;
use Models\ContactRepository;

class ContactController
{
    public function __construct(
        private View $view,
        private ContactRepository $contacts
    ) {
    }

    public function index(Request $request, array $params = []): Response
    {
        $html = $this->view->renderWithLayout('contacts/index', [
            'title' => 'Liste des contacts',
            'contacts' => $this->contacts->findAll(),
        ]);

        return new Response($html);
    }

    public function create(Request $request, array $params = []): Response
    {
        $html = $this->view->renderWithLayout('contacts/create', [
            'title' => 'Ajouter un contact',
            'errors' => [],
            'old' => [
                'name' => '',
                'email' => '',
                'phone' => '',
                'role' => '',
            ],
        ]);

        return new Response($html);
    }

    public function store(Request $request, array $params = []): Response
    {
        $data = [
            'name' => (string) $request->input('name', ''),
            'email' => (string) $request->input('email', ''),
            'phone' => (string) $request->input('phone', ''),
            'role' => (string) $request->input('role', ''),
        ];

        $errors = $this->contacts->validate($data);

        if ($errors !== []) {
            $html = $this->view->renderWithLayout('contacts/create', [
                'title' => 'Ajouter un contact',
                'errors' => $errors,
                'old' => $data,
            ]);

            return new Response($html, 422);
        }

        $created = $this->contacts->create($data);

        return Response::redirect('/contacts/' . $created['id']);
    }

    public function show(Request $request, array $params = []): Response
    {
        $id = isset($params['id']) && ctype_digit($params['id']) ? (int) $params['id'] : 0;
        $contact = $id > 0 ? $this->contacts->findById($id) : null;

        if ($contact === null) {
            return new Response('404 Contact introuvable', 404);
        }

        $html = $this->view->renderWithLayout('contacts/show', [
            'title' => $contact['name'],
            'contact' => $contact,
        ]);

        return new Response($html);
    }

    public function delete(Request $request, array $params = []): Response
    {
        $id = isset($params['id']) && ctype_digit($params['id']) ? (int) $params['id'] : 0;

        if ($id <= 0 || !$this->contacts->delete($id)) {
            return new Response('404 Contact introuvable', 404);
        }

        return Response::redirect('/contacts');
    }
}
