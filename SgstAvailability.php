<?php
include 'connect.php';
$SellerStateCode=substr($BusinessGstNo, 0, 2);

$TableNames=array('SupplierData','CustomerData');
$GstFields=array('SupplierGST','CustomerGstNo');
$SearchFields=array('sl','CustomerID');

$GstField=isset($_REQUEST['GstField']) ? $_REQUEST['GstField'] : '';
$TableName=isset($_REQUEST['TableName']) ? $_REQUEST['TableName'] : '';
$SearchField=isset($_REQUEST['SearchField']) ? $_REQUEST['SearchField'] : '';
$SearchValue=isset($_REQUEST['SearchValue']) ? $_REQUEST['SearchValue'] : '';

$sql=mysqli_query($con,"SELECT $GstFields[$GstField] FROM $TableNames[$TableName] WHERE $SearchFields[$SearchField]='$SearchValue'") or die(mysqli_error($con));
while($R=mysqli_fetch_array($sql))
{
	$GstNo=$R[$GstFields[$GstField]];
}
if(empty($GstNo)){$StateCode=$SellerStateCode;}else{$StateCode=substr($GstNo, 0, 2);}
if($StateCode==$SellerStateCode)
{
	$SgstStatus=0;
}
else
{
	$SgstStatus=1;
}
echo $SgstStatus;
?>