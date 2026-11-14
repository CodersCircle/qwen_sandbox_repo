  	
<!DOCTYPE html>
<html>
<head> 
<meta charset="utf-8" />
<meta content="ie=edge, chrome=1" http-equiv="x-ua-compatible" />
<meta http-equiv="ImageToolbar" content="false" />
<meta name="viewport" content="width=device-width" />
<link rel="shortcut icon" href="images/favicon.html" />
<title>Complaint Handling System</title>
<link href='https://fonts.googleapis.com/css?family=Open+Sans:400,300,700' rel='stylesheet' type='text/css'>
<link rel="stylesheet" href="css/font-awesome.css">
<link rel="stylesheet" href="css/animate-custom.css" type='text/css'>
<link rel="stylesheet" href="css/custom.css" type='text/css'>
<link rel="stylesheet" href="css/everslider.css" type='text/css'>
<link rel="stylesheet" href="css/vendor/component.css" type='text/css'>

<link rel="stylesheet" href="css/bootstrap.min.css">
<script src="js/jquery.min.js"></script>
<script src="js/bootstrap.min.js"></script>

<script src="https://use.fontawesome.com/0ba014576e.js"></script>
<!--[if lt IE 9]>
		<script src="http://html5shiv.googlecode.com/svn/trunk/html5.js"></script>
		<![endif]-->
<script language="javascript" type="text/javascript">
	function reloadPage(getnum)
		{
			if(getnum!='') { document.getElementById('validate_num').click(); }
		}
	</script>
</head>
<body class="html front not-logged-in no-sidebars page-node lang-en" >

 <section class="header-bottom">
	  <div class="container">
		<div class="row">
			<div class="widget-wrapper-container col-md-8">
				<div class="logo-container">
					<div class="logo-inner-wrapper">
					   <a href="index.php" title="Military Engineer Services, Providing infrastructure to the armed forces since 1851">
						  <span id="logoimg"><img src="home-logo.png" alt=""></span>
						  <div class="site"><h1 id="sitename">Military Engineer Services</h1>
						  <p id="siteslogan">Command Hospital - Airforce Bangalore</p></div></a> 
					</div>
				</div>				 				
			</div>
			<div class="col-md-4 search-container flag-img"><img src="images/ind-flag.gif" alt=""/></div>
	    </div>	
	   </div>
	</section>
	
	  <div class="main-menus">
		<nav class="navbar navbar-inverse">
		  <div class="container">
			<div class="navbar-header">
			  <button type="button" class="navbar-toggle" data-toggle="collapse" data-target="#myNavbar">
				<span class="icon-bar"></span>
				<span class="icon-bar"></span>
				<span class="icon-bar"></span> 
			  </button>
			</div>
			<div class="collapse navbar-collapse" id="myNavbar">
			  <ul class="nav navbar-nav">
				<li class=""><a href="index.php">Home</a></li>
				<li><a href="cwe.php">GE</a></li>
				<li><a href="about-us.php">About Us</a></li>
				<li><a href="user_manual.php" target="blank">User Manual</a></li>
				 
				
			  </ul>
			</div>
		  </div>
		 </nav>
	   </div>

  <!--/.l-header --> 
   <link rel="stylesheet" href="style.css">
        <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.4.0/css/font-awesome.min.css">
        <script src="http://code.jquery.com/jquery-1.11.3.min.js"></script>
        <script type="text/javascript" src="dist/stars.min.js"></script>
      <main class="row l-main" role="main"> 
       <div class="container main">
     <h4>Complaint Status</h4>
           <form method="post" class="user-info-from-cookie contact-form">
               <div class="col-md-6 main columns" >
                    <div><br>Enter your complaint <span style="color:#990000">docket number or registered mobile number</span> to know the status</div>
					<br><br>
                    <div style="color:red;"></div>
                    <br>
					<div class="form-item form-type-textarea form-item-message">
                        <label for="edit-message"> <span style="color:#990000">Docket / Mobile Number <span class="form-required">*</span></span></label>
                        <div class="form-textarea-wrapper resizable textarea-processed resizable-textarea">
                            <input type="text" class="span12 "  name="docket_number" id="docket_number" value=""  />
                            <div class="grippie"></div>
                        </div>
                    </div>
                                       
                   
				   <input type="submit" value="Search" name="reg_sub" class="secondary button radius form-submit">
                    <a href="index.php"><input type="button" value="Home" name="back" class="secondary button radius form-submit" ></a>
					<div style="clear:both;"> </div>
                </div>
				<div style="clear:both;"> </div>
            </form>
			<div style="clear:both;"> </div>
        </div>
		  </div>
        <!--/.main region -->
    </main>

  <!--.footer-columns -->
  <script>
            $(".click-callback").stars({ 
                click: function(i) {
                    alert("Star " + i + " selected.");
                }
            });
		function setDocketNumber(getdocket)
			{
				var ratvalue	=	$("#q1-"+getdocket).val();
					if(document.getElementById('comments-'+getdocket).value == '') { 
						 alert("Please enter rate complaint Remarks/Comments");
						 return false;
				}
				$("#sel_docket-"+getdocket).val(getdocket);
				return true;
			}
		function reOpenValidate(getdocket)
			{
				var ratvalue	=	$("#q1-"+getdocket).val();
				$('#otp_err_'+getdocket).hide();
				if(document.getElementById('userotp_'+getdocket).value=='')
					{ 
						$('#otp_err_'+getdocket).show();
						$('#otp_err_'+getdocket).html('Plese enter Re Open OTP');
						document.getElementById('userotp_'+getdocket).focus();
						return false
				} else  if(document.getElementById('userotp_'+getdocket).value!=(document.getElementById('hidOTP_'+getdocket).value).trim())
					{ 
						$('#otp_err_'+getdocket).show();
						$('#otp_err_'+getdocket).html('Entered Re Open OTP is invalid');
						document.getElementById('userotp_'+getdocket).focus();
						return false
				} else if(document.getElementById('comments-'+getdocket).value == '') { 
						 alert("Please enter Re-Open Remarks/Comments");
						 return false;
				}
				$("#sel_docket-"+getdocket).val(getdocket);
				return true;
			}
  </script>
   
  <!--/.footer--> 
  
</div>
<!--/.page --> 
 
<script src="js/jquery.min.js"></script> 
<script src="../ajax_directory.js"   type="text/javascript"></script>
<script src="js/lightbox.js"></script> 
<script src="js/jquery.touchwipe.js"></script> 
<script src="js/modernizr.js"></script> 
<script src="js/jquery.easing.js"></script> 
<script src="js/vendor/custom.modernizr.js"></script> 
<script src="js/foundation.min.js"></script> 
<script src="js/jquery.easing.1.3.min.js"></script> 
<script src="js/jquery.wipetouch.min.js"></script> 
<script src="js/jquery.everslider.min.js"></script> 
<script src="js/jquery.appear.js"></script> 
<script src="js/jquery.flexslider-min.js"></script> 
<script src="js/scripts.js"></script>
</body>
</html>
