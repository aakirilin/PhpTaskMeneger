<?php

class EventModel extends Model{
    public $id, $dt, $header, $content, $user_id;
    function __construct(){
        $this->table_name = "events";
    }
}