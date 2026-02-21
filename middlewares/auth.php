<?php


class AuthMiddleware extends Middleware{
    function __construct(){
        $this->rotes = array(
            "/deleteeventcomment",
            "/deleteevent",
            "/logout",
            "/users/{userid}/books/{bookid}", 
            "/home", 
            "/events", 
            "/event/{id}");
    }

    function next($state){
        if($_SESSION["user.email"] === null){
            Route::redirect("/admin/login");
        }
    }
}