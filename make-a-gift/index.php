<?php 
	set_include_path(get_include_path().PATH_SEPARATOR.$_SERVER['DOCUMENT_ROOT']."/includes/"); 
	include "global.php";
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
	<title><?php echo $site_name; ?> - Make A Gift</title>
	<meta http-equiv="content-type" content="text/html; charset=utf-8" />
	<meta name="keywords" content="<?php echo $site_keywords; ?>" />
	<meta name="description" content="<?php echo $site_description; ?>" />
	<meta name="author" content="<?php echo $site_author; ?>" />
	<link rel="shortcut icon" href="<?php echo $site_favicon; ?>" type="image/x-icon" />
	<link type="text/css" rel="Stylesheet" href="/assets/styles/<?php echo $site_key; ?>.css" />
    <script defer="defer" type="text/javascript" src="/scripts/pngfix.js"></script>
</head>
<body>
<div id="container">
	<?php include "header.php" ?>
    <div id="content">
    	<div id="left">
      		<h1>Make a Gift</h1>
      		<p>We at Chosen Ones do not believe that adoption is for everyone.  However we do believe that God has made it very clear that all believers are to help a child in need.  Could you prepare a meal for a foster family?  Could you help a foster child with their homework?  Could you mentor a foster child?  What gift has God given you to help a child in need?   Do you have the gift of giving financially to support the ministry?  Please go to the contact us tab and tell us how you can help a child in need.</p> 
      		<div id="photos">
                <form action="https://www.paypal.com/cgi-bin/webscr" method="post" style="margin-bottom: 0">
                    <input type="hidden" name="cmd" value="_xclick" />
                    <input type="hidden" name="bn" value="macromedia.contribute.3_0_0" />
                    <input type="hidden" name="business" value="randy.akins@yahoo.com" />
                    <input type="hidden" name="item_name" value="Chosen Ones - Adoptive and Foster Care Ministry" />
                    <input type="hidden" name="item_number" value="1" />
                    <input type="hidden" name="currency_code" value="USD" />
                    <input type="hidden" name="return" value="http://mychosenones.org/thankyou.html" />
                    <input type="hidden" name="cancel_return" value="http://mychosenones.org/cancel.html" />
                    <input type="hidden" name="receiver_email" value="randy.akins@yahoo.com" />
                    <input type="hidden" name="mrb" value="R-2K410090UE355584L" />
                    <input type="hidden" name="pal" value="A3X7N2U4UM6U8" />
                    <input type="hidden" name="no_shipping" value="0" />
                    <input type="hidden" name="no_note" value="0" />
                    <input type="image" name="submit" src="http://images.paypal.com/images/x-click-but21.gif" alt="Make payments with PayPal, it's fast, free, and secure!" />
                </form>
                <h5>tax deductible</h5>
      		</div>     
    	</div>
    	<div id="right"><img src="/assets/images/icon.png" width="153" height="141" alt="icon" />
        </div>
    	<div id="footerline">
        </div>
  	</div>
    <?php include "footer.php" ?>
</div>
</body>
</html>
