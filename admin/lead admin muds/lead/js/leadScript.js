//------------------------ validation thru getjson -------------------------
var url = 'getAjax_lead.php';  // universal usr being called for ADD/UPDATE/DELETE
//++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++	
//+++++++++++++++++++++++++++++++++++ Editable FUNCTION ++++++++++++++++++++++++++++++++++++++++++++++++++	
	
	rem_name    = "";   rem_userid   = "";rem_contact =""; rem_email   = "";  rem_address    = "";
 
var rem_value = "";
//------------ function "editable()" starts here -------------------- cust_id // userid // mobile //email
 function editable(rowid,btnName) {
  colid = rowid;
  rowid = "row"+ rowid ;  //----- proper row id
  row = $("#"+rowid);
  
    proper_colname1  =  "td#ser_id"+colid ;  //----- service id --
    proper_colname2  =  "td#service"+colid ;  // service name --
    proper_colname3  =  "input#"+"category"+colid ;  // service category --
    proper_colname4  =  "input#"+"remark"+colid ;	 // service remark --
    	
     //**************** saving Data in to variables *****************
	
    rem_serviceid = row.children(proper_colname1).text();   //---- service id 
    rem_service   = row.children(proper_colname2).text();   //---- service name
    rem_category = $(proper_colname3).val();				//---- service category to be edited
    rem_remark = $(proper_colname4).val();   				//---- service remark to be edited
	
    var btnavlue = $( "#"+btnName).val();
    if(btnavlue == "Edit") //-------------- Checking Edit Button exists
    {
      var row = $("#"+rowid);
      row.find('input:text').removeAttr('readonly');
      $("#"+btnName).attr('value','Save');
      $("#"+btnName).html('<i class="fa fa-save"></i>');
      row.find('input:text').css("color","#555").css("background-color", "#fff").css("height", "29px").css("border","1px solid rgb(0,0,0,0.15)").css("outline","grey dashed thin");
      
    }
    else				  
    {
		//-------------- IF SAVE BUTTON IS CLICKED ... again capturing the last edited value
		//------- UPDATING DATA AFTER CLICK ON SAVE BUTTON----------userid // password /mobile //email
		    //serviceid = row.children(proper_colname1).text();   //---- service id 
			//service   = row.children(proper_colname2).text();   //---- service name
			//category = $(proper_colname3).val();				//---- service category to be edited
			remark = $(proper_colname4).val(); 					//---- service remark to be edited
		//-------- AJAX CALL TO UPDATE DADTABASE ----------------------------
		
			$.ajax({
			  url: url,
			  type : 'POST', //the way you want to send datas to your URL
			  data: {datafor:'rowupdate', remark: remark, },                     
			  success : function(data)
			  { //probably this request will return anything, it'll be put in var "data"
				//$('body').html(data);                   
				alert(data);
				// $('#Updateinfo').html("data");
				// $('#Updateinfo').delay(1000).fadein();
				// $('#Updateinfo').delay(1000).fadeOut();
			  }
		   });  
		//-------------------------------------------------------
	
    }

}
