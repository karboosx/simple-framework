<?php

namespace SimpleFramework\Controller;

use SimpleFramework\Http\Request;
use SimpleFramework\Http\Response;
use SimpleFramework\Repository\PostRepository;

class PostController
{
    public function __construct(
        private PostRepository $postRepository
    ) {}

    public function show(Request $request, array $params): Response
    {
        $slug = $params['slug'] ?? null;

        if (!$slug) {
            return new Response('Post slug required', 400);
        }

        $post = $this->postRepository->findBySlug($slug);

        if (!$post) {
            return new Response('Post not found', 404);
        }

        $content = "Post: {$post['title']}\n\n{$post['content']}";
        return new Response($content, 200);
    }

    public function list(Request $request, array $params): Response
    {
        $posts = $this->postRepository->findAll();

        $content = "Posts:\n";
        foreach ($posts as $post) {
            $content .= "- {$post['title']} (slug: {$post['slug']})\n";
        }

        return new Response($content, 200);
    }
}

