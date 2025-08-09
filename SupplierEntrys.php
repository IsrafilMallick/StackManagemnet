<?php
echo 'sdfdf';
$requirelevel=3;
include 'ActiveUsers.php';
$TableName='SupplierData';

$sl=isset($_POST['sl']) ? $_POST['sl'] : '';    if($sl==''){$sl1="";}else{$sl1="AND sl!='$sl'";}
$SupplierName=isset($_POST['SupplierName']) ? $_POST['SupplierName'] : '';
$SupplierAddress=isset($_POST['SupplierAddress']) ? $_POST['SupplierAddress'] : '';
$SupplierPhone=isset($_POST['SupplierPhone']) ? $_POST['SupplierPhone'] : '';
$SupplierEmail=isset($_POST['SupplierEmail']) ? $_POST['SupplierEmail'] : '';
$SupplierWebsite=isset($_POST['SupplierWebsite']) ? $_POST['SupplierWebsite'] : '';
$SupplierGST=isset($_POST['SupplierGST']) ? $_POST['SupplierGST'] : '';

if($SupplierName==''||$SupplierGST=='')
{
	$msg='Please Fill all fields Correctly. . . .! ! !';
	$returnpage="window.history.go(-1);";
}
else
{
	$sql=mysqli_query($con,"SELECT sl FROM $TableName WHERE SupplierName='$SupplierName' AND SupplierGST='$SupplierGST' $sl1") or die(mysqli_error($con));
	if(mysqli_num_rows($sql)==0)
	{
		if($sl=="")
		{
			mysqli_query($con,"INSERT INTO $TableName(SupplierName, SupplierAddress, SupplierPhone, SupplierEmail, SupplierWebsite, SupplierGST, edt, edttm, eby) VALUES('$SupplierName', '$SupplierAddress', '$SupplierPhone', '$SupplierEmail', '$SupplierWebsite', '$SupplierGST', '$edt', '$edttm', '$eby')") or die(mysqli_error($con));
			$msg='Submitted Successfully. . . ! ! ! \n Thank you. . . ! ! !';
			$returnpage="document.location='SupplierEntry.php';";
		}
		else
		{
			$sql=mysqli_query($con,"SELECT * FROM $TableName WHERE sl='$sl'") or die(mysqli_error($con));
			while($R=mysqli_fetch_array($sql))
			{
				$SupplierName1=$R['SupplierName'];
				$SupplierAddress1=$R['SupplierAddress'];
				$SupplierPhone1=$R['SupplierPhone'];
				$SupplierEmail1=$R['SupplierEmail'];
				$SupplierWebsite1=$R['SupplierWebsite'];
				$SupplierGST1=$R['SupplierGST'];
			}
			
			$tblnm=$TableName;
			$tblsl=$sl;
			$ufnm='sl';
			if($SupplierName!=$SupplierName1)
			{
				$fldnm='SupplierName';
				$old_val=$SupplierName1;
				$new_val=$SupplierName;
				EditLog($tblnm,$tblsl,$ufnm,$fldnm,$old_val,$new_val,$edt,$edttm,$eby,$con);
			}
			
			if($SupplierAddress!=$SupplierAddress1)
			{
				$fldnm='SupplierAddress';
				$old_val=$SupplierAddress1;
				$new_val=$SupplierAddress;
				EditLog($tblnm,$tblsl,$ufnm,$fldnm,$old_val,$new_val,$edt,$edttm,$eby,$con);
			}
			
			if($SupplierPhone!=$SupplierPhone1)
			{
				$fldnm='SupplierPhone';
				$old_val=$SupplierPhone1;
				$new_val=$SupplierPhone;
				EditLog($tblnm,$tblsl,$ufnm,$fldnm,$old_val,$new_val,$edt,$edttm,$eby,$con);
			}
			
			if($SupplierEmail!=$SupplierEmail1)
			{
				$fldnm='SupplierEmail';
				$old_val=$SupplierEmail1;
				$new_val=$SupplierEmail;
				EditLog($tblnm,$tblsl,$ufnm,$fldnm,$old_val,$new_val,$edt,$edttm,$eby,$con);
			}
			
			if($SupplierWebsite!=$SupplierWebsite1)
			{
				$fldnm='SupplierWebsite';
				$old_val=$SupplierWebsite1;
				$new_val=$SupplierWebsite;
				EditLog($tblnm,$tblsl,$ufnm,$fldnm,$old_val,$new_val,$edt,$edttm,$eby,$con);
			}
			
			if($SupplierGST!=$SupplierGST1)
			{
				$fldnm='SupplierGST';
				$old_val=$SupplierGST1;
				$new_val=$SupplierGST;
				EditLog($tblnm,$tblsl,$ufnm,$fldnm,$old_val,$new_val,$edt,$edttm,$eby,$con);
			}
			
			$sql=mysqli_query($con,"UPDATE $TableName SET SupplierName='$SupplierName', SupplierAddress='$SupplierAddress', SupplierPhone='$SupplierPhone', SupplierEmail='$SupplierEmail', SupplierWebsite='$SupplierWebsite', SupplierGST='$SupplierGST', udt='$edt', udttm='$edttm', uby='$eby' WHERE sl='$sl'") or die(mysqli_error($con));
			$msg='Updated Successfully. . . ! ! ! \n Thank you. . . ! ! !';
			$returnpage="document.location='SupplierEntry.php';";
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