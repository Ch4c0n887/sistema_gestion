<?php

// ruta o dominio del servidor

const APP_URL="/sistema_gestion/";
const APP_PUBLIC_URL="http://26.248.6.230/sistema_gestion/";

// nombre de la empresa o compañia

const APP_NAME="sistema_gestion";

//idioma 

const LANG="es";

//Datos del correo empresa o compañia

const APP_ENAIL="";
const APP_PASSWORD="";

//Direccion

const APP_COUNTRY="";
const APP_ADDRESS="";

// Marcador de campos obligatorios

Const APP_FIELD_OBLIGATORY='&nbs; &nbsp;';


//zona horaria

date_default_timezone_set("America/Caracas");


if (is_file(__DIR__ . '/audit.php')) { require_once __DIR__ . '/audit.php'; }
