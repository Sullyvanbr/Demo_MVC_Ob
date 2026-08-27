<?php
//CONTROLLER
//Indication de l'espace de nom possédant la class ControllerUser
namespace Controller;

/*Bonne pratique des namespaces :
- utiliser un namespace identique au nom du dossier
- La première lettre de chaque lettre d'un namespace commence par une Majuscule
=> le nom du dossier doit commencer par une Majuscule
- Le nom du fichier doit être identique au nom de la class, majuscule comprise
*/

use Controller\Controller;
use Utils\Utils;
use Model\Model;

class ControllerUser extends Controller{
    //ATTRIBUTS

    //CONSTRUCTEUR
    
    //GETTER ET SETTER

    //METHODS
    public function seConnecter(): void {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    
        $message = '';
        $model = $this->getModel();
    
        if (isset($_POST['submit'])) {
            $email = Utils::cleanInput($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';
    
            if ($email === '' || $password === '') {
                $message = "Veuillez remplir tous les champs du formulaire.";
            } else {
                $model->setEmail($email);
                $user = $model->findByMail();
    
                if (empty($user) || !password_verify($password, $user['password'] ?? '')) {
                    $message = "Email ou mot de passe incorrect.";
                } else {
                    $message = "Connexion réussie.";
    
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['user_email'] = $user['email'];
                    $_SESSION['user_role'] = $user['role'];
                    $_SESSION['is_logged'] = true;
                }
            }
        }
    
        $this->getView()->setData($model->findAll() ?? []);
        $this->getView()->setMessage($message);
    }
}
