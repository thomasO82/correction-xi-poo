<?php

class LoginController extends Controller
{

    public function index()
    {
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            if (!empty($_POST["email"]) && !empty($_POST["password"])) {
                $user = User::getUserByEmail($_POST['email']);
                if (!empty($user) && password_verify($_POST["password"], $user["password"])) {
                    $_SESSION["user"] = $user;
                    header("Location: /");
                }else{
                    $error = "Mot de passe ou email incorrect";
                }
            }else{
                $error = "veuillez remplir tous les champs";
            }
        }

        require_once "../views/login.php";
    }
}
