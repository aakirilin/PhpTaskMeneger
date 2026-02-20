<?php 


$id = $_POST["id"];
$return_url = $_POST["return_url"];

$qerry = "delete from events where id = " . $id;

Db::insert($qerry);

Route::redirect($return_url);

?>