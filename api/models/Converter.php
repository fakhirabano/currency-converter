<?php
namespace Api\models;

class Converter {
    private $conn;
    private $rate_client;
    private $table = "currency_conversion";

    public $src_currency;
    public $tar_currency;
    public $amount;

    public function __construct($rate_client, $db = null) {
        $this->rate_client = $rate_client;
        $this->conn = $db;
    }

    public function convert() {
        $from = $this->checkCurrency($this->src_currency);
        $to = $this->checkCurrency($this->tar_currency);

        if (!is_numeric($this->amount) || $this->amount <= 0) {
            throw new \InvalidArgumentException('Amount must be a number greater than zero.');
        }

        $rates = $this->rate_client->getRates();

        foreach ([$from, $to] as $currency) {
            if (empty($rates[$currency])) {
                throw new \InvalidArgumentException("Currency $currency is not supported.");
            }
        }

        return $rates[$to] / $rates[$from] * $this->amount;
    }

    public function insert($result) {
        // The ? placeholders keep user input separate from the SQL, which prevents SQL injection
        $stmt = $this->conn->prepare(
            "INSERT INTO $this->table (src_currency, tar_currency, amount, result) VALUES (?, ?, ?, ?)"
        );
        $stmt->bind_param('ssdd', $this->src_currency, $this->tar_currency, $this->amount, $result);
        return $stmt->execute();
    }

    private function checkCurrency($currency) {
        if (!is_string($currency) || !preg_match('/^[A-Z]{3}$/D', $currency)) {
            throw new \InvalidArgumentException('Currencies must be three capital letters, such as DKK.');
        }

        return $currency;
    }

}
