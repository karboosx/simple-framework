<?php

namespace SimpleFramework\Http;

class Request
{
    public function __construct(
        private ParamBag $query,
        private ParamBag $request,
        private ParamBag $server
    ) {}

    public static function createFromSuperglobal(
        array $get,
        array $post,
        array $server
    ): self {
        return new self(
            new ParamBag($get),
            new ParamBag($post),
            new ParamBag($server)
        );
    }

    public function getPathInfo(): string
    {
        // Try PATH_INFO first (common in many setups)
        $pathInfo = $this->server->get('PATH_INFO');
        if ($pathInfo !== null) {
            return $pathInfo;
        }

        // Fallback to REQUEST_URI and strip query string
        $requestUri = $this->server->get('REQUEST_URI', '');
        $pathInfo = parse_url($requestUri, PHP_URL_PATH);

        return $pathInfo ?? '/';
    }

    public function getMethod(): string
    {
        return strtoupper($this->server->get('REQUEST_METHOD', 'GET'));
    }

    public function getQuery(): ParamBag
    {
        return $this->query;
    }

    public function getRequest(): ParamBag
    {
        return $this->request;
    }

    public function getServer(): ParamBag
    {
        return $this->server;
    }
}

