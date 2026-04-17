<?php

class AddPostController extends Controller
{

    public function index()
    {
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            if (isset($_POST["titre"]) && isset($_POST["content"])) {
                $post = new Post(htmlspecialchars($_POST['titre']), htmlspecialchars($_POST['content']), $_SESSION['user']['id']);
                Post::addPost($post);
                header("Location: /");
            }
        }
    }
}
