<?php

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

include_once __DIR__ . '/../config/Config.php';
include_once __DIR__ . '/../config/Database.php';
include_once __DIR__ . '/../models/FixerClient.php';
include_once __DIR__ . '/../models/Converter.php';

function respond($status, $body) {
    http_response_code($status);
    echo json_encode($body);
    exit();
}

// Browsers send an OPTIONS request first to check the headers above
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    respond(405, ["error" => "Please send a POST request."]);
}

$data = json_decode(file_get_contents("php://input"));

if (!is_object($data) || !isset($data->src_currency, $data->tar_currency, $data->amount)) {
    respond(400, ["error" => "Please provide src_currency, tar_currency and amount."]);
}

try {
    $config = Api\config\Config::load();
    $client = new Api\models\FixerClient($config['fixer_url'], $config['fixer_access_key']);
    $db = (new Api\config\Database($config))->getConnection();

    $conversion = new Api\models\Converter($client, $db);
    $conversion->src_currency = $data->src_currency;
    $conversion->tar_currency = $data->tar_currency;
    $conversion->amount = $data->amount;

    $result = $conversion->convert();
    $conversion->insert($result);

    respond(201, ["message" => $result]);
} catch (InvalidArgumentException $e) {
    // The user sent something we can't convert
    respond(400, ["error" => $e->getMessage()]);
} catch (mysqli_sql_exception $e) {
    // Keep the details in the server log and out of the response
    error_log($e->getMessage());
    respond(503, ["error" => "The database is not available."]);
} catch (RuntimeException $e) {
    error_log($e->getMessage());
    respond(502, ["error" => "The conversion service is not available."]);
}
