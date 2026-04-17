<?php 

class RegisterController extends Controller {
    public function index(){

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        if (isset($_POST["email"]) && isset($_POST["pseudo"]) && isset($_POST["password"])) {
            $user = new User($_POST["email"], $_POST["pseudo"], $_POST["password"]);
            User::addUser($user);
            header("Location: /login");
        }
    }


        require_once "../views/register.php";
    }
}