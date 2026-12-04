<?php
//DADES DE LA BOTIGA
const NOM_BOTIGA = 'Botiga coloradeishon';
const BOTIGA_LEMA = 'La botiga mes colorida';
const BOTIGA_CORREU = 'info@coloradeishon.cat';

const MIN_USUARI = 4;
const MIN_CLAU = 6;

const FULL_ESTILS = 'estils.css';
const PAG_FORMULARI = 'registre.php';

const USUARIS = [
    'Aina' => [
        'nom' => 'Aina Puig',
        'hash' => '$2y$10$60Wx.u3DBEPFRg./cHhePuwa/bO4fZMhizMGhPqArxWremlFN/pNu'
    ],
    'Marc' => [
        'nom' => 'Marc Soler',
        'hash' => '$2y$10$wwpjKgWH2IYQckp2pXLpfuPlZXt501OI18XztziEDr1jD.LxX5NIG'
    ],
];

// ACTIVITAT 9: fitxers de dades
const CARPETA_DADES = 'dades';
const FITXER_CSV    = 'dades/clients.csv';
const FITXER_JSON   = 'dades/clients.json';

/* Quin format es fa servir per desar: 'csv' o 'json' */
const FORMAT_DADES  = 'json';


?>