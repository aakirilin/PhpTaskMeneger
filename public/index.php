<?php

include_once "../route.php";
include_once "../url.php";
include_once "../state.php";
include_once "../db.php";
include_once "../middleware.php";
include_once "../model.php";
include_once "../middlewares/auth.php";
include_once "../models/userModel.php";
include_once "../models/eventModel.php";

session_start();

$route = new Route();

$route->redirect = array(
    "/" => "/home"
);

$route->get = array(
    "/admin/logout",
    "/admin/users/{userid}/books/{bookid}", 
    "/admin/login", 
    "/home", 
    "/users", 
    "/user/{id}"
);

$route->post = array(
    "/admin/login",
    "/home",
    "/deleteevent"
);


$authMiddleware = new Middleware();

$route->middlewares = array(
    new AuthMiddleware()
);

echo $route->page();

