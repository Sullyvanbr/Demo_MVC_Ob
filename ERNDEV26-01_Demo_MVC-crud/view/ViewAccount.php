<?php

namespace View;

use View\View;

class ViewAccount extends View{
    public function launchBuffer():self{
        //Lancement de la mise en mémoire tampon
        ob_start();
?>
            <main>
                <h1>Mon compte</h1>
                <ul>
<?php
                    //Boucle d'affichage du tableau de donnée des articles au sein du template HTML
                    $user = $this->getData() ?? [];
?>
                        <article>
                            <p><?= $user['id'] ?></p>
                            <p> <?= $user['pseudo'] ?></p>
                            <p><?= $user['email'] ?></p>
                            <p><?= $user['created_at'] ?></p>
                            <p><?= $user['role_id'] ?></p>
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