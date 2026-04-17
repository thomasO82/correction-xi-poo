<?php

abstract class PostRepository extends Db
{

    private static function request($request)
    {
        $result = self::getInstance()->query($request);
        return $result;
    }

    public static function addPost(Post $post)
    {
        $title = $post->getTitle();
        $content = $post->getContent();
        $author = $post->getAuthor();

        $sql = "INSERT INTO posts (titre, content, author) VALUES ('$title', '$content', '$author')";
        return self::request($sql);
    }

    public static function getPosts()
    {
        $sql = "SELECT p.*, u.pseudo  FROM posts as p INNER JOIN users as u ON u.id = p.author";
        $tab = [];
        $result = self::request($sql)->fetchAll(PDO::FETCH_ASSOC);
        foreach ($result as $post) {
            array_push($tab, new Post($post["titre"], $post["content"], $post["author"], $post["id"], $post["pseudo"]));
        }
        return $tab;
    }

    public static function deletePost($id)
    {
        $sql = "DELETE from posts WHERE id = '$id'";
        return self::request($sql);
    }

    public static function updatePost(Post $post)
    {
        $title = $post->getTitle();
        $content = $post->getContent();
        $id = $post->getId();

        $sql = "UPDATE posts SET titre = '$title', content = '$content' WHERE id = '$id'";
        return self::request($sql);


    }
}
