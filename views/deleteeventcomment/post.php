<?php 


$id = $_POST["id"];
$return_url = $_POST["return_url"];

$qerry = "delete from event_comments where id = " . $id . " and user_id =" . $_SESSION["user.id"];

Db::insert($qerry);

Route::redirect($return_url);

?>