<?php require_once __DIR__.'/../../../../mysql_compat.php'; /* PHP8 mysql_* compat */
class DBConnector
{
public static function connect()
{
$link=mysqli_connect("localhost","root","");
mysqli_select_db("hypatias_chat");
return $link;
}

}

?>