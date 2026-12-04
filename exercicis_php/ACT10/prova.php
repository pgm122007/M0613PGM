<?php
require_once 'Client.php';
 
echo '<pre>';
 
$aina = new Client('Aina', 'Puig Serra', 'aina@exemple.cat');
var_dump($aina);
 
$marc = new Client('Marc', 'Soler', 'marc@exemple.cat');
var_dump($marc);

echo $aina->getNom() . ' / ' . $aina->getCorreu();

echo $aina->nomComplet();   // Aina Puig Serra
echo $aina->inicials();     // AP
var_dump($marc->teTelefon());   // bool(false)  -> Marc no tiene teléfono

print_r($aina->toArray());
 
$fila = ['nom' => 'Laia', 'cognoms' => 'Vidal',
         'correu' => 'laia@exemple.cat'];
 
$laia = Client::desDeArray($fila);
echo $laia->nomComplet() . ' (' . $laia->inicials() . ')';

echo '</pre>';
?>