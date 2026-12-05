<?php

namespace App\App;

use GuzzleHttp\Psr7\Response as GResponse;
use HttpSoft\Emitter\SapiEmitter;

class Response extends GResponse
{
    public function json(): self
    {
        $this->withHeader('Content-Type', "application/json; charset=utf-8");
        return $this;
    }

    public function redirect(string $to, int $code = 302)
    {
        $this->withStatus($code);
        $this->withHeader('Location', $to);
        return $this;
    }
    public function send(): void
    {
        new SapiEmitter()->emit($this);
    }
}
