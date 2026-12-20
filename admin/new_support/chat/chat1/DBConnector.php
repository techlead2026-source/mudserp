<?php require_once __DIR__.'/../../../../db_config.php'; require_once __DIR__.'/../../../../mysql_compat.php'; /* PHP8 mysql_* compat */
class DBConnector
{
public static function connect()
{
$link = db_connect_mysqli_proc('hypatias_chat__root');
return $link;
}

}

?>