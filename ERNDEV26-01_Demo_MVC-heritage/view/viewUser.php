<?php
namespace View;

use View\View;

class ViewUser extends View{
    //ATTRIBUT

    //CONSTRUCTEUR

    //GETTER ET SETTER
    
    //METHODS
    //Mise en mémoire tampon
    public function launchBuffer():self{
        //1. traitement des données pour affichage 
        // foreach($this->dataUsers as $row){
        //         $this->listUsers .="<li>Pseudo :".$row['pseudo']." - Email : ".$row['email']." - Role :".$row['role']."</li>";
        // };

        ob_start();
?>
            <main>
                <h1>Liste des utilisateurs</h1>
                <ul>
<?php  
                // inclusion de la boucle foreach effectuer en 1. (plus haut) au sein du template HTML mis en buffer
                foreach($this->getData() as $row){
?>
                    <li>Pseudo : <?= $row['pseudo'] ?> - Email : <?= $row['email'] ?> - Role : <?= $row['role'] ?></li>
<?php    
                }
?>
                </ul>
                <h2>Formulaire de connexion</h2>
                    <form action="" method="post">
                        <fieldset>
                            <label for="email">Saisir l'email</label>
                            <input type="email" name="email">
                            <label for="password">Saisir le mot de passe</label>
                            <input type="password" name="password">

                            <input type="submit" value="Connexion" name="submit">
                        </fieldset>
                    </form>
                <p><?= $this->getMessage() ?></p>
            </main>
<?php
        //Récupération du buffer dans la propriété $this->buffer
        $this->setBuffer(ob_get_clean());
        return $this;
    }

}
