<?php

class UserModel extends Model{
    public $id, $email, $password, $role;
    function __construct(){
        $this->table_name = "users";
    }
}