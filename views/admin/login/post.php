<?php 

$userModel = new UserModel();

$reqest = new SqlReqest();
$reqest->condiotions = " email ='" . $_POST["email"] . "' and password = '" . $_POST["password"] . "'";

$users = $userModel->select($reqest);

if(count($users) == 1){
    $_SESSION["user.email"] = $users[0]->email;
    $_SESSION["user.role"] = $users[0]->role;
    $_SESSION["user.id"] = $users[0]->id;
    Route::redirect("/home");
}
else{
    $_SESSION["login.error"] = "пользователь не найден!";
    Route::redirect("/admin/login");
}

?>