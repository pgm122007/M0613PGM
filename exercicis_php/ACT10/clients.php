<?php
session_start();

require_once 'config.php';
require_once 'funcions.php';
require_once 'Client.php';

if (!isset($_SESSION['usuari'])) {
    header('Location: login.php');
    exit;
}

$clients = llegeixClients();

$titolPagina = 'Clients registrats';
require 'header.php';
?>

        <h2>Clients registrats</h2>

<?php if (count($clients) === 0): ?>

        <p>Encara no hi ha cap client registrat.
           <a href="<?= PAG_FORMULARI ?>">Ves al formulari de registre</a>.</p>

<?php else: ?>

        <p>Hi ha <strong><?= count($clients) ?></strong> client(s) registrat(s).</p>

                <table>
            <tr>
                <th>Inicials</th>
                <th>Nom complet</th>
                <th>Correu</th>
                <th>Poblacio</th>
            </tr>

            <?php foreach ($clients as $client): ?>
                <tr>
                    <td><?= htmlspecialchars($client->inicials()) ?></td>
                    <td><?= htmlspecialchars($client->nomComplet()) ?></td>
                    <td><?= htmlspecialchars($client->getCorreu()) ?></td>
                    <td><?= htmlspecialchars($client->getPoblacio()) ?></td>
                </tr>
            <?php endforeach; ?>
        </table>

<?php endif; ?>

<?php
require 'footer.php';
