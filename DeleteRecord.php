<?php
$requirelevel=3;
include 'ActiveUsers.php';

$TableName=isset($_REQUEST['TableName']) ? $_REQUEST['TableName'] : '';
$TempTableName=isset($_REQUEST['TempTableName']) ? $_REQUEST['TempTableName'] : '';
$UniqueField=isset($_REQUEST['UniqueField']) ? $_REQUEST['UniqueField'] : '';
$UniqueValue=isset($_REQUEST['UniqueValue']) ? $_REQUEST['UniqueValue'] : '';
$ReturnPage=isset($_REQUEST['ReturnPage']) ? $_REQUEST['ReturnPage'] : '';

if($TempTableName!='')
{
	mysqli_query($con,"DELETE FROM $TempTableName WHERE $UniqueField='$UniqueValue'") or die(mysqli_error());
}

if($TableName!='')
{
	mysqli_query($con,"UPDATE $TableName SET stat='0', udt='', udttm='', uby='' WHERE stat='1' AND udt='$edt' AND uby='$eby'") or die(mysqli_error());
}
include $ReturnPage.'.php';
?>