<?php

$root = getenv('APP_ROOT') ?: '/var/www/prestame-erp';
$configFile = $root . '/_lib/conf/prod.config.php';
$cryptFile = $root . '/_lib/prod/lib/php/crypt.inc.php';
$profile = getenv('SC_DB_PROFILE') ?: 'conn_mysql';

if (!is_file($configFile)) {
    fwrite(STDERR, "Scriptcase config not found: {$configFile}\n");
    exit(1);
}

if (!is_file($cryptFile)) {
    fwrite(STDERR, "Scriptcase crypt library not found: {$cryptFile}\n");
    exit(1);
}

require_once $cryptFile;

$content = file_get_contents($configFile);
if ($content === false) {
    fwrite(STDERR, "Unable to read Scriptcase config: {$configFile}\n");
    exit(1);
}

if (substr($content, 0, 8) === '<?php /*') {
    $content = substr($content, 8, -5);
}

$config = @unserialize($content);
if (!is_array($config)) {
    fwrite(STDERR, "Unable to parse Scriptcase config: {$configFile}\n");
    exit(1);
}

$requiredEnv = array('SC_DB_HOST', 'SC_DB_USER', 'SC_DB_NAME');
foreach ($requiredEnv as $envName) {
    if (getenv($envName) === false || getenv($envName) === '') {
        fwrite(STDERR, "Missing required environment variable: {$envName}\n");
        exit(1);
    }
}

$dbHost = getenv('SC_DB_HOST');
$dbUser = getenv('SC_DB_USER');
$dbPass = getenv('SC_DB_PASSWORD');
$dbName = getenv('SC_DB_NAME');
$dbType = getenv('SC_DB_TYPE') ?: 'pdo_mysql';
$dbEncoding = getenv('SC_DB_ENCODING') ?: 'utf8mb4';

if (!isset($config['PROFILE']) || !is_array($config['PROFILE'])) {
    $config['PROFILE'] = array();
}

if (!isset($config['PROFILE'][$profile]) || !is_array($config['PROFILE'][$profile])) {
    $config['PROFILE'][$profile] = array();
}

$connection = array_merge(array(
    'USE_HOST' => 'Y',
    'VAL_HOST' => '',
    'USE_USER' => 'Y',
    'VAL_USER' => '',
    'USE_PASS' => 'Y',
    'VAL_PASS' => '',
    'USE_BASE' => 'Y',
    'VAL_BASE' => '',
    'USE_TYPE' => 'Y',
    'VAL_TYPE' => 'pdo_mysql',
    'VARIABLE' => array(),
    'USE_SEP' => 'Y',
    'VAL_SEP' => '.',
    'POSTGRES_ENCODING' => '',
    'ORACLE_ENCODING' => '',
    'MYSQL_ENCODING' => '',
    'DB2_AUTOCOMMIT' => '',
    'DB2_I5_LIB' => '',
    'DB2_I5_NAMING' => '',
    'DB2_I5_COMMIT' => '',
    'DB2_I5_QUERY_OPTIMIZE' => '',
    'USE_PERSISTENT' => 'N',
    'USE_SCHEMA' => 'N',
    'DATE_SEPARATOR' => '',
    'USE_SSL' => '',
    'MYSQL_SSL_KEY' => '',
    'MYSQL_SSL_CERT' => '',
    'MYSQL_SSL_CAPATH' => '',
    'MYSQL_SSL_CA' => '',
    'MYSQL_SSL_CIPHER' => '',
), $config['PROFILE'][$profile]);

$connection['USE_HOST'] = 'Y';
$connection['VAL_HOST'] = nm_crypt_encode_utf8($dbHost);
$connection['USE_USER'] = 'Y';
$connection['VAL_USER'] = nm_crypt_encode_utf8($dbUser);
$connection['USE_PASS'] = 'Y';
$connection['VAL_PASS'] = nm_crypt_encode_utf8($dbPass);
$connection['USE_BASE'] = 'Y';
$connection['VAL_BASE'] = nm_crypt_encode_utf8($dbName);
$connection['USE_TYPE'] = 'Y';
$connection['VAL_TYPE'] = $dbType;
$connection['MYSQL_ENCODING'] = nm_crypt_encode_utf8($dbEncoding);
$connection['USE_SSL'] = nm_crypt_encode_utf8('N');

$config['PROFILE'][$profile] = $connection;

if (!isset($config['GLOBAL']) || !is_array($config['GLOBAL'])) {
    $config['GLOBAL'] = array();
}

$config['GLOBAL']['GC_DIR'] = $root . '/_lib/tmp';
$config['GLOBAL']['PDF_SERVER_WKHTML'] = $root;
$config['GLOBAL']['PHP_TIMEZONE'] = getenv('TZ') ?: 'America/Bogota';
$config['GLOBAL']['LANGUAGE'] = $config['GLOBAL']['LANGUAGE'] ?: 'es-es';

if (file_put_contents($configFile, '<?php /*' . serialize($config) . '*/ ?>') === false) {
    fwrite(STDERR, "Unable to write Scriptcase config: {$configFile}\n");
    exit(1);
}

echo "Scriptcase profile '{$profile}' configured for MySQL host '{$dbHost}' and database '{$dbName}'.\n";
