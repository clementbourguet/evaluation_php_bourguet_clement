<?php
    public function deconnexion()
    {
        session_destroy();
        header('Location: /livres/');
    }

?>