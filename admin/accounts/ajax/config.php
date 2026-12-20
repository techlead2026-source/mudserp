<?php
date_default_timezone_set('Asia/Calcutta');
error_reporting(E_ALL);
session_start();
ob_start();


class dbConfig {
    protected $serverName;
    protected $userName;
    protected $password;
    protected $dbName;
    function __construct() {
        $this -> serverName = 'localhost';
        $this -> userName = 'gsumer';
        $this -> password = 'Kp_Sumer@09876';
        $this -> dbName = 'goodpickborg';
    }
}
?>