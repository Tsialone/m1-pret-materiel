<?php
namespace App\Core;
class Request
{
    public function __construct()
    {

    }

    public  function post(string $cle): string
    {
        return trim($cle);
    }

    public  function get(string $cle): string
    {
        return trim($cle);
    }

    public  function chemin(): string
    {
        return   parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    }

    public  function methode(): string
    {
        return $_SERVER['REQUEST_METHOD'];
    }

}