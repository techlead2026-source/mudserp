<?php
include_once('chklogin.php');

if ($val == 1)
{
    $stage = intval($_POST['stage']);
	$selected = isset($_POST['selected']) ? $_POST['selected'] : ''; 
	
    $qrycat = "SELECT * FROM stage_status
               WHERE company_id='".$_SESSION['company_id']."'
               AND stage='".$stage."'
               ORDER BY id DESC";

    $rscat = mysql_query($qrycat) or die(mysql_error());

    echo '<option value="">Select Stage Status</option>';

    if(mysql_num_rows($rscat) > 0)
    {
        $row_cat = mysql_fetch_assoc($rscat);

        $df = json_decode($row_cat['text']);

        if(is_array($df))
        {
            foreach($df as $status)
            {
                 $sel = ($status == $selected) ? 'selected' : '';
				echo '<option value="'.$status.'" '.$sel.'>'.$status.'</option>';
            }
        }
    }
}
?>