<?php

class Route
{ 
    static function render_php($path, $state)
    {
        ob_start();
        include($path);
        $var=ob_get_contents(); 
        ob_end_clean();
        return $var;
    }

    function render_page($state) {
        include "../views/" . $state->parsed_url->page . "/settings.php";

        $layout = $this->render_php($layout_name, $state);
        $view_name = "../views/" . $state->parsed_url->page . "/" . $state->method .".php";
        $view = $this->render_php($view_name, $state);
        $page = str_replace("{{body}}", $view, $layout);

        return $page;
    }

    static function redirect($url, $permanent = false)
    {
        header('Location: ' . $url, true, $permanent ? 301 : 302);
        exit();
    }

    function parse_url($state){
        $parsed_url = null;
        $temltes = null;
        switch($state->method){
            case "get": $temltes = $this->get; break;
            case "post": $temltes = $this->post; break;
        }

        foreach($temltes as $url_template){
            $parsed_url = new Url($state->url, $url_template);
            $parsed_url->method = $state->method;
            if($parsed_url->is_mathed){
                break;
            }
            else{
                $parsed_url = null;
            }
        }

        return $parsed_url;
    }

    function page()
    {
        $state = new State();
        $state->url = explode('?', $_SERVER['REQUEST_URI'])[0];
        $state->method = strtolower($_SERVER['REQUEST_METHOD']);

        if($this->redirect[$state->url]){
            $this->redirect($this->redirect[$state->url]);
        }

        $state->parsed_url = $this->parse_url($state);

        if($state->parsed_url != null){
            foreach($this->middlewares as $middleware){
                if($middleware->use_to_route($state)){
                    $middleware->next($state);
                }
            }
            return $this->render_page($state);
        }
        else{
            return "404";
            return $this->render_page("404", "get");
        }
    }
}
