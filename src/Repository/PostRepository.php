<?php

namespace SimpleFramework\Repository;

class PostRepository extends Repository
{
    protected string $table = 'posts';

    public function findBySlug(string $slug): ?array
    {
        return $this->findOneBy('slug', $slug);
    }
}

