<?php 

$event_id = $state->parsed_url->variables["id"];
$content = $_POST["content"];
$user_id = $_SESSION["user.id"];

$qerry = "insert into event_comments (content, event_id, user_id) values ('" . $content . "', " . $event_id . "," . $user_id . ")";

Db::insert($qerry);

Route::redirect("/event/" . $event_id);

?>