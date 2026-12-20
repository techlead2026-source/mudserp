
var url = 'getAjax_userSecurity.php';  // universal usr being called for ADD/UPDATE/DELETE
	
	
//#########################################  USABLE FUNCTION ###################################################################
//****************************************
//		function for update user security
//**************************************
function securityUpdate(rowid,btnName)
    {   //-------------- for cancel Button
		colid = rowid;
		rowid = "row"+ rowid ;  //----- proper row id
		row = $("#"+rowid);
		//alert("row No "+colid+" is to deleted ");
		//cancelBtn = "#cancel"+ colid ;  //----- cancel button name
		deleteBtn = "#delbtn"+ colid ;  //----- delete button name

		proper_colname1  =  "#usersno"+colid;   			 //----- user sno  --
		proper_colname2  =  "td#userid"+colid ; 			 //----- user userid --
		proper_colname3  =  "input#"+"account"+colid ;       //----- Account Security status --
		proper_colname4  =  "input#"+"lead"+colid ;   		//----- Lead Security status --
		proper_colname5  =  "input#"+"support"+colid ;  			//----- Support Security status --
		proper_colname6  =  "input#"+"task"+colid ; 			//----- Task Security status --
		proper_colname7  =  "input#"+"hr"+colid ; 			//----- HR Security status --
		proper_colname8  =  "input#"+"task_m"+colid ; 			//----- HR Security status --
		  
	   		  //alert(" You Choosed to delete : " + yesnoRes);
			 //**************** saving Data in to variables *****************
			
			usersno  =  $(proper_colname1).html();  				 //---- user usersno not to be edited
			userid   =  row.children(proper_colname2).text();		 //---- user userid not to be edited  
			account  =  $(proper_colname3).val();   				 //---- user rights** not to be edited  **
			lead 	 =  $(proper_colname4).val();   				 //---- user manager** not to be edited  **			
			support	 =  $(proper_colname5).val();   				 //---- user password** not to be edited **
			task	 =  $(proper_colname6).val();   				 //---- user mobile** not to be edited  **
			hr	     =  $(proper_colname7).val();   				 //---- user email** not to be edited  **
			task_m	     =  $(proper_colname8).val();   				 //---- user email** not to be edited  **
		
		    //-------- AJAX CALL TO UPDATE DADTABASE ----------------------------
			//usersno // userid // account // lead // support // task // hr
				$.ajax({
				   type: "POST",
				   url: url,
				   async: false,
				   data: {datafor:'user_security',usersno : usersno, userid : userid, account: account, lead : lead, support : support , task: task, hr : hr, task_m : task_m },                     
				   dataType: "json",
				   success: function(usdata)
				    {             
						//alert(mdata.length);
						
						
						// form userid validation---------------------
						
						if(usdata[0] == 1){		
							alert("Please try later .");							
						}
						//---- FORM SUBMISSION----------------					
						if( usdata[0] == 2) {
							alert("User ("+ userid +") oiuhygfdx access updated."); 
							window.location = "user_security.php?p=1"; 
						}
						
						
						
				    }
				});
		 //----------------End -------------------------------
	   
			

    }

	//*******************************************************************************************
	//####################################### LEAD LEVEL PAGE ###################################
	//*******************************************************************************************
	

	function validateLevel(leadstatus){
		statusid    = $("select#"+leadstatus);
		statusValue = $("select#"+leadstatus).val();
		//----- CHECKING IF NO ONE CKECKBOX IS SELECED ---------------
		var errorXY = "";
		
		var checked = $('#leveltable tbody tr input:checked').length > 0;
		if (!checked){
				$('#span_leadcheck').show("3000"); errorXY = true;
		}
		else
		{
			$('#span_leadcheck').hide("6000");   errorXY = false;
		
			if(statusValue){
				$('#span_leadlevel').hide("6000");
				var tableId = "table#tableName tr td ";
				var favorite = [];
				$.each($("input[name='leadlevel']:checked"), function(){            
					favorite.push($(this).val());
				});
				countbox = favorite.length;
				var i = 1;
				var occurs = [];
				while(i <= countbox)
				{
					var j = i;
					occurs[i] = favorite[j-1];
					i++;
				}
				//**************AJAX CALL---------------------------
				//alert(occurs[1]);
				 $.ajax({
				  url: url,
				  type : 'POST', //the way you want to send datas to your URL
				  data: {datafor:'leadUpdate',usersno :occurs, user_type : statusValue, },                     
				  success : function(leveldata)
				  {                  
					if(leveldata)
					{
						alert(leveldata);
						window.location = "user_security.php?p=1&tab=2"; 
						//$("a#leadmanagerTab").click();
					}
				  }
				}); 
			
			}
			else{
				$('#span_leadlevel').show("3000");
				statusid.focus() ;
			}
		}
		
	}

	
	function validateSupportLevel(depart,escLevel){
		departid      = $("select#"+depart);
		departValue   = departid.val();
		escalateid    = $("select#"+escLevel);
		escalateValue = escalateid.val();
		
		//alert(" department : " + departValue + "& Escalation level : " + escalateValue);
		var seterror = new Array();
		if(!departValue){
			$('#span_departlevel').show("3000");
			departid.focus() ;	seterror[1] = true;
		}
		else{
			$('#span_departlevel').hide("2000");
			seterror[1] = false;
		}
		if(!escalateValue){
			$('#span_esclevel').show("3000");
			escalateid.focus() ;   seterror[2] = true;
		}
		else{
			$('#span_esclevel').hide("6000");
			seterror[2] = false;
		}
		//----- CHECKING IF NO ONE CKECKBOX IS SELECED ---------------
			var checked = $('#tableforsupport tbody tr input:checked').length > 0;
			if (!checked){
				$('#span_countcheck').show("3000"); seterror[3] = true;
			}
			else{
				$('#span_countcheck').hide("6000");   seterror[3] = false;
			}
		
		
		if(seterror['1'] != true && seterror['2'] != true && seterror['3'] != true ) { //
			//alert("All Right !");
			var favorite = [];
				$.each($("input[name='supportlevel']:checked"), function(){            
					favorite.push($(this).val());
				});
				countbox = favorite.length;
				var i = 1;
				var occurs = [];
				while(i <= countbox)
				{
					var j = i;
					occurs[i] = favorite[j-1];
					i++;
				}
			//**************AJAX CALL---------------------------
			//alert(occurs[1]);
			 $.ajax({
			  url: url,
			  type : 'POST', //the way you want to send datas to your URL
			  data: {datafor:'supportUpdate',usersno :occurs, department : departValue, esc_lvl : escalateValue, },                     
			  success : function(leveldata)
			  {                  
				if(leveldata)
				{
					alert(leveldata);
					window.location = "user_security.php?p=1&tab=3"; 
					//$("a#leadmanagerTab").click();
				}
			  }
		    }); 
			
			
		}
		
		
	}