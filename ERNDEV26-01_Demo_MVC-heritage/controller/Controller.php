<?php

namespace Controller;

use Model\Model;
use View\View;

class Controller{
    private Model $model;
    private View $view;

    public function __construct(Model $model, View $view){
        $this->model = $model;
        $this->view = $view;
    }

    public function render(){
        //Appel du model pour récupération des données
        $data = $this->model->findAll();

        //2. Fournir les datas à la viewUser
        $this->view->setData($data);

        //Appel de la view pour effectuer l'affichage
        $this->view->displayAll();
    }
}