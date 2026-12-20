<?php
/**
 * Central database credentials. THE ONLY place where DB host/user/password/name are written.
 * Every other file calls db_cred('profile','host|user|pass|name') or db_connect_legacy()/db_connect_mysqli().
 * To rotate a password, change it here only (or override with env vars: DB_<PROFILE>_PASS etc.).
 */
if (!function_exists('db_cred')) {
    $GLOBALS['__DB_PROFILES'] = array(
        'goodpickborg__goodpickborg' => array('host' => 'localhost', 'user' => 'goodpickborg', 'pass' => 'goodpick@123', 'name' => 'goodpickborg'),
        'goodpickborg__gsumer' => array('host' => 'localhost', 'user' => 'gsumer', 'pass' => 'Kp_Sumer@09876', 'name' => 'goodpickborg'),
        'hypatias_chat__root' => array('host' => 'localhost', 'user' => 'root', 'pass' => '', 'name' => 'hypatias_chat'),
        'mudsborg__gsumer' => array('host' => 'localhost', 'user' => 'gsumer', 'pass' => 'Kp_Sumer@09876', 'name' => 'mudsborg'),
        'nodb__teamdb' => array('host' => 'localhost', 'user' => 'teamdb', 'pass' => 'Td@987&%1', 'name' => ''),
        'management__gsumer' => array('host' => 'localhost', 'user' => 'gsumer', 'pass' => 'Kp_Sumer@09876', 'name' => 'management'),
        'management__root' => array('host' => 'localhost', 'user' => 'root', 'pass' => 'root', 'name' => 'management'),
        'goodpickborg__leadofy' => array('host' => 'localhost', 'user' => 'leadofy', 'pass' => 'leadofy@9876', 'name' => 'goodpickborg'),
    );

    /** Returns one field (host|user|pass|name) of a profile, or the whole array if $field is null. */
    function db_cred($profile, $field = null)
    {
        $p = $GLOBALS['__DB_PROFILES'][$profile];
        $env = getenv('DB_' . strtoupper($profile) . '_' . ($field === null ? '' : strtoupper($field)));
        if ($field !== null) {
            return ($env !== false && $env !== '') ? $env : $p[$field];
        }
        foreach (array('host', 'user', 'pass', 'name') as $f) {
            $e = getenv('DB_' . strtoupper($profile) . '_' . strtoupper($f));
            if ($e !== false && $e !== '') { $p[$f] = $e; }
        }
        return $p;
    }

    /** Legacy mysql_* link (needs mysql_compat.php on PHP 7+). $die=true keeps the old "or die(mysql_error())" behaviour. */
    function db_connect_legacy($profile, $die = true)
    {
        $c = db_cred($profile);
        $link = mysql_connect($c['host'], $c['user'], $c['pass']);
        if (!$link) {
            if ($die) { die(mysql_error($link)); }
            return $link;
        }
        if ($c['name'] !== '') {
            if ($die) { mysql_select_db($c['name'], $link) or die(mysql_error($link)); }
            else { mysql_select_db($c['name'], $link); }
        }
        return $link;
    }

    /** OO mysqli: always returns the object (callers check ->connect_error), same as `new mysqli(...)`. */
    function db_connect_mysqli($profile)
    {
        $c = db_cred($profile);
        return new mysqli($c['host'], $c['user'], $c['pass'], $c['name']);
    }

    /** Procedural mysqli_connect(): returns false on failure and keeps mysqli_connect_errno()/error() semantics. */
    function db_connect_mysqli_proc($profile)
    {
        $c = db_cred($profile);
        return mysqli_connect($c['host'], $c['user'], $c['pass'], $c['name']);
    }
}
