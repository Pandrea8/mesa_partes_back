<?php

class Views
{
    function getView($controller, $view, $data = "")
    {

        if ($controller == "Home") {
            $viewPath = __DIR__ . "/../../../views/" . $view . ".php";
        } else {
            $viewPath = __DIR__ . "/../../../views/" . $controller . "/" . $view . ".php";
        }
        if (file_exists($viewPath)) {
            require_once($viewPath);
        } else {
            die("No se encontró la vista: " . $viewPath);
        }
    }
}
