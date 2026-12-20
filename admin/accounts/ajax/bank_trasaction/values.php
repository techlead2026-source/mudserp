<?php require_once __DIR__.'/../../../../mysql_compat.php'; /* PHP8 mysql_* compat */

require('../config.php');
class Emp extends Dbconfig {	
    protected $hostName;
    protected $userName;
    protected $password;
	protected $dbName;
	private $empTable = 'bank_trans';
	private $dbConnect = false;
    public function __construct(){
        if(!$this->dbConnect){ 		
			$database = new dbConfig();            
            $this -> hostName = $database -> serverName;
            $this -> userName = $database -> userName;
            $this -> password = $database ->password;
			$this -> dbName = $database -> dbName;			
            $conn = new mysqli($this->hostName, $this->userName, $this->password, $this->dbName);
            if($conn->connect_error){
                die("Error failed to connect to MySQL: " . $conn->connect_error);
            } else{
                $this->dbConnect = $conn;
            }
        }
    }
	private function getData($sqlQuery) {
		$result = mysqli_query($this->dbConnect, $sqlQuery);
		if(!$result){
			die('Error in query: '. mysqli_error());
		}
		$data= array();
		while ($row = mysqli_fetch_array($result, MYSQL_ASSOC)) {
			$data[]=$row;            
		}
		return $data;
	}
	private function getNumRows($sqlQuery) {
		$result = mysqli_query($this->dbConnect, $sqlQuery);
		if(!$result){
			die('Error in query: '. mysqli_error());
		}
		$numRows = mysqli_num_rows($result);
		return $numRows;
	}   	
	public function empList($strt_date, $end_date, $company, $userid,$bank,$type,$t_id,$submit){
		if($submit == "search"){
			$aaa="and date between '".$strt_date."' and '".$end_date."' and name like '%".$userid."%' and bank like '%". $bank."%' and t_type like '". $type."%' and c_id like '%".$t_id."%' ";   
		} else {
			$aaa="and date between '".$strt_date."' and '".$end_date."' ";
		}	
		
		$sqlQuery = "SELECT * FROM ".$this->empTable ." where (credit <> 0 or debit <> 0 or tds <> 0) and company='".$_SESSION['company']."' ";
		if(!empty($_POST["search"]["value"])){
			$sqlQuery .= ' AND (sno LIKE "%'.$_POST["search"]["value"].'%" ';
			$sqlQuery .= ' OR t_type LIKE "%'.$_POST["search"]["value"].'%" ';			
			$sqlQuery .= ' OR bank LIKE "%'.$_POST["search"]["value"].'%" ';
			$sqlQuery .= ' OR p_mode LIKE "%'.$_POST["search"]["value"].'%" ';
			$sqlQuery .= ' OR draft LIKE "%'.$_POST["search"]["value"].'%" ';
			$sqlQuery .= ' OR c_id LIKE "%'.$_POST["search"]["value"].'%" ';
			$sqlQuery .= ' OR date LIKE "%'.$_POST["search"]["value"].'%" ';
			$sqlQuery .= ' OR tds LIKE "%'.$_POST["search"]["value"].'%" ';
			$sqlQuery .= ' OR debit LIKE "%'.$_POST["search"]["value"].'%" ';
			$sqlQuery .= ' OR name LIKE "%'.$_POST["search"]["value"].'%" ';
			$sqlQuery .= ' OR service LIKE "%'.$_POST["search"]["value"].'%") ';			
		}
		if(!empty($_POST["order"])){
			$sqlQuery .= 'ORDER BY '.$_POST['order']['0']['column'].' '.$_POST['order']['0']['dir'].' ';
		} else {
			$sqlQuery .= " $aaa order by date ASC ";
		}
		if($_POST["length"] != -1){
			$sqlQuery .= 'LIMIT ' . $_POST['start'] . ', ' . $_POST['length'];
		}
		
		$result = mysqli_query($this->dbConnect, $sqlQuery);
		$numRows = mysqli_num_rows($result);
		
		$sqlQueryTotal = "SELECT * FROM ".$this->empTable ." where (credit <> 0 or debit <> 0 or tds <> 0) and company='".$_SESSION['company']."' $aaa ";
		$resultTotal = mysqli_query($this->dbConnect, $sqlQueryTotal);
		$numRowsTotal = mysqli_num_rows($resultTotal);
		
		$employeeData = array();	
		while( $employee = mysqli_fetch_assoc($result) ) {		
			$closing = "0";
			$empRows = array();			
			$empRows[] = $employee['t_type'];
			$empRows[] = $employee['c_id'];
			$empRows[] = $employee['bank'];	
			$empRows[] = date('d-m-Y',strtotime($employee['date']));
			$empRows[] = $employee['p_mode'];
			$empRows[] = "<span data-toggle='tooltip' data-placement='top' title='".$employee['draft']."'>" .substr($employee['draft'],0, 15). "</span>";	
			if($employee['t_type'] == 'Sale-TDS'){
				$empRows[] = round($employee['tds'],2);
			} else {
				$empRows[] = round($employee['credit'],2);
			}
			$empRows[] = round($employee['debit'],2);
			if($employee['t_type'] == 'Sale-TDS'){
				$credit_val = (int) $employee['tds'];
			} else {
				$credit_val = (int) $employee['credit'];
			}
			$debit_val = (int) $employee['debit'];
			$closing1 = ( $credit_val - $debit_val );
			$closing += $closing1;
			$empRows[] = round($closing,2);
			$empRows[] = $employee['service'];				
			$empRows[] = $employee['name'];
			$empRows[] = "<a href=dlt_banking_log.php?id=".$employee['c_id']."&p=".$_REQUEST['p']."><span class='btn btn-default btn-xs fa fa-trash'></span></a>";
			$employeeData[] = $empRows;
		}
		$output = array(
			"draw"	=>	intval($_POST["draw"]),			
			"iTotalRecords"	=> 	$numRows,
			"iTotalDisplayRecords"	=>  $numRowsTotal,
			"data"	=> 	$employeeData
		);
		echo json_encode($output);
	}
	
	
}
?>