<?php

class Middleware{
    public $rotes;

    function next($state){
    }

    function use_to_route($state){
        return in_array("/". $state->parsed_url->url_template, $this->rotes);
    }
}