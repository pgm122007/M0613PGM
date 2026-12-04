<?php
session_start();

require_once 'config.php';
require_once 'funcions.php';

$titolPagina = 'Registre';
require 'header.php';
?>

        <h2>Crea el teu compte</h2>

        <form action="processa.php" method="post">

            <fieldset>
                <legend>Dades personals</legend>

                <label for="nom">Nom</label>
                <input type="text" id="nom" name="nom">

                <label for="cognom">Cognom</label>
                <input type="text" id="cognom" name="cognom">

                <label for="telefon">Telefon</label>
                <input type="tel" id="telefon" name="telefon"> 

                <label for="naixement">Data de naixement</label>
                <input type="date" id="naixement" name="naixement">

                <label for="correu">Correu electrònic</label>
                <input type="email" id="correu" name="correu">
            </fieldset>

            <fieldset>
                <legend>Compte</legend>

                <label for="usuari">Nom d'usuari</label>
                <input type="text" id="usuari" name="usuari">

                <label for="contrasenya">Contrasenya</label>
                <input type="password" id="contrasenya" name="contrasenya">

                <label for="confContrasenya">Confirma la contrasenya</label>
                <input type="password" id="confContrasenya" name="confContrasenya">
            </fieldset>

            <fieldset>
                <legend>Adreça</legend>

                <label for="carrer">Carrer</label>
                <input type="text" id="carrer" name="carrer">

                <label for="poblacio">Població</label>
                <input type="text" id="poblacio" name="poblacio">

                <label for="codiPostal">Codi postal</label>
                <input type="text" id="codiPostal" name="codiPostal">
            </fieldset>

            <fieldset>
                <legend>Preferències</legend>

                <label for="tipusClient">Tipus de client</label>
                <select id="tipusClient" name="tipusClient">
                    <option value="">-- Escull --</option>
                    <option value="particular">Particular</option>
                    <option value="empresa">Empresa</option>
                </select>

                <label for="origen">Com ens has conegut?</label>
                <select id="origen" name="origen">
                    <option value="">-- Escull --</option>
                    <option value="web">Web</option>
                    <option value="xarxes">Xarxes socials</option>
                    <option value="amic">Un amic</option>
                </select>

                <label><input type="checkbox" name="bulleti" value="si"> Vull rebre el butlletí</label>
                <label><input type="checkbox" name="condicions" value="si"> Accepto les condicions</label>
            </fieldset>

            <button type="submit">Registrar-me</button>
        </form>

<?php
require 'footer.php';