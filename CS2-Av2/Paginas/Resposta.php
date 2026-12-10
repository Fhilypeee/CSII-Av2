<?php

if(isset($_GET['nome'])){
    echo"Olá, ".htmlspecialchars($_GET['nome'])."! Estamos analizando o seu cadrastro e logo entraremos em contato!";
}

?>