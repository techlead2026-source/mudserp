<!DOCTYPE html>
<?php
include_once('chklogin.php');
     if ($val==1)
     {

/*********************************
 * BEGIN Company wise leadId
 *********************************/
 
//print_r($clead_id);
/*********************************
 * END Company wise leadId
 *********************************/
	  
 

	 ?>

<div class="modal-header buk-bg">
                      <button type="button" class="close" data-dismiss="modal" aria-label="Close" onclick="javascript:window.location.reload(true)"><span aria-hidden="true">&times;</span></button>
                      <h4 class="modal-title" id="myModalLabel">Prepared Salaries <?php echo $aaa = $_REQUEST['id']; ?> </h4>
                    </div>
                    <div class="modal-body">
                        <div class="table-scrollable">
                             <table border="1" class="table table-hover">
                     
                     
                            <tbody>
                                <?php
                        
                        $qrytrans="select * from salary where sno =$aaa";
                        $rstrans = mysql_query($qrytrans, $db) or die (mysql_error($db));

                      
                        $o=0;
                              while ($rowtrans = mysql_fetch_array($rstrans))
                        {
                            $qry_exp="select sno from employee where name='".$rowtrans['name']."' and company='".$_SESSION['company']."'";
                                $rs_exp=mysql_query($qry_exp) or die(mysql_error($db));
                                $row_exp=mysql_fetch_array($rs_exp);

                            echo"<tr>"; 
//
                           echo"<td>Edu. Allw.</td><td>".$rowtrans['ea']."</td><td>Transp.Allw.</td><td>".$rowtrans['ta']."</td></tr><tr>";
//
                            echo "<td>Incent.</td><td>".$rowtrans['incentive']."</td><td>Bonus</td><td>".$rowtrans['bonus']."</td></tr><tr>";
                                    echo "<td>PSS</td><td>".$rowtrans['pss']."</td><td>PF Deduct.</td><td  style='text-align:left;'>".$rowtrans['pf']."</td></tr><tr>";
                                echo"<td>ESI</td><td>".$rowtrans['esi']."</td><td>TDS/Tax Deduct.</td><td>".$rowtrans['tds']."</td></tr><tr><td>Other Deduct.</td><td>".$rowtrans['other']."</td>";
                                
                                echo"<td>NPL Deduct.</td><td>".$rowtrans['npl']."</td></tr>"
                                        . "<tr><td>Remark</td><td colspan='3'>".mb_substr($rowtrans['remark'],0,30)."</td>"; 
                                echo"</tr>";

                            
                        }
                        ?>
                            </tbody>
				    
                    </table>
                        </div>
                
				  

 

	</div>

<?php
}

	 ?>