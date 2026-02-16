<?php

class Url
{
    public $url, $url_template, $url_parts, $url_template_parts, $is_mathed, $page, $variables;
    function __construct($url, $url_template)
    {      
        $this->url = trim($url, '/');
        $this->url_template = trim($url_template, '/');

        $this->url_parts = explode('/', "" . $this->url);
        $this->url_template_parts = explode('/', "" . $this->url_template);

        $this->is_mathed = true;
        $this->page = "";
        $this->variables = [];

        if(count($this->url_parts) !== count($this->url_template_parts)){
            $this->is_mathed = false;
        }
            
        
        foreach($this->url_template_parts as $key=>$url_template_part){
            if(str_starts_with($url_template_part, '{')){
                $variable_name = trim($url_template_part, "{}");
                $variable_value = $this->url_parts[$key];

                $this->variables[$variable_name] = $variable_value;
            }
            else{ 
                if($url_template_part !==  $this->url_parts[$key]) {
                    $this->is_mathed = false;
                }
                else{
                    $this->page = $this->page . "/" .  $this->url_parts[$key];
                }
            }
        }
    }
}
