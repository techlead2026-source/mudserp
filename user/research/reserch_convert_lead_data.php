<?php require_once __DIR__.'/../../db_config.php'; require_once __DIR__.'/../../mysql_compat.php'; /* PHP8 mysql_* compat */

$db = db_connect_legacy('mudsborg__gsumer');

$conn = db_connect_mysqli('mudsborg__gsumer');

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
