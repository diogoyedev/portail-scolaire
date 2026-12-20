<?php
// Démarre la session et prépare les données au premier passage.

session_start();

if (!isset($_SESSION['etudiants'])) {
    $_SESSION['etudiants'] = [];
}

if (!isset($_SESSION['filieres'])) {
    $_SESSION['filieres'] = ['Informatique', 'Gestion', 'Droit'];
}

if (!isset($_SESSION['niveaux'])) {
    $_SESSION['niveaux'] = ['L1', 'L2', 'L3'];
}

if (!isset($_SESSION['classes'])) {
    $_SESSION['classes'] = [];
}
