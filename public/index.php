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
include_once "../models/eventCommentModel.php";

session_start();

$route = new Route();

$route->redirect = array(
    "/" => "/home"
);

$route->get = array(
    "/logout",
    "/users/{userid}/books/{bookid}", 
    "/login", 
    "/home", 
    "/events", 
    "/event/{id}"
);

$route->post = array(
    "/login",
    "/home",
    "/deleteevent",
    "/event/{id}",
    "/deleteeventcomment"
);


$authMiddleware = new Middleware();

$route->middlewares = array(
    new AuthMiddleware()
);

echo $route->page();

