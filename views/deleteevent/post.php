<?php 


$id = $_POST["id"];
$return_url = $_POST["return_url"];

$qerry = "delete from events where id = " . $id . "  and user_id =" . $_SESSION["user.id"];

Db::insert($qerry);

Route::redirect($return_url);

?>