<?php 


$year = $_POST["year"];
$month = $_POST["month"];
$day = $_POST["day"];

$header = $_POST["header"];
$content = $_POST["content"];
$user_id = $_SESSION["user.id"];


$date = $year ."-" . $month . "-" . $day ;

$qerry = "insert into events (dt, header, content, user_id) values ('" . $date . "', '" . $header . "', '" . $content . "', " . $user_id . ")";

Db::insert($qerry);

Route::redirect("/home?yaer=". $year ."&mounth=". $month ."&day=". $day);

?>