<?php

//datos del servidor

const SERVER="localhost";
const DB="sistema_gestion"; //nombre de base datos
const USER="root"; // Nombre del usuario
const PASS=""; // contraseña del usuario mysql

const SGBD="mysql:host=".SERVER.";dbname=".DB;


// datos de encriptacion fija (no modificar)
const METHOD="AES-256-CBC"; //cifrado de 256 bits con CBC // no modificar
const SECRET_KEY='RJESUS2007'; //32 CARACTERES PARA AES-256-CBC
const SECRET_IV='102791'; // 16 CARACTERES PARA  AES-256-CBC //NO MODIFICAR
