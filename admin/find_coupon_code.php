<?php
  include_once('chklogin.php');
  if ($val == 1) { 

    $return_arr = array();

      // Find Qty in Open Stock 
      $date1 = date('Y-m-d');
      $sql = "SELECT * FROM tbl_coupon WHERE name = '".$_POST['c_code']."' AND (s_date <= '".$date1."' AND e_date >= '".$date1."')";
      $sqlRun = mysql_query($sql) or die (mysql_error($db));
      
      if(mysql_num_rows($sqlRun) > 0){
        while($row = mysql_fetch_assoc($sqlRun)){
          $id = $row['id'];
          $name = $row['name'];
          $dis_type = $row['dis_type'];
          $amount = $row['amount'];

          $return_arr[] = array("id" => $id,
                    "name" => $name,
                    "dis_type" => $dis_type,
                    "amount" => $amount);
        }
      } else {
        $return_arr[] = array("id" => "",
                    "name" => "",
                    "dis_type" => "",
                    "amount" => "");
      }

      // Encoding array in JSON format
      echo json_encode($return_arr);
?>
 
  
        
        


<?php } ?>


