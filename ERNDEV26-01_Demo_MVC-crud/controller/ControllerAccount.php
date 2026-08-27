<?php

namespace Controller;

use Controller\Controller;

class ControllerAccount extends Controller{
    public function render(): void{
        $data =[
            "id"=>$_SESSION['id'] ?? null,
            "pseudo"=>$_SESSION['pseudo'] ?? null,
            "email"=>$_SESSION['email'] ?? null,
            "created_at"=>$_SESSION['created_at'] ?? null,
            "role_id"=>$_SESSION['role_id'] ?? null
        ];
        $this->getView()->setData($data);
        $this->getView()->displayAll();
    }
}