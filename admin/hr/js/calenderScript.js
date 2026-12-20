//--- Date Calender Call JS 
    $(function() {
        $('#s_date').datepick({dateFormat: 'dd-mm-yyyy'});
        $('#e_date').datepick({dateFormat: 'dd-mm-yyyy'});
        $('#s_date').datepick();
        $('#e_date').datepick();
    
        $('.tydate').datepick({dateFormat: 'dd-mm-yyyy'});
        $('.tydate').datepick();
    });


		function emp_edit(id)
		{
		  emp_id = id;
		  $.ajax({
		   type: "POST",
		   url: "ajaxPages/emp_edit.php",
		   async: false,
		   data: {datafor:'ccZty',emp_id : emp_id, },                     
		   dataType: "text",
		   success: function(edata){             
				var htmlData = '<form id="sendEmpEditForm" action="'+ edata +'" method="post" ><input name="q" type="text" value="'+ emp_id +'" /></form>';	
				$('body').append(htmlData);
				$('form#sendEmpEditForm').submit();
			}
			}); 

		}


//+++++++++++++++++++++++++++++++++++ NEW FUNCTION ++++++++++++++++++++++++++++++++++++++++++++++++++	
	rem_sdate    = "";   rem_edate   = ""; rem_comment    =""; rem_rdayz   = "";
	proper_sdate = "";  proper_edate = ""; proper_comment = ""; 
 
//------------ function "editable()" starts here -------------------- userid // password /mobile //email
function editable(rowid,btnName,uid)
{
		colid     = rowid;
		rowid     = "row"+ rowid ;      //----- proper row id
		cancelBtn = "#cancel"+ colid ;  //----- cancel button name
		deleteBtn = "#delbtn"+ colid ;  //----- delete button name

		proper_sdate   = "input#" + "sdate"   + colid ;
		proper_edate   = "input#" + "edate"   + colid  ;
		proper_comment = "input#" + "comment" + colid  ;


		//////////////// saving Data in to variables 
		rem_rdayz    = $("td#rdayz"+colid).text();
		var btnavlue = $( "#"+btnName).val();

		rem_sdate   = $(proper_sdate).val();
		rem_edate   = $(proper_edate).val();
		rem_comment = $(proper_comment).val();

		//var diff_hour = diff(rem_sdate, rem_edate);
		//alert(rem_rdayz);
		//document.getElementById(proper_colname5).innerHTML=diff_hour;

		if(btnavlue == "Edit") //-------------- Checking Edit Button exists
		{
			var row = $("#"+rowid);
			row.find('input').removeAttr('readonly');
			$("#"+btnName).attr('value','Save');
			$("#"+btnName).html('<i class="fa fa-save"></i>');
			row.find('input:text').css("color","#555").css("background-color", "#fff").css("height", "29px");
			row.find(deleteBtn).hide();
			row.find(cancelBtn).show();
		}else{
        	$.ajax({
			  url: 'ajaxPages/leave_del.php',
			  type : 'POST', //the way you want to send datas to your URL
			  data: {datafor:'lvUp',rowid : uid, sdate:rem_sdate,edate:rem_edate , comment: rem_comment, },                     
			  success : function(data)
			  { //probably this request will return anything, it'll be put in var "data"
				//$('body').html(data);                   
				//alert(data);
                if(data == 1){
					$.alert("leave calender has been updated <br />successfully !");
					location.reload();
			       }
				else {$.alert("Oops , something went wrong. <br /> Please try later.");location.reload();}
			  }
		   });
        	//--------IF SAVE BUTTON BEING CLICKED	
      		var row = $("#"+rowid);
      		row.find('input:text').attr( "readonly", "readonly" );
      		$("#"+btnName).attr('value','Edit');
      		$("#"+btnName).html('<i class="fa fa-pencil"></i>');
      		row.find('input:text').css("border","0px").css("color","Black").css("padding","0px");
      		row.find(cancelBtn).hide();
	  		row.find(deleteBtn).show();
        }
		/*
		$.confirm({
			title: 'Oops !',
			content: 'You can`t edit another record while already editing',
		});
        */
}

//--- calculate total leave 
function diff(start, end) 
{
	start = start.split(":");
	end = end.split(":");
	var startDate = new Date(0, 0, 0, start[0], start[1], 0);
	var endDate = new Date(0, 0, 0, end[0], end[1], 0);
	var diff = endDate.getTime() - startDate.getTime();
	var hours = Math.floor(diff / 1000 / 60 / 60);
	diff -= hours * 1000 * 60 * 60;
	var minutes = Math.floor(diff / 1000 / 60,2);

	return (hours < 9 ? "0" : "") + hours + ":" + (minutes < 9 ? "0" : "") + minutes;
	//return (hours < 9 ? "0" : "") + parseInt(hours+1);
}

//--------IF CANCEL BUTTON BEING CLICKED	
function rowCancel(rowid,btnName)
{  
	colid = rowid;
	rowid = "row"+ rowid ;
	var row = $("#"+rowid);
	row.find('input:text').removeAttr('readonly');
	row.find('input:text').attr( "readonly", "readonly" );
	$("#"+btnName).attr('value','Edit');
	$("#"+btnName).html('<i class="fa fa-pencil"></i>');
	row.find('input:text').css("border","0px").css("color","Black").css("padding","0px");

	row.find(cancelBtn).hide();
	row.find(deleteBtn).show();
	//-----------setting existing value in input fields
	$(proper_sdate).val(rem_sdate);
	$(proper_edate).val(rem_edate);
	$(proper_comment).val(rem_comment);
	// $(proper_colname4).val(rem_email);
} 
	//------------ function "delbtn()" starts here --------------------userid // password /mobile //email
function delbtn(rowid,btnName)
    {   //-------------- for cancel Button
	  colid = rowid;
	  rowid = "row"+ rowid ;  //----- proper row id
	  row = $("#"+rowid);
	  //cancelBtn = "#cancel"+ colid ;  //----- cancel button name
	  deleteBtn = "#delbtn"+ colid ;  //----- delete button name
	  var yesnoRes = confirm("are you sure to delete");
	   if(yesnoRes)
	    {
		 //---Capturing Edited Data ---------------------
		 proper_colname1 = "input#"+"userid"+colid ;
		   proper_colname2 = "input#"+"password"+colid ;
			proper_colname3 = "input#"+"mobile"+colid ;
			 proper_colname4 = "input#"+"email"+colid ;
			 rem_cusid    = $("#cus_id"+colid).html(); // --- customer id 
			 rem_userid   = $(proper_colname1).val();
			rem_password = $(proper_colname2).val();
		   rem_mobile   = $(proper_colname3).val();
		  rem_email    = $(proper_colname4).val();
		 //-------End ----------------------------
		 //alert(rem_email);
		 //-------- AJAX CALL TO UPDATE DADTABASE ----------------------------
		
		
			$.ajax({
			  url: 'update_attendance.php',
			  type : 'POST', //the way you want to send datas to your URL
			  data: {datafor:'rowdelete',cus_id : rem_cusid,userid:rem_userid,password:rem_password , mobile: rem_mobile, email: rem_email, },                     
			  success : function(data)
			  { //probably this request will return anything, it'll be put in var "data"
				//$('body').html(data);                   
				if(data)
				{
					row.remove();  // -------Row delete
					alert(data);
				}
				
				// $('#Updateinfo').html("data");
				// $('#Updateinfo').delay(1000).fadein();
				// $('#Updateinfo').delay(1000).fadeOut();
			  }
		   }); 
			
		 //----------------End -------------------------------
	    }


    }
