<?php

$databaseHost = 'localhost';
$databaseUsername = 'root';
$databasePassword = '12345678';
$databaseName = 'taskmeneger';

class Db{
    static function get_connection(){
        return new mysqli("localhost", "root", "12345678", "taskmeneger");;
    }

    static function select($qerry){
        $conn = Db::get_connection();
        if ($conn === false) {
            die("Ошибка: " . mysqli_connect_error());
        }
        else{
            $result = $conn->query($qerry);
        } 
        mysqli_close($conn);

        
        return $result;
    }

    static function  insert($qerry){
        $conn = Db::get_connection();
        if($conn->connect_error){
            die("Ошибка: " . $conn->connect_error);
        }
        if($conn->query($qerry)){
            echo "Данные успешно добавлены";
        } else{
            echo "Ошибка: " . $conn->error;
        }
        $conn->close();
    }
}