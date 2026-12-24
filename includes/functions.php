<?php

function validerNom($nom) {
    return mb_strlen($nom) >= 2 && mb_strlen($nom) <= 40;
}

function validertelephone($telephone){
    return preg_match('/^06[0-9]{8}$/', $telephone);  
}

function validerimmatriculation($immatriculation){
    return preg_match('/^[0-9]{5}-[A-Z]-[0-9]$/', $immatriculation);
}




