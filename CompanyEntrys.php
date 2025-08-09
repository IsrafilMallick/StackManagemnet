<?php
$requirelevel=3;
include 'ActiveUsers.php';
$TableName='main_company';

$sl=isset($_POST['sl']) ? $_POST['sl'] : '';    if($sl==''){$sl1="";}else{$sl1="AND sl!='$sl'";}
$CompanyType=isset($_POST['CompanyType']) ? $_POST['CompanyType'] : '';
$CompanyName=isset($_POST['CompanyName']) ? $_POST['CompanyName'] : '';

if($CompanyType==''||$CompanyName=='')
{
	$msg='Please Fill all fields Correctly. . . .! ! !';
	$returnpage="window.history.go(-1);";
}
else
{
	$sql=mysqli_query($con,"SELECT sl FROM $TableName WHERE CompanyType='$CompanyType' AND CompanyName='$CompanyName' $sl1") or die(mysqli_error($con));
	if(mysqli_num_rows($sql)==0)
	{
		if($sl=="")
		{
			$CompanyNameArray=explode(', ',$CompanyName);
			foreach($CompanyNameArray as $CompanyName)
			{
				mysqli_query($con,"INSERT INTO $TableName(CompanyType, CompanyName, edt, edttm, eby) VALUES('$CompanyType', '$CompanyName', '$edt', '$edttm', '$eby')") or die(mysqli_error($con));
			}
			
			$msg='Submitted Successfully. . . ! ! ! \n Thank you. . . ! ! !';
			$returnpage="document.location='CompanyEntry.php';";
		}
		else
		{
			$sql=mysqli_query($con,"SELECT * FROM $TableName WHERE sl='$sl'") or die(mysqli_error($con));
			while($R=mysqli_fetch_array($sql))
			{
				$CompanyType1=$R['CompanyType'];
				$CompanyName1=$R['CompanyName'];
			}
			
			$tblnm=$TableName;
			$tblsl=$sl;
			$ufnm='sl';
			
			if($CompanyType!=$CompanyType1)
			{
				$fldnm='CompanyType';
				$old_val=$CompanyType1;
				$new_val=$CompanyType;
				EditLog($tblnm,$tblsl,$ufnm,$fldnm,$old_val,$new_val,$edt,$edttm,$eby,$con);
			}
			
			if($CompanyName!=$CompanyName1)
			{
				$fldnm='CompanyName';
				$old_val=$CompanyName1;
				$new_val=$CompanyName;
				EditLog($tblnm,$tblsl,$ufnm,$fldnm,$old_val,$new_val,$edt,$edttm,$eby,$con);
			}
			
			mysqli_query($con,"UPDATE $TableName SET CompanyType='$CompanyType', CompanyName='$CompanyName', udt='$edt', udttm='$edttm', uby='$eby' WHERE sl='$sl'") or die(mysqli_error($con));
			$msg='Updated Successfully. . . ! ! ! \n Thank you. . . ! ! !';
			$returnpage="document.location='CompanyEntry.php';";
		}
	}
	else
	{
		$msg="Sorry. . . Duplicate Entry. . . ! ! !";
		$returnpage="window.history.go(-1);";
	}
}
?>
<script>
alert('<?=$msg?>');
<?=$returnpage?>
</script>