<?php
/**
 * API JSON del panel. Toda la lógica está en /usr/local/sbin/terraria-lxc,
 * que valida las entradas; aquí solo se traducen peticiones HTTP a llamadas.
 *
 *   GET  api.php?action=list
 *   GET  api.php?action=console&name=X
 *   POST api.php?action=create            (cuerpo JSON)
 *   POST api.php?action=start|stop|restart|delete   {"name": "X"}
 *   POST api.php?action=send              {"name": "X", "command": "say hola"}
 */
declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

const CLI  = '/usr/local/sbin/terraria-lxc';
const CONF = '/etc/terraria-lxc/terraria-lxc.conf';

/**
 * El gestor escribe sus mensajes en español. Si el panel está en inglés
 * (cabecera X-Lang: en), se traducen aquí con esta tabla.
 */
const EN = [
    '/^Nombre de servidor no válido\.$/u' => 'Invalid server name.',
    '/^El servidor "(.+)" no existe\.$/u' => 'Server "$1" does not exist.',
    '/^Datos no válidos\.$/u' => 'Invalid data.',
    '/^Algún campo no es válido\. Revisa el formulario\.$/u' => 'Some fields are not valid. Check the form.',
    '/^Ya existe un servidor llamado "(.+)"\.$/u' => 'A server called "$1" already exists.',
    '/^Ya existe un contenedor (\S+)\. Bórralo con: (.+)$/u' => 'Container $1 already exists. Delete it with: $2',
    '/^Has llegado al máximo de (\d+) servidores\. Borra alguno o sube MAX_SERVERS en (\S+)\.$/u' => 'You have reached the limit of $1 servers. Delete one or raise MAX_SERVERS in $2.',
    '/^No queda ningún puerto libre entre (\d+) y (\d+)\.$/u' => 'There are no free ports left between $1 and $2.',
    '/^Falló un paso inesperado de la instalación\. Mira la consola del servidor\.$/u' => 'An unexpected setup step failed. Check the server console.',
    '/^No se pudo descargar el servidor de Terraria (\S+)\. Revisa TERRARIA_VERSION en (\S+)\.$/u' => 'Could not download Terraria server $1. Check TERRARIA_VERSION in $2.',
    '/^LXD no pudo crear el contenedor\..*$/u' => 'LXD could not create the container. Does the host have internet access to download the image?',
    '/^No se pudo preparar \/opt\/terraria en el contenedor\.$/u' => 'Could not prepare /opt/terraria in the container.',
    '/^No se pudo copiar el servidor de Terraria al contenedor\.$/u' => 'Could not copy the Terraria server into the container.',
    '/^No se pudo escribir la configuración del mundo\.$/u' => 'Could not write the world configuration.',
    '/^No se pudo copiar el script de instalación al contenedor\.$/u' => 'Could not copy the setup script into the container.',
    '/^Falló la configuración dentro del contenedor\.$/u' => 'Setup failed inside the container.',
    '/^No se pudo abrir el puerto (\d+)\.$/u' => 'Could not open port $1.',
    '/^El servidor todavía se está creando\.$/u' => 'The server is still being created.',
    '/^El servidor todavía se está creando\. Espera a que termine\.$/u' => 'The server is still being created. Wait until it finishes.',
    '/^La creación falló\. Borra el servidor y vuelve a crearlo\.$/u' => 'Creation failed. Delete the server and create it again.',
    '/^El contenedor (\S+) ya no existe\.$/u' => 'Container $1 no longer exists.',
    '/^Comando no válido\.$/u' => 'Invalid command.',
    '/^El servidor tiene que estar encendido\.$/u' => 'The server must be running.',
    '/^El servidor está arrancando\.\.\.$/u' => 'The server is starting...',
    '/^El servidor está apagado\.$/u' => 'The server is stopped.',
    '/^Sin registro todavía\.$/u' => 'No log yet.',
    '/^terraria-lxc debe ejecutarse como root\.$/u' => 'terraria-lxc must run as root.',
    '/^Falta jq\. Vuelve a ejecutar install\.sh\.$/u' => 'jq is missing. Run install.sh again.',
    '/^LXD no está instalado\. Vuelve a ejecutar install\.sh\.$/u' => 'LXD is not installed. Run install.sh again.',
    // Mensajes propios de esta API
    '/^No se pudo ejecutar el gestor\.$/u' => 'Could not run the manager.',
    '/^Apache no tiene permiso para usar el gestor\..*$/u' => 'Apache is not allowed to run the manager. Run install.sh again.',
    '/^El gestor terminó con un error inesperado\.$/u' => 'The manager failed with an unexpected error.',
    '/^Respuesta no válida del gestor\.$/u' => 'Invalid response from the manager.',
    '/^Acción no válida\.$/u' => 'Invalid action.',
    '/^Método no permitido\.$/u' => 'Method not allowed.',
    '/^Petición rechazada\.$/u' => 'Request rejected.',
    '/^El cuerpo de la petición no es JSON válido\.$/u' => 'The request body is not valid JSON.',
];

function english(): bool
{
    return ($_SERVER['HTTP_X_LANG'] ?? '') === 'en';
}

/** Traduce un mensaje del gestor o de la API si el panel está en inglés. */
function tr(?string $message): ?string
{
    if ($message === null || !english()) {
        return $message;
    }
    foreach (EN as $pattern => $english) {
        if (preg_match($pattern, $message)) {
            return preg_replace($pattern, $english, $message);
        }
    }
    return $message;
}

function reply(array $data, int $status = 200): never
{
    http_response_code($status);
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

function fail(string $message, int $status = 400): never
{
    reply(['ok' => false, 'error' => tr($message)], $status);
}

/** Ejecuta el gestor con sudo y devuelve su salida JSON decodificada. */
function cli(array $args, ?string $stdin = null): array
{
    $cmd = 'sudo -n ' . CLI . ' ' . implode(' ', array_map('escapeshellarg', $args));
    $proc = proc_open($cmd, [['pipe', 'r'], ['pipe', 'w'], ['pipe', 'w']], $pipes);
    if (!is_resource($proc)) {
        fail('No se pudo ejecutar el gestor.', 500);
    }
    fwrite($pipes[0], $stdin ?? '');
    fclose($pipes[0]);
    $out = stream_get_contents($pipes[1]);
    $err = trim((string) stream_get_contents($pipes[2]));
    fclose($pipes[1]);
    fclose($pipes[2]);
    $code = proc_close($proc);

    if ($code !== 0) {
        if (str_contains($err, 'a password is required') || str_contains($err, 'not allowed')) {
            fail('Apache no tiene permiso para usar el gestor. Vuelve a ejecutar install.sh.', 500);
        }
        fail($err !== '' ? $err : 'El gestor terminó con un error inesperado.', 500);
    }
    $data = json_decode((string) $out, true);
    if (!is_array($data)) {
        fail('Respuesta no válida del gestor.', 500);
    }
    return $data;
}

function publicHost(): string
{
    // El archivo tiene formato de shell (comentarios con #), no INI.
    $host = '';
    $conf = @file_get_contents(CONF);
    if ($conf !== false && preg_match('/^PUBLIC_HOST=["\']?([^"\'\s]*)/m', $conf, $m)) {
        $host = $m[1];
    }
    if ($host === '') {
        $host = (string) ($_SERVER['SERVER_ADDR'] ?? $_SERVER['SERVER_NAME'] ?? 'localhost');
    }
    return str_contains($host, ':') ? "[$host]" : $host; // IPv6
}

$action = (string) ($_GET['action'] ?? '');
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

if ($method === 'GET') {
    switch ($action) {
        case 'list':
            $servers = array_map(
                fn (array $s) => ['error' => tr($s['error'] ?? null)] + $s,
                cli(['list'])
            );
            reply(['ok' => true, 'host' => publicHost(), 'servers' => $servers]);
        case 'console':
            $console = cli(['console', (string) ($_GET['name'] ?? '')]);
            $console['text'] = tr($console['text'] ?? '');
            reply(['ok' => true] + $console);
    }
    fail('Acción no válida.', 404);
}

if ($method !== 'POST') {
    fail('Método no permitido.', 405);
}

// Protección CSRF: un formulario de otra web no puede añadir esta cabecera.
if (($_SERVER['HTTP_X_PANEL'] ?? '') !== '1') {
    fail('Petición rechazada.', 403);
}

$body = json_decode((string) file_get_contents('php://input'), true);
if (!is_array($body)) {
    fail('El cuerpo de la petición no es JSON válido.');
}
$name = (string) ($body['name'] ?? '');

switch ($action) {
    case 'create':
        $payload = [
            'name'       => $name,
            'world'      => trim((string) ($body['world'] ?? '')),
            'size'       => (int) ($body['size'] ?? 0),
            'difficulty' => (int) ($body['difficulty'] ?? -1),
            'players'    => (int) ($body['players'] ?? 0),
            'seed'       => trim((string) ($body['seed'] ?? '')),
            'password'   => (string) ($body['password'] ?? ''),
        ];
        reply(['ok' => true, 'server' => cli(['create'], json_encode($payload, JSON_UNESCAPED_UNICODE))]);
    case 'start':
    case 'stop':
    case 'restart':
    case 'delete':
        reply(cli([$action, $name]));
    case 'send':
        reply(cli(['send', $name, (string) ($body['command'] ?? '')]));
}
fail('Acción no válida.', 404);
