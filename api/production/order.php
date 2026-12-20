<?php
    require_once('../../config.php');
    header("Content-Type: application/json;charset=utf-8"); 
    $company_id=$_REQUEST['company_id'];
    $qryOrder="select * from track_order where company_id='".$company_id."'";
    $rsOrd = mysql_query($qryOrder) or die (mysql_error($db));
    $order = array();
    while($rowOrd = mysql_fetch_assoc($rsOrd))
    {
      $order[] = array(
                    'sno'=>$rowOrd['sno'],
                    'order_id'=>$rowOrd['order_id'],
                    'distributor'=>$rowOrd['distributor'],
                    'product'=>$rowOrd['product'],
                    'category'=>$rowOrd['category'],
                    'quantity'=>$rowOrd['quantity'],
                    'model_no'=>$rowOrd['model_no'],
                    'date'=>$rowOrd['date'],
                    'remark'=>$rowOrd['remark'],
                    'company'=>$rowOrd['company'],
                    'status'=>$rowOrd['status'],
                    'price'=>$rowOrd['price'],
                    'balance'=>$rowOrd['balance'],
                    'user_id'=>$rowOrd['user_id'],
                    'ins_date'=>$rowOrd['ins_date'],
                    'warehouse'=>$rowOrd['warehouse']
                );
    }
    echo json_encode($order);

?>