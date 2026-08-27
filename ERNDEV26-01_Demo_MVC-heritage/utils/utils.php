<?php
namespace Utils;

use PDO;

class Utils{
    public static function connect():PDO{
        return new PDO('mysql:host=127.0.0.1:3306;dbname=mvc','root','root',[
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
        ]);
    }

    public static function passwordHash(?string $password):array{
        if(empty($password)){
            return ['message' => "Mot de passe invalide", 'code' => 'invalide'];
        }
        return ['message' => password_hash($password, PASSWORD_DEFAULT), 'code' => 'correct'];
    }

    public static function cleanInput(?string $value):?string{
        return htmlspecialchars(strip_tags(trim($value)));
    }
}