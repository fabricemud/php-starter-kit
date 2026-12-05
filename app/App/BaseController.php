<?php

namespace App\App;

abstract class BaseController
{
    public function view(string $name, array $data = [], int $status = 200): Response
    {
        return view($name, $data, $status);
    }

    public function redirect(string $to, int $status): Response
    {
        return redirect($to, $status);
    }
}
