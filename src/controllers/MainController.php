<?php 

class MainController extends Controller {

    public function index()
    {
        $posts = Post::getPosts();
        var_dump($posts);
        require_once "../views/main.php";

    }

}