<?php

if (function_exists('dotEnvLoader')) {

    throw new Exception('dotEnvLoader function variable already exists. Ensure you do not have two copies of the dotenv-loader package.');

} else {

    function dotEnvLoader($path = null) {
        if ($path === null) {
            $path = realpath(__DIR__.'/../../../../');
        } else {
            $path = realpath($path);
        }

        if ($path && file_exists($path.'/.env')) {
            if (method_exists('Dotenv\Dotenv', 'createUnsafeImmutable')) {
                $dotEnv = Dotenv\Dotenv::createUnsafeImmutable($path);
            } else {
                $dotEnv = new Dotenv\Dotenv($path);
            }

            $dotEnv->load();
        }
    }

    dotEnvLoader();

}
