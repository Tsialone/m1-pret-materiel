<?php

namespace App\Core;
class Router
{
    function repartir($classe): void
    {

    }

    private string $path {
        get {
            return $this->path;
        }
        set {
            $this->path = $value;
        }
    }

    public function __construct($path)
    {
        $this->path = $path;
    }

}