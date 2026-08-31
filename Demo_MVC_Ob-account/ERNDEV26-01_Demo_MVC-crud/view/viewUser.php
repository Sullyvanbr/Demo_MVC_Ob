<?php

namespace View;

use View\View;

class ViewUser extends View {
    private string $message = '';

    public function setMessage(string $msg): void {
        $this->message = $msg;
    }

    public function launchBuffer(): self {
        ob_start();
?>
        <main>
            <?php if (!empty($this->message)): ?>
                <p class="message"><?= htmlspecialchars($this->message) ?></p>
            <?php endif; ?>

            <?php if (!isset($_SESSION['id'])): ?>
                <!-- FORMULAIRE DE CONNEXION -->
                <section>
                    <h2>Connexion</h2>
                    <form action="" method="POST">
                        <input type="email" name="email" placeholder="Email" required>
                        <input type="password" name="password" placeholder="Mot de passe" required>
                        <button type="submit" name="submitConnexion">Se connecter</button>
                    </form>
                </section>

                <!-- FORMULAIRE D'INSCRIPTION -->
                <section>
                    <h2>Inscription</h2>
                    <form action="" method="POST">
                        <input type="text" name="pseudo" placeholder="Pseudo" required>
                        <input type="email" name="email" placeholder="Email" required>
                        <input type="password" name="password" placeholder="Mot de passe" required>
                        <button type="submit" name="submitInscription">S'inscrire</button>
                    </form>
                </section>
            <?php else: ?>
                <section>
                    <h2>Bienvenue, <?= htmlspecialchars($_SESSION['pseudo']) ?> !</h2>
                    <p>Vous êtes connecté.</p>
                </section>
            <?php endif; ?>
        </main>
<?php
        $this->setBuffer(ob_get_clean());
        return $this;
    }
}