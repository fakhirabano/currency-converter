<?php
namespace Api\config;

class Database {
    private $config;

    public function __construct(array $config) {
        $this->config = $config;
    }

    // Connects to the MySQL server. The migration uses this before the database exists.
    public function getServerConnection() {
        // Report database errors as exceptions, so they can be handled in one place
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

        return new \mysqli(
            $this->config['db_host'],
            $this->config['db_username'],
            $this->config['db_password'],
            '',
            (int) $this->config['db_port']
        );
    }

    public function getConnection() {
        $conn = $this->getServerConnection();
        $conn->select_db($this->config['db_name']);
        return $conn;
    }

}
