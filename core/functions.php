<?php

function render_view($view, $data = [])
{
    extract($data);
    add_partial('header');
    include "views/$view.view.php";
    add_partial('cta');
    add_partial('footer');
    exit;
}

function abort($error_code = 404)
{
    http_response_code($error_code);
    echo "PAge not fount" . "<br>";
    echo "<a href='/'> Go back </a>";
    exit;
}


function dd($value){
    echo "<pre>";
    var_dump($value);
    echo "</pre>";
    die();
}

function site_url($route='/'){
 return $route;   
}


function add_controller($controllerName){
    return "controllers/$controllerName.php";
}

function add_partial($partialName){
    include "views/inc/$partialName.php";
}