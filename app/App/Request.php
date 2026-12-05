<?php

namespace App\App;

use GuzzleHttp\Psr7\ServerRequest;
use GuzzleHttp\Psr7\ServerRequestGlobalsFactory;
use Psr\Http\Message\ServerRequestInterface;

class Request extends ServerRequest
{
    protected static bool $allowOverride = true;

    public static function capture(): ServerRequestInterface
    {
        $server = $_SERVER ?? [];
        $query = $_GET ?? [];
        $post = $_POST ?? [];
        $cookie = $_COOKIE ?? [];
        $files = $_FILES ?? [];

        if (static::$allowOverride and isset($server['REQUEST_METHOD']) and $server['REQUEST_METHOD'] === "POST") {

            if (isset($post['_method'])) {
                $override = strtoupper((string) $_POST['_method']);
                if (in_array($override, ['PUT', 'PATCH', 'DELETE', 'QUERY'], true)) {
                    $server['REQUEST_METHOD'] = $override;
                }
            }
        }

        return ServerRequestGlobalsFactory::fromArrays(
            $server,
            $query,
            $post,
            $cookie,
            $files,
            static function () {
                if (!\function_exists('apache_request_headers')) {
                    return false;
                }

                return \apache_request_headers();
            }
        );

    }

    public function ip()
    {
        return $this->getServerParams()['REMOTE_ADDR'] ?? '0.0.0.0';
    }

    public function only(string ...$keys): array
    {
        return array_intersect_key($this->all(), array_flip($keys));
    }
    public function method()
    {
        return $this->getMethod();
    }

    public function uri()
    {
        return  $this->getUri();
    }

    public function path()
    {
        return $this->getUri()->getPath();
    }

    public function input(string $key, mixed $default = null): mixed
    {
        return $this->getParsedBody()[$key]
            ?? $this->getAttributes()[$key]
            ?? $this->getUploadedFiles()[$key]
            ?? $this->getQueryParams()[$key]
            ?? $default;
    }

    public function all(): array
    {
        return array_merge(
            $this->getParsedBody(),
            $this->getAttributes(),
            $this->getUploadedFiles(),
            $this->getQueryParams()
        );
    }



    public static function allowOverride(bool $allow = true)
    {
        static::$allowOverride = $allow;
    }
}
