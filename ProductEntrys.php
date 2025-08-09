<?php
$requirelevel=3;
include 'ActiveUsers.php';
$TableName='ProductData';

$sl=isset($_POST['sl']) ? $_POST['sl'] : '';    if($sl==''){$sl1="";}else{$sl1="AND sl!='$sl'";}
$CompanyType=isset($_POST['CompanyType']) ? $_POST['CompanyType'] : '';
$Company=isset($_POST['Company']) ? $_POST['Company'] : '';
$ProductName=isset($_POST['ProductName']) ? $_POST['ProductName'] : '';
$ProductConfiguration=isset($_POST['ProductConfiguration']) ? $_POST['ProductConfiguration'] : '';
$PiecePerBox=isset($_POST['PiecePerBox']) ? $_POST['PiecePerBox'] : '';
$HsnSac=isset($_POST['HsnSac']) ? $_POST['HsnSac'] : '';
$GstRate=isset($_POST['GstRate']) ? $_POST['GstRate'] : '';

if($CompanyType==''||$Company==''||$ProductName==''||$PiecePerBox==''||$HsnSac==''||$GstRate=='')
{
	$msg='Please Fill all fields Correctly. . . .! ! !';
	$returnpage="window.history.go(-1);";
}
else
{
	$sql=mysqli_query($con,"SELECT sl FROM $TableName WHERE CompanyType='$CompanyType' AND Company='$Company' AND ProductName='$ProductName' AND PiecePerBox='$PiecePerBox' AND HsnSac='$HsnSac' AND GstRate='$GstRate' $sl1") or die(mysqli_error($con));
	if(mysqli_num_rows($sql)==0)
	{
		if($sl=="")
		{
			mysqli_query($con,"INSERT INTO $TableName(CompanyType, Company, ProductName, ProductConfiguration, PiecePerBox, HsnSac, GstRate, edt, edttm, eby) VALUES('$CompanyType', '$Company', '$ProductName', '$ProductConfiguration', '$PiecePerBox', '$HsnSac', '$GstRate', '$edt', '$edttm', '$eby')") or die(mysqli_error($con));
			$msg='Submitted Successfully. . . ! ! ! \n Than you. . . ! ! !';
			$returnpage="document.location='ProductEntry.php';";
		}
		else
		{
			$sql=mysqli_query($con,"SELECT * FROM $TableName WHERE sl='$sl'") or die(mysqli_error($con));
			while($R=mysqli_fetch_array($sql))
			{
				$CompanyType1=$R['CompanyType'];
				$Company1=$R['Company'];
				$ProductName1=$R['ProductName'];
				$ProductConfiguration1=$R['ProductConfiguration'];
				$PiecePerBox1=$R['PiecePerBox'];
				$HsnSac1=$R['HsnSac'];
				$GstRate1=$R['GstRate'];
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
			
			if($Company!=$Company1)
			{
				$fldnm='Company';
				$old_val=$Company1;
				$new_val=$Company;
				EditLog($tblnm,$tblsl,$ufnm,$fldnm,$old_val,$new_val,$edt,$edttm,$eby,$con);
			}
			
			if($ProductName!=$ProductName1)
			{
				$fldnm='ProductName';
				$old_val=$ProductName1;
				$new_val=$ProductName;
				EditLog($tblnm,$tblsl,$ufnm,$fldnm,$old_val,$new_val,$edt,$edttm,$eby,$con);
			}
			
			if($ProductConfiguration!=$ProductConfiguration1)
			{
				$fldnm='ProductConfiguration';
				$old_val=$ProductConfiguration1;
				$new_val=$ProductConfiguration;
				EditLog($tblnm,$tblsl,$ufnm,$fldnm,$old_val,$new_val,$edt,$edttm,$eby,$con);
			}
			
			if($PiecePerBox!=$PiecePerBox1)
			{
				$fldnm='PiecePerBox';
				$old_val=$PiecePerBox1;
				$new_val=$PiecePerBox;
				EditLog($tblnm,$tblsl,$ufnm,$fldnm,$old_val,$new_val,$edt,$edttm,$eby,$con);
			}
			
			if($HsnSac!=$HsnSac1)
			{
				$fldnm='HsnSac';
				$old_val=$HsnSac1;
				$new_val=$HsnSac;
				EditLog($tblnm,$tblsl,$ufnm,$fldnm,$old_val,$new_val,$edt,$edttm,$eby,$con);
			}
			
			if($GstRate!=$GstRate1)
			{
				$fldnm='GstRate';
				$old_val=$GstRate1;
				$new_val=$GstRate;
				EditLog($tblnm,$tblsl,$ufnm,$fldnm,$old_val,$new_val,$edt,$edttm,$eby,$con);
			}
			
			$sql=mysqli_query($con,"UPDATE $TableName SET CompanyType='$CompanyType', Company='$Company', ProductName='$ProductName', ProductConfiguration='$ProductConfiguration', PiecePerBox='$PiecePerBox', HsnSac='$HsnSac', GstRate='$GstRate', udt='$edt', udttm='$edttm', uby='$eby' WHERE sl='$sl'") or die(mysqli_error($con));
			$msg='Updated Successfully. . . ! ! ! \n Thank you. . . ! ! !';
			$returnpage="document.location='ProductEntry.php';";
		}
	}
	else
	{
		$msg="Sorry. . . Duplicate Entry. . . ! ! !";
		$returnpage="window.history.go(-1);";
	}
}?>
<script>
alert('<?=$msg?>');
<?=$returnpage?>
</script>