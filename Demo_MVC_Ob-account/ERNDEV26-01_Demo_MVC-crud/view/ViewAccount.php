<?php

namespace View;

use View\View;

class ViewAccount extends View{
    public function launchBuffer():self{
        //Lancement de la mise en mémoire tampon
        ob_start();
        $user = $this->getData() ?? [];
?>
            <main>
                <h1>Mon compte</h1>
                <ul>
<?php
                    //Boucle d'affichage du tableau de donnée des articles au sein du template HTML
                    $user = $this->getData() ?? [];
?>
                        <article>
                            <p>ID :<?= $user['id'] ?? ""?></p>
                            <p>Pseudo : <?= $user['pseudo'] ?? "" ?></p>
                            <p>Email :<?= $user['email'] ?? "" ?></p>
                            <p>Crée le :<?= $user['created_at'] ?? "" ?></p>
                            <p>Rôle :<?= $user['role'] ?? "" ?></p>
                        </article>
                </ul>
            </main>
<?php
        //Récupération du Buffer et nettoyage de ce dernier
        $this->setBuffer(ob_get_clean());

        //Retour de l'objet pour permettre le chaînage de méthode
        return $this;
    }
}