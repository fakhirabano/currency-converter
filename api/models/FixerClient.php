<?php
namespace Api\models;

class FixerClient {
    private $url;
    private $access_key;

    public function __construct($url, $access_key) {
        $this->url = $url;
        $this->access_key = $access_key;
    }

    // Returns the latest rates, for example ['DKK' => 7.46, 'PKR' => 328.1]
    public function getRates() {
        $ch = curl_init($this->url . '?' . http_build_query(['access_key' => $this->access_key]));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 10);
        $json = curl_exec($ch);

        if ($json === false) {
            throw new \RuntimeException('Could not reach the exchange rate service.');
        }

        $response = json_decode($json, true);

        if (empty($response['success']) || empty($response['rates'])) {
            throw new \RuntimeException('The exchange rate service did not return any rates.');
        }

        return $response['rates'];
    }

}
