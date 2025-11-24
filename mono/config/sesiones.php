<?php
//session_start();
session_start();

// SOLO PARA DESARROLLO: si no hay rol, fija uno por defecto
if (!isset($_SESSION['Rol'])) {
    $_SESSION['Rol'] = 'ADMINISTRADOR';
}
