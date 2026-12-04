<?php
/**
 * Neteja un camp rebut per POST.
 */
function camp(string $nom): string
{
    return trim(htmlspecialchars($_POST[$nom] ?? ''));
}

/**
 * Comprova un usuari i una contrasenya contra la llista d'usuaris.
 *
 * @param string $usuari Nom d'usuari escrit al formulari
 * @param string $clau   Contrasenya escrita al formulari
 * @return array|null    Dades de l'usuari, o null si no són correctes
 */
function comprovaCredencials(string $usuari, string $clau): ?array
{
    if (!isset(USUARIS[$usuari])) {
        return null;
    }

    if (!password_verify($clau, USUARIS[$usuari]['hash'])) {
        return null;
    }

    return USUARIS[$usuari];
}

/**
 * Converteix el nom d'un camp en una etiqueta llegible (per a les capçaleres).
 */
function etiqueta(string $camp): string
{
    $especials = [
        'poblacio' => 'Població',
        'naixement' => 'Naixement',
        'bulleti' => 'Butlletí',
    ];
    if (isset($especials[$camp])) {
        return $especials[$camp];
    }
    // codiPostal -> Codi postal
    $text = preg_replace('/(?<!^)[A-Z]/', ' $0', $camp);
    return ucfirst(strtolower($text));
}

/* ---------- CSV ---------- */

/**
 * Afegeix un client al fitxer CSV.
 *
 * @param array $client Array associatiu amb les dades del client
 * @return bool         true si s'ha pogut desar
 */
function desaClientCsv(array $client): bool
{
    if (!is_dir(CARPETA_DADES)) {
        mkdir(CARPETA_DADES, 0777, true);
    }

    $esNou = !file_exists(FITXER_CSV);

    $fitxer = fopen(FITXER_CSV, 'a');
    if ($fitxer === false) {
        return false;
    }

    // La fila de capçaleres només la primera vegada
    if ($esNou) {
        fputcsv($fitxer, array_keys($client));
    }

    fputcsv($fitxer, array_values($client));
    fclose($fitxer);

    return true;
}

/**
 * Llegeix tots els clients del CSV (primera línia = noms de les claus).
 */
function llegeixClientsCsv(): array
{
    if (!file_exists(FITXER_CSV)) {
        return [];
    }

    $fitxer = fopen(FITXER_CSV, 'r');
    if ($fitxer === false) {
        return [];
    }

    $capcaleres = fgetcsv($fitxer);   // la primera linia
    if ($capcaleres === false) {
        fclose($fitxer);
        return [];
    }

    $clients = [];
    while (($fila = fgetcsv($fitxer)) !== false) {
        // Ignorem línies buides o amb un nombre de columnes diferent
        if (count($fila) !== count($capcaleres)) {
            continue;
        }
        $clients[] = array_combine($capcaleres, $fila);
    }

    fclose($fitxer);

    return $clients;
}

/* ---------- JSON ---------- */

function llegeixClientsJson(): array
{
    if (!file_exists(FITXER_JSON)) {
        return [];
    }

    $text = file_get_contents(FITXER_JSON);

    // El true fa que torni arrays associatius i no objectes
    $clients = json_decode($text, true);

    // Si el fitxer esta malmes, json_decode torna null
    if (!is_array($clients)) {
        return [];
    }

    return $clients;
}

function desaClientJson(array $client): bool
{
    if (!is_dir(CARPETA_DADES)) {
        mkdir(CARPETA_DADES, 0777, true);
    }

    // 1. llegir-ho tot
    $clients = llegeixClientsJson();

    // 2. afegir-hi el nou
    $clients[] = $client;

    // 3. reescriure-ho tot
    $text = json_encode($clients,
        JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);

    return file_put_contents(FITXER_JSON, $text) !== false;
}

/* ---------- Trien el format segons FORMAT_DADES ---------- */

function desaClient(Client $client): bool
{
    // L'objecte es converteix en array just abans d'anar al fitxer
    $dades = $client->toArray();

    if (FORMAT_DADES === 'json') {
        return desaClientJson($dades);
    }

    return desaClientCsv($dades);
}
function llegeixClients(): array
{
    if (FORMAT_DADES === 'json') {
        $files = llegeixClientsJson();
    } else {
        $files = llegeixClientsCsv();
    }

    $clients = [];
    foreach ($files as $fila) {
        $clients[] = Client::desDeArray($fila);
    }

    return $clients;
}
