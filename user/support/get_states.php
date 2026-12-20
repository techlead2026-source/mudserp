<?php 
include_once('chklogin.php');

 $country_name= $_GET['country'];

 echo $state_name="select * from all_states where country_name='$country_name'";
      $rs_states = mysqli_query($conn, $state_name) or die (mysqli_error($conn));

      $states_name = '<option value="">Select State</option>';
      while($row_states = mysqli_fetch_assoc($rs_states))
        {
            $states_name.='<option value="'.$row_states['state_name'].'">'.$row_states['state_name'].'</option>';
        } 
echo $states_name;

?>