<?php

namespace SimpleFramework\Controller;

use SimpleFramework\Http\Request;
use SimpleFramework\Http\Response;
use SimpleFramework\Repository\UserRepository;

class UserController
{
    public function __construct(
        private UserRepository $userRepository
    ) {}

    public function show(Request $request, array $params): Response
    {
        $userId = $params['id'] ?? null;

        if (!$userId) {
            return new Response('User ID required', 400);
        }

        $user = $this->userRepository->find($userId);

        if (!$user) {
            return new Response('User not found', 404);
        }

        $content = "User: {$user['name']} ({$user['email']})";
        return new Response($content, 200);
    }

    public function list(Request $request, array $params): Response
    {
        $users = $this->userRepository->findAll();

        $content = "Users:\n";
        foreach ($users as $user) {
            $content .= "- {$user['name']} ({$user['email']})\n";
        }

        return new Response($content, 200);
    }
}

