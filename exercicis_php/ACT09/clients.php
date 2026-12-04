<?php
session_start();

require_once 'config.php';
require_once 'funcions.php';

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
                <?php foreach (array_keys($clients[0]) as $camp): ?>
                    <th><?= htmlspecialchars(etiqueta($camp)) ?></th>
                <?php endforeach; ?>
            </tr>

            <?php foreach ($clients as $client): ?>
                <tr>
                    <?php foreach ($client as $valor): ?>
                        <td><?= htmlspecialchars((string) $valor) ?></td>
                    <?php endforeach; ?>
                </tr>
            <?php endforeach; ?>
        </table>

<?php endif; ?>

<?php
require 'footer.php';
