<?php

namespace SimpleFramework\Controller;

use SimpleFramework\Http\Request;
use SimpleFramework\Http\Response;

class HomeController
{
    public function __construct(
        private string $appName
    ) {}

    public function index(Request $request, array $params): Response
    {
        return new Response('Welcome to Simple Framework!', 200);
    }

    public function about(Request $request, array $params): Response
    {
        $content = "About {$this->appName}\n\n";
        $content .= "This is a simple framework built from scratch.\n";
        $content .= "It demonstrates the core concepts of web frameworks:\n";
        $content .= "- Request/Response handling\n";
        $content .= "- Dependency Injection\n";
        $content .= "- Routing (static and dynamic)\n";
        $content .= "- Controller execution";
        
        return new Response($content, 200);
    }
}

