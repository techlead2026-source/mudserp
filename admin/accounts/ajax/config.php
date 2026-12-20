<?php require_once __DIR__.'/../../../db_config.php';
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
        $this -> serverName = db_cred('goodpickborg__gsumer','host');
        $this -> userName = db_cred('goodpickborg__gsumer','user');
        $this -> password = db_cred('goodpickborg__gsumer','pass');
        $this -> dbName = db_cred('goodpickborg__gsumer','name');
    }
}
?>