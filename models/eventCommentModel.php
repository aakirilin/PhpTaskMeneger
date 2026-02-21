<?php

class EventCommentModel extends Model{
    public $id, $dt, $content, $event_id;
    function __construct(){
        $this->table_name = "event_comments";
    }
}
