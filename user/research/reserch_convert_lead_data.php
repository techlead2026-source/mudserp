<?php require_once __DIR__.'/../../mysql_compat.php'; /* PHP8 mysql_* compat */

$HOST = "localhost";
$USER = "gsumer";
$PASS = "Kp_Sumer@09876";

($db = mysql_connect($HOST, $USER, $PASS)) or die(mysql_error($db));
mysql_select_db("mudsborg", $db) or die(mysql_error($db));

$servername = "localhost";

//$username = "birkhera";
//$password = "Kp_G00d@210502";
$username = "gsumer";
$password = "Kp_Sumer@09876";
$dbname = "mudsborg";
// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

$params = $columns = $totalRecords = $data = array();

$qrytransv2 = "SELECT * FROM lead_research_convert   where lead_id = '".$_GET['id']."' and company_id = '".$_GET['company_id']."'  ";
                                    $rstransv2 = mysql_query($qrytransv2, $db) or die(mysql_error($db));
                                    $i = 1;   
                                    // $row = mysql_fetch_assoc($rstransv2);

                                    $data = [];
                                    $i = 1;
                                    while ($row = mysql_fetch_array($rstransv2)) {
                                      $data[$i] .= json_encode($row);
                                      $i++;
                                    }

                                    // print_r($data);
                                    echo json_encode($data); 

  ?>
