//------------ function "delbtn()" starts here --------------------userid // password /mobile //email
function delbtn(rowid,btnName)
    {   //-------------- for cancel Button
	  colid = rowid;
	  rowid = "row"+ rowid ;  //----- proper row id
	  row = $("#"+rowid);
	  //cancelBtn = "#cancel"+ colid ;  //----- cancel button name
	  deleteBtn = "#delbtn"+ colid ;  //----- delete button name
	  var yesnoRes = confirm("Are you sure to delete");
	   if(yesnoRes)
	    {
		 //-------- AJAX CALL TO UPDATE DADTABASE ----------------------------
		
			$.ajax({
			  url: 'manage_task_dlt.php',
			  type : 'POST', //the way you want to send datas to your URL
			  data: {datafor:'rowdelete',id : colid },                     
			  success : function(data)
			  { //probably this request will return anything, it'll be put in var "data"
				//$('body').html(data);                   
				if(data)
				{
					row.remove();  // -------Row delete
					alert(data);
                                        window.location="manage_task.php?p=1";
				}
				
			  }
		   }); 
			
		 //----------------End -------------------------------
	    }


    }


