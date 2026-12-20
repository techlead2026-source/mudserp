
// Banking Trassections ===============

function load_baking_data(abc){
	
}
	  function total_payable_b(t_id,type,userid,bank,s_date,e_date,submit){
		$.ajax({    
			type: "GET",
			url: "ajax/bank_trasaction/total_payable_b.php?t_id="+t_id+"&type="+type+"&userid="+userid+"&bank="+bank+"&s_date="+s_date+"&e_date="+e_date+"&submit="+submit,             
			dataType: "html",                  
			success: function(data){                    
				$("#total_payable_b").html(data); 
				$("#total_payable_b").removeClass("loader");
			}
		});
	  }

	 
	  
	  function total_received_b(t_id,type,userid,bank,s_date,e_date,submit){
		$.ajax({    
			type: "GET",
			url: "ajax/bank_trasaction/total_received_b.php?t_id="+t_id+"&type="+type+"&userid="+userid+"&bank="+bank+"&s_date="+s_date+"&e_date="+e_date+"&submit="+submit,             
			dataType: "html",                  
			success: function(data){                    
				$("#total_received_b").html(data); 
				$("#total_received_b").removeClass("loader");
			}
		});
	  }
	  
	  function total_credit_b(t_id,type,userid,bank,s_date,e_date,submit){
		$.ajax({    
			type: "GET",
			url: "ajax/bank_trasaction/total_credit_b.php?t_id="+t_id+"&type="+type+"&userid="+userid+"&bank="+bank+"&s_date="+s_date+"&e_date="+e_date+"&submit="+submit,           
			dataType: "html",                  
			success: function(data){                    
				$("#total_credit_b").html(data); 
				$("#total_credit_b").removeClass("loader");
			}
		});
	  }
	  
	  function total_debit_b(t_id,type,userid,bank,s_date,e_date,submit){
		$.ajax({    
			type: "GET",
			url: "ajax/bank_trasaction/total_debit_b.php?t_id="+t_id+"&type="+type+"&userid="+userid+"&bank="+bank+"&s_date="+s_date+"&e_date="+e_date+"&submit="+submit,             
			dataType: "html",                  
			success: function(data){                    
				$("#total_debit_b").html(data); 
				$("#total_debit_b").removeClass("loader");
			}
		});
	  }

	  function banking_list(t_id,type,userid,bank,s_date,e_date,submit){
		$("#bank_trasections").removeClass("loader1");
		var empRecords = $('#bank_trasections').DataTable({
			"lengthChange": true,
			"processing":true,
			"serverSide":true,
			"order":[],
			"ajax":{
				url:"ajax/bank_trasaction/process.php?t_id="+t_id+"&type="+type+"&userid="+userid+"&bank="+bank+"&s_date="+s_date+"&e_date="+e_date+"&submit="+submit, 
				type:"POST",
				data:{action:'listEmp'},
				dataType:"json"
			},
			"columnDefs":[
				{
					"targets":[0, 6, 7],
					"orderable":false,
				},
			],
			"pageLength": 25
			
		});	
	  }

	/*
	setTimeout(function(){
		$("#bank_trasections").removeClass("loader1");
		var empRecords = $('#bank_trasections').DataTable({
			"lengthChange": true,
			"processing":true,
			"serverSide":true,
			"order":[],
			"ajax":{
				url:"ajax/bank_trasaction/process.php",
				type:"POST",
				data:{action:'listEmp'},
				dataType:"json"
			},
			"columnDefs":[
				{
					"targets":[0, 6, 7],
					"orderable":false,
				},
			],
			"pageLength": 25
			
		});	
	}, 100);
	*/	
	


// Banking Trassections #END ===============