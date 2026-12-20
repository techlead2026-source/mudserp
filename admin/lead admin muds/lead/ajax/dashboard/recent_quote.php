
<?php

include_once('../../chklogin.php');
if ($val==1){
    $qry_news="select q_no, category, q_adder from lead_quotepro where company='".$_SESSION['company']."' order by sno desc limit 5";
    $rs_news=mysql_query($qry_news);
    echo '<ul class="todo-list ui-sortable" >';
    while($row_news=mysql_fetch_assoc($rs_news)){
        echo "<li>";
        echo '<span class="handle ui-sortable-handle">';
        echo '<i class="fa fa-ellipsis-v"></i>';
        echo '<i class="fa fa-ellipsis-v"></i>';
        echo '</span>';
        echo "<a href='quotation_list.php?p=1' style='text-decoration:none;'><b>Quotation No.</b>".$row_news['q_no'].", <b>Quotation for-</b>".$row_news['category']."<small class='label label-danger pull-right'><i class='fa fa-edit'></i>".$row_news['q_adder']."</small> </a></li>";
    }
    echo "</ul>";
 } else{
    echo '<ul class="todo-list ui-sortable" >';
        echo "<li><h4>Nothig Found</h4></li>";
    echo "</ul>";
 }

?>