 <!DOCTYPE html>
<meta http-equiv="content-type" content="text/html;charset=UTF-8" />
<head>
<meta charset="utf-8" />
<title>Complaint Handling System</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no" />
<meta content="" name="description" />
<meta content="" name="author" />
<!-- BEGIN PLUGIN CSS -->
<link href="assets/plugins/pace/pace-theme-flash.css" rel="stylesheet" type="text/css" media="screen" />
<link href="assets/plugins/jquery-slider/css/jquery.sidr.light.css" rel="stylesheet" type="text/css" media="screen" />
<!-- END PLUGIN CSS -->
<!-- BEGIN CORE CSS FRAMEWORK -->
<link href="assets/plugins/bootstrap/css/bootstrap.min.css" rel="stylesheet" type="text/css" />
<link href="assets/plugins/bootstrap/css/bootstrap-responsive.min.css" rel="stylesheet" type="text/css" />
<link href="assets/plugins/font-awesome/css/font-awesome.css" rel="stylesheet" type="text/css" />
<link href="assets/css/animate.min.css" rel="stylesheet" type="text/css" />
<!-- END CORE CSS FRAMEWORK -->
<!-- BEGIN CSS TEMPLATE -->
<link href="assets/css/style.css" rel="stylesheet" type="text/css" />
<link href="assets/css/responsive.css" rel="stylesheet" type="text/css" />
<link href="assets/css/custom-icon-set.css" rel="stylesheet" type="text/css" />
<link rel="stylesheet" href="css/pikaday.css">
<link rel="stylesheet" href="css/site.css">
<!-- END CSS TEMPLATE -->
<script src="ajax_directory.js"   type="text/javascript"></script>
<script language="javascript" type="text/javascript">
	function reloadPage(per_page)
		{
			location.href	=	'list_complaint_booking.php?perpage='+per_page
		}
	function deleteUnitConfirm(str)
		{	
		
			var r=confirm("Are you sure to delete this record?");
			if (r==true)
			{
				window.location = str;
			}
		}
</script>
</head>
<!-- BEGIN BODY -->
<body class="">
<!-- BEGIN HEADER -->
<div class="header navbar navbar-inverse"> 
  <!-- BEGIN TOP NAVIGATION BAR -->
  <div class="navbar-inner">
	<div class="header-seperation"> 
		<ul class="nav pull-left notifcation-center" id="main-menu-toggle-wrapper" style="display:none">	
		 <li class="dropdown"><a id="main-menu-toggle" href="#main-menu" class=""> <div class="iconset top-menu-toggle-white"></div> </a>          </li>	
		</ul>
      <!-- BEGIN LOGO -->	
      <a href="dashboard.php"><img src="assets/img/logo.png" class="logo" data-src="assets/img/logo.png" data-src-retina="assets/img/logo2x.png" /></a>
      <!-- END LOGO --> 
    </div>
      <!-- END RESPONSIVE MENU TOGGLER --> 
    <div class="header-quick-nav"> 
      <!-- BEGIN TOP NAVIGATION MENU -->
	  <div class="pull-left"> 
		  <ul class="nav quick-section">
			<li class="quicklinks"> <a href="#" class="" id="layout-condensed-toggle"><div class="iconset top-menu-toggle-dark"></div> </a> </li>
            <li style="margin-left:320px;font-weight:bold; font-size:20px; color:#2775ea;text-transform:uppercase;">Command Hospital - Airforce Bangalore</li>        
		  </ul>
		  <!--<ul class="nav quick-section">
			<div class="input-prepend inside search-form no-boarder">
				<span class="add-on"> <a href="#" class=""><div class="iconset top-search"></div></a></span>
				 <input name="" type="text" class="no-boarder " placeholder="Search Dashboard" style="width:250px;" />
			</div>
		  </ul>-->
	  </div>
	 <!-- END TOP NAVIGATION MENU -->
	 <!-- BEGIN CHAT TOGGLER -->
      <div class="pull-right"> 
		<div class="chat-toggler">	
				<a href="#" class="dropdown-toggle" id="my-task-list" data-placement="bottom" data-content='
						' data-toggle="dropdown" >
					<div class="user-details"> 
						<div class="username">
							<span class="bold">&nbsp;&nbsp;</span>									
						</div>						
					</div> 
					
				</a>						
				<div class="profile-pic"> 
					<img alt="" src="assets/img/profiles/avatar_small.jpg" data-src="assets/img/profiles/avatar_small.jpg" data-src-retina="assets/img/profiles/avatar_small2x.jpg" width="35" height="35" /> 
				</div>       			
			</div>
		 <ul class="nav quick-section ">
			<li class="quicklinks"> 
				<a data-toggle="dropdown" class="dropdown-toggle  pull-right" href="#">						
					<div class="iconset top-settings-dark "></div> 	
				</a>
				<ul class="dropdown-menu  pull-right" role="menu" aria-labelledby="dropdownMenu">
                  <li><a href="logout.php"><i class="icon-off"></i>&nbsp;&nbsp;Log Out</a></li>
               </ul>
			</li> 
	</ul>
      </div>
	   <!-- END CHAT TOGGLER -->
      </div> 
      <!-- END TOP NAVIGATION MENU --> 
   
  </div>
  <!-- END TOP NAVIGATION BAR --> 
</div>

<!-- END HEADER --> 
<!-- BEGIN CONTAINER -->
<div class="page-container row-fluid"> 
  <!-- BEGIN SIDEBAR -->
  <div class="page-sidebar" id="main-menu">
  <!-- BEGIN MINI-PROFILE -->
   <!-- END MINI-PROFILE -->  
   <!-- BEGIN SIDEBAR MENU -->	
    <ul>	
      <li class="start active "> <a href="dashboard.php"> <i class="icon-custom-home"></i> <span class="title">Dashboard</span> <span class="selected"></span> </a> </li>
	      
      <li class=""> <a href="javascript:;"> <i class="icon-custom-ui"></i> <span class="title">Transaction</span> <span class="arrow open"></span> </a>
	  
	   <ul class="sub-menu" style="display:block">
	     		 		  		  		  		  		   		   
		   		              
          
		   <!--<li> <a href="list_occupant.php?cs=1"> Edit Occupant </a> </li>-->
		   		    			        </ul>
      </li>
	  
	  <li class=""> <a href=""> <i class="icon-custom-form"></i> <span class="title">Reports</span> <span class="arrow "></span> </a>
        <ul class="sub-menu" >
		
		   
		  

		  		   		  		  		  
		 <!--  		    -->
			 				
				
       </ul>
      </li> 
	  
      <li class=""> <a href="javascript:;"> <i class="icon-custom-portlets"></i> <span class="title">Masters</span> <span class="arrow "></span> </a>
       <ul class="sub-menu" >
		 
		<!---->
        				
                		                						<!---->
		
				
		
		
		
				        
		
        </ul>
      </li>
      <li class=""> <a href="javascript:;"> <i class="icon-custom-thumb"></i> <span class="title">Users</span> <span class="arrow "></span> </a>
       <ul class="sub-menu">
		 <li> <a href="chanage_password.php">Change Password</a> </li>
        </ul>
        
      </li>
     
    </ul>
    <!-- END SIDEBAR MENU --> 
	  </div>
   <div class="footer-widget">		
	<div class="progress transparent progress-success progress-small no-radius no-margin">
		<div data-percentage="79%" class="bar animate-progress-bar"></div>		
	</div>
	<div class="pull-right">
		<div class="details-status">
		<span data-animation-duration="560" data-value="86" class="animate-number"></span>%
	</div>	
	<a href="login.html"><i class="icon-off"></i></a></div>
  </div>

  <!-- END SIDEBAR --> 
  <!-- BEGIN PAGE CONTAINER-->
  <div class="page-content"> 
    <!-- BEGIN MODEL-->
    <div id="portlet-config" class="modal hide">
      <div class="modal-header">
        <button data-dismiss="modal" class="close" type="button"></button>
        <h3>Widget Settings</h3>
      </div>
      <div class="modal-body"> Widget settings form goes here </div>
    </div>
  <!-- END MODEL-->
    <div class="clearfix"></div>
    <div class="content">                           
     <ul class="breadcrumb">
        <li>   
		  <p>DASHBORAD</p>  					 							
        </li>     
		<i class="icon-angle-right"></i>  					 
        <li><a href="#" class="active">Complaint Management</a></li>                    
    </ul>
	<div class="page-title">	
	</div>
	<div class="row-fluid">
            <div class="span12">
              <div class="grid simple ">
                            <div class="grid-title no-border">
                                <h4>Complaint <span class="semi-bold">List</span></h4>
                            </div>
                            <div class="grid-body no-border">
                                <div class="row-fluid">
								<form action="" method="post">
								<table class="table no-more-tables" border="0"  style="border:1px solid #6f7b8a">
									<tr>
										<td><strong>Status</strong></td>
										<td>
											<select id="complaint_status" name="complaint_status" style="width:100%"  >
												<option value="" >ALL</option>
																				
													<option value="1" >Un Assign</option>
																				
													<option value="2" >Assigned</option>
																				
													<option value="3" >Hold</option>
																				
													<option value="4" >Re Assigned</option>
																				
													<option value="5" >Transfer Compliant Group</option>
																				
													<option value="6" >Closed</option>
																				
													<option value="7" >Rejected</option>
																							 </select>
										</td>
										
										<td nowrap><strong>More than </strong></td>
										<td>
										<!--<div class="input-append success date">
											 <input type="text" class="span12" name="search_date_from" id="search_date_from" style="width:80%" value="14-11-2026" /><span class="add-on"><span class="arrow"></span><i class="icon-th"></i></span> </div>-->
											 <div>
											 <input type="text" class="span12 " name="noofdays" id="noofdays" value="1" placeholder="Enter Days" style="float:left" onkeypress="return isNumber(event)" onblur="return validateDays(this.value);" > 
											 </div>
										</td>
										
										<td nowrap><strong>Days</strong></td>
										<!--<td>
										<div class="input-append success date">
											 <input type="text" class="span12" name="search_date_to" id="search_date_to" style="width:80%" value="14-11-2026" /><span class="add-on"><span class="arrow"></span><i class="icon-th"></i></span> </div>
										</td>-->

									</tr>
									<tr>
										<td width="12%"><strong>Location</strong></td>
										<td>
										
										 <select name="location_name" id="location_name"  onChange="loadLocationQuaters(this.value,'');" >
				                              <option value="">Choose</option>
				                              				                              	<option value="54"  >AF Civilian/ NCs Common area </option>
				                              				                              	<option value="11"  >AIR FORCE CIVILIANS QTRS</option>
				                              				                              	<option value="37"  >Airmen billet (Billet Nos to be specified in Remarks)</option>
				                              				                              	<option value="8"  >AIRMEN MAP QTRS</option>
				                              				                              	<option value="10"  >AIRMEN QTR</option>
				                              				                              	<option value="45"  >Barrack Store (Furniture yard)</option>
				                              				                              	<option value="30"  >CHAF HOUSE</option>
				                              				                              	<option value="53"  >GJC Common Area</option>
				                              				                              	<option value="39"  >GJC common area</option>
				                              				                              	<option value="3"  >GJC TMQ QTRS</option>
				                              				                              	<option value="7"  >MES CIV OFFICERS QTRS</option>
				                              				                              	<option value="12"  >MES CIVILIANS QTRS</option>
				                              				                              	<option value="9"  >MES MAP QTRS</option>
				                              				                              	<option value="6"  >MNS MAP QTRS</option>
				                              				                              	<option value="32"  >MNS OFFICERS MESS</option>
				                              				                              	<option value="34"  >MNS OFFICERS MESS</option>
				                              				                              	<option value="35"  >Nursing Cadets Mess</option>
				                              				                              	<option value="2"  >OFFICERS GJC MAP QTRS</option>
				                              				                              	<option value="1"  >OFFICERS QTRS GJC</option>
				                              				                              	<option value="13"  >OTM Bldgs AT CHAFB</option>
				                              				                              	<option value="49"  >PMB BILLET </option>
				                              				                              	<option value="48"  >PMB billet</option>
				                              				                              	<option value="41"  >PMB BILLET W1</option>
				                              				                              	<option value="42"  >PMB BILLET W3</option>
				                              				                              	<option value="43"  >PMB Billet W3</option>
				                              				                              	<option value="44"  >PMB Billet W3</option>
				                              				                              	<option value="52"  >Public Toilets</option>
				                              				                              	<option value="40"  >Red qtrs common area</option>
				                              				                              	<option value="50"  >Shopping complex </option>
				                              				                              	<option value="47"  >Shopping Complex</option>
				                              				                              	<option value="5"  >SINGLE OFFICER TM MAP</option>
				                              				                              	<option value="4"  >SINGLE OFFICER TMQ</option>
				                              				                              	<option value="38"  >SNCO LIVING IN</option>
				                              				                              	<option value="36"  >Surgical Division </option>
				                              				                              	<option value="46"  >Upper Medical Ward</option>
				                              				                              	<option value="29"  >WARDS DEPT - CHAFB</option>
				                              				                          </select>
										</td>
										<td width="12%"><strong>Complaint Group</strong></td>
											<td><select name="group_name" id="group_name" onChange="loadSubGroups(this.value,''); ">
					                              <option value="">Choose</option>
					                              					                              	<option value="28"  >B/R COMPLAINT</option>
					                              					                              	<option value="26"  >E/M COMPLAINT</option>
					                              					                               <!-- <option value="0">Others</option> -->
					                          </select></td>
																			
										<td style="text-align:right" colspan="6"><input type="submit" class="btn btn-primary" value="Filter" name="search"></td>
									</tr>
								</table>
								<table width="100%">
									  <tbody><tr><td colspan="10" style="text-align:right"><a href="list_complaint_booking_print.php" class="btn btn-primary" target="_blank">Print</a></td></tr>								</tbody></table>
								</form>
                                    <table class="table no-more-tables table-hover" border="0">
                                                                                </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
            </div>
          </div>	
	
		  
	 
  
		<!-- END PAGE --> 
	</div>
   </div>
 </div> 
<!-- END CONTAINER --> 

<!-- BEGIN CORE JS FRAMEWORK--> 
<script src="ajax_directory.js"   type="text/javascript"></script>
<script src="js/moment.js"></script>
<script src="js/pikaday.js"></script>
<script>
	var picker = new Pikaday(
    {
        field: document.getElementById('search_date_from'),
        firstDay: 1,
        minDate: new Date('1950-01-01'),
        maxDate: new Date('2020-12-31'),
        yearRange: [1950,2020],
        onSelect: function() {
            var date = document.createTextNode(this.getMoment().format('Do MMMM YYYY') + ' ');
            //document.getElementById('selected').appendChild(date);
        }
    });
  var picker = new Pikaday(
    {
        field: document.getElementById('search_date_to'),
        firstDay: 1,
        minDate: new Date('1950-01-01'),
        maxDate: new Date('2020-12-31'),
        yearRange: [1950,2020],
        onSelect: function() {
            var date = document.createTextNode(this.getMoment().format('Do MMMM YYYY') + ' ');
            //document.getElementById('selected').appendChild(date);
        }
    });

    //picker.setMoment(moment().dayOfYear(366));
	function isNumber(evt) {
	evt = (evt) ? evt : window.event;
    var charCode = (evt.which) ? evt.which : evt.keyCode;
    if (charCode > 31 && (charCode < 46 || charCode > 57)) {
        return false;
    } 
	return true;
	}
	function validateDays(getval)
		{
			if(getval == '' || getval	==	0)
				$("#noofdays").val('1');
		}
    </script>
<script src="assets/plugins/jquery-1.8.3.min.js" type="text/javascript"></script> 
<script src="assets/plugins/jquery-ui/jquery-ui-1.10.1.custom.min.js" type="text/javascript"></script> 
<script src="assets/plugins/bootstrap/js/bootstrap.min.js" type="text/javascript"></script> 
<script src="assets/plugins/breakpoints.js" type="text/javascript"></script> 
<script src="assets/plugins/jquery-unveil/jquery.unveil.min.js" type="text/javascript"></script> 
<!-- END CORE JS FRAMEWORK --> 
<!-- BEGIN PAGE LEVEL JS --> 	
<script src="assets/plugins/pace/pace.min.js" type="text/javascript"></script>  
<script src="assets/plugins/jquery-block-ui/jqueryblockui.js" type="text/javascript"></script> 
<script src="assets/plugins/jquery-slider/jquery.sidr.min.js" type="text/javascript"></script> 	
<script src="assets/plugins/jquery-numberAnimate/jquery.animateNumbers.js" type="text/javascript"></script> 
<!-- END PAGE LEVEL PLUGINS --> 	
<!-- PAGE JS --> 	
<script src="assets/js/messages_notifications.js" type="text/javascript"></script> 
<!-- BEGIN CORE TEMPLATE JS --> 
<script src="assets/js/core.js" type="text/javascript"></script> 
<script src="assets/js/demo.js" type="text/javascript"></script> 
<!-- END CORE TEMPLATE JS --> 
<script src="assets/js/tabs_accordian.js" type="text/javascript"></script>
<script language="javascript" type="text/javascript">
//document.getElementById('selected').appendChild('');
</script>
</body>
