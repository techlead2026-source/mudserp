	//--- Delete Claim
    function claim_del(el,id)
	{
        id = id;
        $.confirm({
        	title: 'Confirm!',
        	content: 'Are you sure to delete !',
        	confirm: function()
        	{

        		$.ajax({
        			type: "POST",
        			url: "ajaxPages/claimAjax.php",
        			async: true,
        			data: {datafor:'xxYzc',id : id,},                     
        			dataType: "text",
        			success: function(mdata)
        			{             
        				//alert(mdata.length);
                        if(mdata == 1){
                        	$("tr#row"+el).remove();
                        	$.alert("tr#row"+el+" - Claim deleted.");
                        }else{
                        	$.alert('Oops, something went wrong,please try later.');
                        }
        				
        			}
        		}); 
        	},
        //cancel: function(){
        //  $.alert('Canceled!')
        //}
        });
    }
    //--- Edit Claim
    function edit(id)   {
        id = id;
        $.ajax({
	        type: "POST",
	        url: "ajaxPages/update_claim.php",
	        async: false,
	        data: {datafor:'ccZty',id : id, },                     
	        dataType: "text",
	        success: function(edata){             
		        var htmlData = '<form id="sendEmpEditForm" action="'+ edata +'" method="post" ><input name="q" type="text" value="'+ id +'" /></form>'; 
		        $('body').append(htmlData);
		            $('form#sendEmpEditForm').submit();
		    }
        });
    }

    //--- Date Calender Call JS 
    $(function() {
        $('#s_date').datepick({dateFormat: 'dd-mm-yyyy'});
        $('#e_date').datepick({dateFormat: 'dd-mm-yyyy'});
        $('#s_date').datepick();
        $('#e_date').datepick();
    
        $('.tydate').datepick({dateFormat: 'dd-mm-yyyy'});
        $('.tydate').datepick();
    });

	
//+++++++++++++++++++++++++++++++++++ NEW FUNCTION ++++++++++++++++++++++++++++++++++++++++++++++++++
rem_descrip    = "";   rem_tydate   = "";rem_amount =""; proper_descrip   = "";  proper_tydate    = ""; proper_amount    = "";
//------------ function "editable()" starts here -------------------- //--- empname, empcode, particulars, descrip, tydate, amount
 function editable(rowid,btnName,uid) {
  colid     = rowid;
  rowid     = "row"+ rowid ;      //----- proper row id
  cancelBtn = "#cancel"+ colid ;  //----- cancel button name
  deleteBtn = "#delbtn"+ colid ;  //----- delete button name
  
  proper_descrip = "input#"+"descrip"+colid ;
  proper_tydate  = "input#"+"tydate" +colid  ;
  proper_amount  = "input#"+"amount" +colid  ;
  proper_status  = "select#"+"status" +colid  ;
  //////////////// saving Data in to variables 
    var btnavlue = $( "#"+btnName).val();
	
    rem_descrip = $(proper_descrip).val();
    rem_tydate  = $(proper_tydate).val();
    rem_amount  = $(proper_amount).val();
    rem_status  = $(proper_status).val();
    
    if(btnavlue == "Edit") //-------------- Checking Edit Button exists
    {
      var row = $("#"+rowid);
      row.find('input:text').removeAttr('readonly');
      $("#"+btnName).attr('value','Save');
      $("#"+btnName).html('<i class="fa fa-save"></i>');
      row.find('input:text').css("color","#555").css("background-color", "#fff").css("height", "29px");
      row.find(deleteBtn).hide();
      row.find(cancelBtn).show();
    }
    else				  
    {
		//-------------- IF SAVE BUTTON BEING CLICKED
		//------- UPDATING DATA AFTER CLICK ON SAVE BUTTON---------- descrip, tydate, amount
		rem_descrip   = $(proper_descrip).val();// --- claim detail
		rem_tydate    = $(proper_tydate).val(); // --- claim date
        rem_amount    = $(proper_amount).val(); // --- claim amount
        rem_status    = $(proper_status).val(); // --- claim amount
		
		//-------- AJAX CALL TO UPDATE DADTABASE ----------------------------
			$.ajax({
			  url: 'ajaxPages/claimAjax.php',
			  type : 'POST', //the way you want to send datas to your URL
			  data: {datafor:'rowupdate',rowid : uid, descrip:rem_descrip,tydate:rem_tydate , amount: rem_amount, status: rem_status },                     
			  success : function(data)
			  { //probably this request will return anything, it'll be put in var "data"
				//$('body').html(data);                   
//				$.alert(data);
                $.alert('Claim updated successfully.');
			  }
		   });  
		//-------------------------------------------------------
	  //--------IF CANCEL BUTTON BEING CLICKED	
      var row = $("#"+rowid);
      row.find('input:text').attr( "readonly", "readonly" );
      $("#"+btnName).attr('value','Edit');
      $("#"+btnName).html('<i class="fa fa-pencil"></i>');
      row.find('input:text').css("border","0px").css("color","Black").css("padding","0px");
      row.find(cancelBtn).hide();
	  row.find(deleteBtn).show();
      //$(proper_colname4).val("===============");
    }

}


//--------IF CANCEL BUTTON BEING CLICKED	
function rowCancel(rowid,btnName)
    {   //-------------- for cancel Button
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
      //row.siblings().find('input:text').attr('disabled', true);
      //-----------setting existing value in input fields
      $(proper_amount).val(rem_descrip);
       $(proper_amount).val(rem_tydate);
        $(proper_amount).val(rem_amount);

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
			  url: 'update_customers.php',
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