<?php
/**
 * mysql_* compatibility layer for PHP 7+/8.x (ext/mysql was removed in PHP 7.0).
 * Maps the legacy mysql_* API onto mysqli so the existing code keeps working.
 * Safe to include many times (guarded). Do NOT edit callers; fix here.
 */
if (!function_exists('mysql_connect')) {

    // PHP 8.1+ makes mysqli throw exceptions by default; legacy code expects false/die().
    if (function_exists('mysqli_report')) {
        mysqli_report(MYSQLI_REPORT_OFF);
    }

    if (!defined('MYSQL_ASSOC')) define('MYSQL_ASSOC', 1);
    if (!defined('MYSQL_NUM'))   define('MYSQL_NUM', 2);
    if (!defined('MYSQL_BOTH'))  define('MYSQL_BOTH', 3);
    if (!defined('MYSQL_CLIENT_COMPRESS'))    define('MYSQL_CLIENT_COMPRESS', 32);
    if (!defined('MYSQL_CLIENT_SSL'))         define('MYSQL_CLIENT_SSL', 2048);
    if (!defined('MYSQL_CLIENT_INTERACTIVE')) define('MYSQL_CLIENT_INTERACTIVE', 1024);
    if (!defined('MYSQL_CLIENT_IGNORE_SPACE')) define('MYSQL_CLIENT_IGNORE_SPACE', 256);

    $GLOBALS['__mysql_compat'] = array('link' => null, 'connect_error' => '', 'connect_errno' => 0, 'closed' => new SplObjectStorage());

    function __mysql_compat_link($link = null)
    {
        $closed = $GLOBALS['__mysql_compat']['closed'];
        if ($link instanceof mysqli) {
            return $closed->contains($link) ? null : $link;
        }
        $l = $GLOBALS['__mysql_compat']['link'];
        return ($l instanceof mysqli && !$closed->contains($l)) ? $l : null;
    }

    function mysql_connect($server = null, $username = null, $password = null, $new_link = false, $client_flags = 0)
    {
        $st = &$GLOBALS['__mysql_compat'];
        if ($server === null || $server === '') {
            $server = ini_get('mysqli.default_host') ?: 'localhost';
        }
        $port = null;
        $socket = null;
        if (strpos($server, ':') !== false) {
            $parts = explode(':', $server, 2);
            if ($parts[1] !== '' && ctype_digit($parts[1])) {
                $server = $parts[0];
                $port = (int) $parts[1];
            } elseif ($parts[1] !== '') {
                $server = $parts[0];
                $socket = $parts[1];
            }
        }
        $username = ($username === null) ? (ini_get('mysqli.default_user') ?: '') : $username;
        $password = ($password === null) ? (ini_get('mysqli.default_pw') ?: '') : $password;

        $link = mysqli_init();
        $ok = @mysqli_real_connect($link, $server, $username, $password, '', $port ?: ((int) ini_get('mysqli.default_port') ?: 3306), $socket);
        if (!$ok) {
            $st['connect_error'] = mysqli_connect_error();
            $st['connect_errno'] = mysqli_connect_errno();
            trigger_error('mysql_connect(): ' . $st['connect_error'], E_USER_WARNING);
            return false;
        }
        $st['connect_error'] = '';
        $st['connect_errno'] = 0;
        $st['link'] = $link;
        return $link;
    }

    function mysql_pconnect($server = null, $username = null, $password = null, $client_flags = 0)
    {
        return mysql_connect($server, $username, $password, false, $client_flags);
    }

    function mysql_select_db($database_name, $link = null)
    {
        $l = __mysql_compat_link($link);
        return $l ? @$l->select_db($database_name) : false;
    }

    function mysql_set_charset($charset, $link = null)
    {
        $l = __mysql_compat_link($link);
        return $l ? @$l->set_charset($charset) : false;
    }

    function mysql_client_encoding($link = null)
    {
        $l = __mysql_compat_link($link);
        return $l ? $l->character_set_name() : false;
    }

    function mysql_query($query, $link = null)
    {
        $l = __mysql_compat_link($link);
        if (!$l) {
            return false;
        }
        try {
            return @$l->query($query);
        } catch (Throwable $e) {
            return false;
        }
    }

    function mysql_unbuffered_query($query, $link = null)
    {
        return mysql_query($query, $link);
    }

    function mysql_db_query($database, $query, $link = null)
    {
        if (!mysql_select_db($database, $link)) {
            return false;
        }
        return mysql_query($query, $link);
    }

    function mysql_real_escape_string($string, $link = null)
    {
        $l = __mysql_compat_link($link);
        $string = ($string === null) ? '' : (is_scalar($string) ? (string) $string : '');
        if (!$l) {
            return addslashes($string);
        }
        return $l->real_escape_string($string);
    }

    function mysql_escape_string($string)
    {
        return mysql_real_escape_string($string);
    }

    function mysql_error($link = null)
    {
        $l = __mysql_compat_link($link);
        if ($l) {
            return $l->error;
        }
        return $GLOBALS['__mysql_compat']['connect_error'];
    }

    function mysql_errno($link = null)
    {
        $l = __mysql_compat_link($link);
        if ($l) {
            return $l->errno;
        }
        return $GLOBALS['__mysql_compat']['connect_errno'];
    }

    function mysql_insert_id($link = null)
    {
        $l = __mysql_compat_link($link);
        return $l ? $l->insert_id : false;
    }

    function mysql_affected_rows($link = null)
    {
        $l = __mysql_compat_link($link);
        return $l ? $l->affected_rows : -1;
    }

    function mysql_num_rows($result)
    {
        return ($result instanceof mysqli_result) ? $result->num_rows : false;
    }

    function mysql_num_fields($result)
    {
        return ($result instanceof mysqli_result) ? $result->field_count : false;
    }

    function mysql_fetch_assoc($result)
    {
        if (!($result instanceof mysqli_result)) {
            return false;
        }
        $r = $result->fetch_assoc();
        return ($r === null) ? false : $r;
    }

    function mysql_fetch_row($result)
    {
        if (!($result instanceof mysqli_result)) {
            return false;
        }
        $r = $result->fetch_row();
        return ($r === null) ? false : $r;
    }

    function mysql_fetch_array($result, $result_type = MYSQL_BOTH)
    {
        if (!($result instanceof mysqli_result)) {
            return false;
        }
        $r = $result->fetch_array((int) $result_type);
        return ($r === null) ? false : $r;
    }

    function mysql_fetch_object($result, $class_name = 'stdClass', $params = null)
    {
        if (!($result instanceof mysqli_result)) {
            return false;
        }
        $r = ($params === null) ? $result->fetch_object($class_name) : $result->fetch_object($class_name, $params);
        return ($r === null) ? false : $r;
    }

    function mysql_fetch_field($result, $field_offset = null)
    {
        if (!($result instanceof mysqli_result)) {
            return false;
        }
        if ($field_offset !== null) {
            $result->field_seek((int) $field_offset);
        }
        return $result->fetch_field();
    }

    function mysql_field_name($result, $field_offset)
    {
        if (!($result instanceof mysqli_result)) {
            return false;
        }
        $f = $result->fetch_field_direct((int) $field_offset);
        return $f ? $f->name : false;
    }

    function mysql_result($result, $row, $field = 0)
    {
        if (!($result instanceof mysqli_result)) {
            return false;
        }
        if (!@$result->data_seek((int) $row)) {
            return false;
        }
        $r = $result->fetch_array(MYSQLI_BOTH);
        if (!$r) {
            return false;
        }
        if (is_string($field) && !array_key_exists($field, $r) && strpos($field, '.') !== false) {
            $field = substr($field, strrpos($field, '.') + 1);
        }
        return array_key_exists($field, $r) ? $r[$field] : false;
    }

    function mysql_data_seek($result, $row_number)
    {
        return ($result instanceof mysqli_result) ? @$result->data_seek((int) $row_number) : false;
    }

    function mysql_free_result($result)
    {
        if ($result instanceof mysqli_result) {
            $result->free();
            return true;
        }
        return false;
    }

    function mysql_close($link = null)
    {
        $l = __mysql_compat_link($link);
        if (!$l) {
            return false;
        }
        $ok = @$l->close();
        $GLOBALS['__mysql_compat']['closed']->attach($l);
        if ($GLOBALS['__mysql_compat']['link'] === $l) {
            $GLOBALS['__mysql_compat']['link'] = null;
        }
        return $ok;
    }

    function mysql_ping($link = null)
    {
        $l = __mysql_compat_link($link);
        return $l ? @$l->ping() : false;
    }

    function mysql_get_server_info($link = null)
    {
        $l = __mysql_compat_link($link);
        return $l ? $l->server_info : false;
    }

    function mysql_thread_id($link = null)
    {
        $l = __mysql_compat_link($link);
        return $l ? $l->thread_id : false;
    }
}

/* ---------------------------------------------------------------------------
 * PHP 8 helpers (safe on older PHP too; each one is function_exists-guarded)
 * ------------------------------------------------------------------------- */
if (!function_exists('is_countable')) {
    function is_countable($value)
    {
        return is_array($value) || $value instanceof Countable;
    }
}

if (!function_exists('php8_count')) {
    /**
     * Drop-in for count()/sizeof() with the PHP 5/7 behaviour:
     * PHP 8 throws TypeError for count(null|false|string|int); legacy code relied on
     * count(null)=0 and count(scalar)=1.
     */
    function php8_count($value, $mode = 0)
    {
        if (is_array($value) || $value instanceof Countable) {
            return count($value, $mode);
        }
        return ($value === null) ? 0 : 1;
    }
}
