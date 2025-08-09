<?php
include 'connect.php';
$Product=isset($_REQUEST['Product']) ? $_REQUEST['Product'] : '';
$HsnSac='';
$GstRate='';
$sql=mysqli_query($con,"SELECT HsnSac, GstRate FROM ProductData WHERE sl='$Product'") or die(mysqli_error($con));
while($R=mysqli_fetch_array($sql))
{
	$HsnSac=$R['HsnSac'];
	$GstRate=$R['GstRate'];
}
echo "$HsnSac@$GstRate@$GstRate@$GstRate";
?>