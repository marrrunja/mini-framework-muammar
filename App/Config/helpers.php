<?php

use App\Config\Config;

define('ROOT_PATH', dirname(__DIR__, 2));

function include_view(string $view, array $data = []):void
{
    extract($data);
    include_once(ROOT_PATH. '/App/Views/' . $view .'.php');
}

function redirect(string $location):void
{
    header("Location:". action_controller_view($location));
    exit();
}


function asset(string $path_asset):string
{
    return Config::BASE_URL . "/public/".$path_asset;
}

function action_form(string $controller):string
{
    if(empty($controller)){
        throw new \Exception("Pastikan ada controller yang menangani request");
    }
    return Config::BASE_URL . "/App/Controllers/".$controller.".php";
}

function action_controller_view(string $controller):string
{
    return Config::BASE_URL . "/App/Controllers/View/".$controller.".php";
}


function render_styles(string $path_style): string
{
    $url = htmlspecialchars(asset($path_style), ENT_QUOTES, 'UTF-8');

    return '<link rel="stylesheet" href="' . $url . '">';
}
function render_scripts(string $path_script):string
{
    return '<script src="'.asset($path_script).'">
    </script>';
}

function showAlert(string $message, string $type = "success"):string
{
   return "
    <div class=\"alert alert-$type alert-dismissible fade show\" role=\"alert\">
        $message
    <button type=\"button\" class=\"btn-close\" data-bs-dismiss=\"alert\" aria-label=\"Close\"></button>
    </div>
    ";
}

function old(string $name):mixed
{
    return isset($_POST[$name]) ? $_POST[$name]: '';
}

function redirect_back():void
{
    header('Location: ' . $_SERVER['HTTP_REFERER']);
    exit();
}

function navbar_active(string $requestUrl):string
{
    if($requestUrl == explode('?', $_SERVER['REQUEST_URI'])[0])
        return "active";
    return "";
}

function get_request_uri():string
{
    return explode('?', $_SERVER['REQUEST_URI'])[0];
}

function dump(mixed $param):void
{
    var_dump($param);
}

function dd(mixed $param):void
{
    var_dump($param);
    die;
}