<?php 
	set_include_path(get_include_path().PATH_SEPARATOR.$_SERVER['DOCUMENT_ROOT']."/includes/"); 
	include "global.php";
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
	<title><?php echo $site_name; ?> - Cancel</title>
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
      		<h1>Donation canceled.</h1>
      		<p>&nbsp;</p>
      		<p>&nbsp;</p> 
      		<div id="photos">
      		</div>     
    	</div>
    	<div id="right"><img src="/assets/images/icon.png" width="153" height="141" />
        </div>
    	<div id="footerline">
        </div>
  	</div>
    <?php include "footer.php" ?>
</div>
</body>
</html>
