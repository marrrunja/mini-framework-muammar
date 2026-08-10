<?php 


namespace App\Middleware;

abstract class Middleware 
{
    abstract static function handle(string $location_redirect);
}