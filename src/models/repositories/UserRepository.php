<?php 

abstract class UserRepository extends Db {

    private static function request ($request){
        $result = self::getInstance()->query($request);
        return $result;
    }

    public static function addUser(User $user){
        $pseudo = $user->getPseudo();
        $email = $user->getEmail();
        $password = $user->getPassword();
        $sql = "INSERT INTO users (email, pseudo, password) VALUES ('$email', '$pseudo', '$password')";
        return self::request($sql);

    }

    public static function getUserByEmail($email){
        $sql = "SELECT * FROM users WHERE email = '$email'";
        return self::request($sql)->fetch(PDO::FETCH_ASSOC);
    }



}