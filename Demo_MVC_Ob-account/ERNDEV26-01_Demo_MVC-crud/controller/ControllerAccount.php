<?php

namespace Controller;

use Controller\Controller;
use View\ViewAccount;

class ControllerAccount extends Controller{
    public function render(): void{
        if (!isset($_SESSION['id'])) {
            header('Location: ' . $_ENV['utilisateurs']);
            exit();
        }

        $data =[
            "id"=>$_SESSION['id'] ?? null,
            "pseudo"=>$_SESSION['pseudo'] ?? null,
            "email"=>$_SESSION['email'] ?? null,
            "created_at"=>$_SESSION['created_at'] ?? null,
            "role"=>$_SESSION['role'] ?? null
        ];
        
        $this->getView()->setData($data);
        $this->getView()->displayAll();
    }
}