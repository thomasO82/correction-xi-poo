<?php 

session_start();
require_once "../core/Router.php";
require_once "../src/models/Db.php";

//REPOSITORIES
require_once "../src/models/repositories/UserRepository.php";
require_once "../src/models/repositories/PostRepository.php";

//MODEL
require_once "../src/models/User.php";
require_once "../src/models/Post.php";

//CONTROLLER
require_once "../src/controllers/Controller.php";
require_once "../src/controllers/MainController.php";
require_once "../src/controllers/RegisterController.php";
require_once "../src/controllers/LoginController.php";
require_once "../src/controllers/AddPostController.php";
require_once "../src/controllers/DeletePostController.php";
require_once "../src/controllers/UpdatePostController.php";












$router = new Router();
$router->start();