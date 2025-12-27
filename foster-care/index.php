<?php 
	set_include_path(get_include_path().PATH_SEPARATOR.$_SERVER['DOCUMENT_ROOT']."/includes/"); 
	include "global.php";
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
	<title><?php echo $site_name; ?> - Foster Care</title>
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
      		<h1>Foster Care </h1>
      		<p>Foster care is a system by which, certified stand-in parents temporarily care for minor children who have been removed from their birth parents because of abuse or neglect.  The ultimate goal of foster care is to provide the child(ren) with a safe and nurturing environment with the services he/she needs, and then to transition the child(ren) back into a healthy environment with their biological family, either with their birth parents or other relatives.  When a child is not able to return home, the courts terminate the parents’ rights to the child(ren), and the child(ren) becomes available for adoption.  Typically, the foster placement becomes the adoptive placement if the foster parents choose to be the child(ren)’s permanent home, what Chosen Ones likes to call their “Forever Family.”</p>
      		<h4>&nbsp;</h4> 
      		<div id="photos">
      		</div>     
    	</div>
    	<div id="right">
    		<img src="/assets/images/mother_d.jpg" width="209" height="161" alt="mother" />
        </div>
    	<div id="footerline">
        </div>
  	</div>
    <?php include "footer.php" ?>
</div>
</body>
</html>
