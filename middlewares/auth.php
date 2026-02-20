<?php


class AuthMiddleware extends Middleware{
    function __construct(){
        $this->rotes = array(
            "/deleteevent",
            "/admin/logout",
            "/admin/users/{userid}/books/{bookid}", 
            "/home", 
            "/users", 
            "/user/{id}");
    }

    function next($state){
        if($_SESSION["user.email"] === null){
            Route::redirect("/admin/login");
        }
    }
}