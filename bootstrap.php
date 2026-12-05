<?php

use App\App\Capsule;
use App\App\View;
use App\Application;

return new Application(__DIR__)
->setProviders(
    [
        'models' => function (Application $app) {
            $capsule = new Capsule($app);
            $config = $app->config('database');
            $capsule->addConnection($config);
            $capsule->setAsGlobal();
            $capsule->bootEloquent();
            if ($config['driver'] === 'sqlite' and !file_exists($config['database'])) {
                if (!touch($config['database'], time())) {
                    die("SERVEUR ERREUR");
                }
            }
        },
        'view' => function (Application $app) {
            $view = new View($app->viewPath(), $app->config('app.view_path', 'view.php'));
            $app->instance(View::class, $view);
            $app->alias(View::class, 'view');
        },
    ],
);
