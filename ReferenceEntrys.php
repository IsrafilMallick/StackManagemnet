<?php
$requirelevel=3;
include 'ActiveUsers.php';
$TableName='ReferenceData';

$sl=isset($_POST['sl']) ? $_POST['sl'] : '';    if($sl==''){$sl1="";}else{$sl1="AND sl!='$sl'";}
$ReferenceName=isset($_POST['ReferenceName']) ? $_POST['ReferenceName'] : '';
$Village=isset($_POST['Village']) ? $_POST['Village'] : '';
$PostOffice=isset($_POST['PostOffice']) ? $_POST['PostOffice'] : '';
$PoliceStation=isset($_POST['PoliceStation']) ? $_POST['PoliceStation'] : '';
$District=isset($_POST['District']) ? $_POST['District'] : '';
$State=isset($_POST['State']) ? $_POST['State'] : '';
$PinCode=isset($_POST['PinCode']) ? $_POST['PinCode'] : '';
$MobileNo=isset($_POST['MobileNo']) ? $_POST['MobileNo'] : '';
$PanNo=isset($_POST['PanNo']) ? strtoupper($_POST['PanNo']) : '';
$AadhaarNo=isset($_POST['AadhaarNo']) ? $_POST['AadhaarNo'] : '';

if($ReferenceName==''||$MobileNo==''||$AadhaarNo=='')
{
	$msg='Please Fill all fields Correctly. . . .! ! !';
	$returnpage="window.history.go(-1);";
}
else
{
	$sql=mysqli_query($con,"SELECT sl FROM $TableName WHERE ReferenceName='$ReferenceName' AND AadhaarNo='$AadhaarNo' $sl1") or die(mysqli_error($con));
	if(mysqli_num_rows($sql)==0)
	{
		if($sl=="")
		{
			$increment=0;
			$abbrev='R';
			$sql=mysqli_query($con,"SELECT ReferenceID FROM $TableName WHERE ReferenceID LIKE '$abbrev%' ORDER BY sl DESC LIMIT 0,1");
			while($R=mysqli_fetch_array($sql))
			{
				$ReferenceID=$R['ReferenceID'];
				$increment=substr($ReferenceID,2,3);
			}
			
			$count=1;
			while($count>0)
			{
				$increment+=1;
				$ReferenceID=$abbrev.str_pad($increment, 3, '0', STR_PAD_LEFT);
				$sql=mysqli_query($con,"SELECT sl FROM $TableName WHERE ReferenceID='$ReferenceID'");
				$count=mysqli_num_rows($sql);
			}
			
			mysqli_query($con,"INSERT INTO $TableName(ReferenceID, ReferenceName, Village, PostOffice, PoliceStation, District, State, PinCode, MobileNo, PanNo, AadhaarNo, edt, edttm, eby) VALUES('$ReferenceID', '$ReferenceName', '$Village', '$PostOffice', '$PoliceStation', '$District', '$State', '$PinCode', '$MobileNo', '$PanNo', '$AadhaarNo', '$edt', '$edttm', '$eby')") or die(mysqli_error($con));
			$msg='Submitted Successfully. . . ! ! ! \n Than you. . . ! ! !';
			$returnpage="document.location='ReferenceEntry.php';";
		}
		else
		{
			$sql=mysqli_query($con,"SELECT * FROM $TableName WHERE sl='$sl'") or die(mysqli_error($con));
			while($R=mysqli_fetch_array($sql))
			{
				$ReferenceName1=$R['ReferenceName'];
				$Village1=$R['Village'];
				$PostOffice1=$R['PostOffice'];
				$PoliceStation1=$R['PoliceStation'];
				$District1=$R['District'];
				$State1=$R['State'];
				$PinCode1=$R['PinCode'];
				$MobileNo1=$R['MobileNo'];
				$PanNo1=$R['PanNo'];
				$AadhaarNo1=$R['AadhaarNo'];
			}
			
			$tblnm=$TableName;
			$tblsl=$sl;
			$ufnm='sl';
			if($ReferenceName!=$ReferenceName1)
			{
				$fldnm='ReferenceName';
				$old_val=$ReferenceName1;
				$new_val=$ReferenceName;
				EditLog($tblnm,$tblsl,$ufnm,$fldnm,$old_val,$new_val,$edt,$edttm,$eby,$con);
			}
			
			if($Village!=$Village1)
			{
				$fldnm='Village';
				$old_val=$Village1;
				$new_val=$Village;
				EditLog($tblnm,$tblsl,$ufnm,$fldnm,$old_val,$new_val,$edt,$edttm,$eby,$con);
			}
			
			if($PostOffice!=$PostOffice1)
			{
				$fldnm='PostOffice';
				$old_val=$PostOffice1;
				$new_val=$PostOffice;
				EditLog($tblnm,$tblsl,$ufnm,$fldnm,$old_val,$new_val,$edt,$edttm,$eby,$con);
			}
			
			if($PoliceStation!=$PoliceStation1)
			{
				$fldnm='PoliceStation';
				$old_val=$PoliceStation1;
				$new_val=$PoliceStation;
				EditLog($tblnm,$tblsl,$ufnm,$fldnm,$old_val,$new_val,$edt,$edttm,$eby,$con);
			}
			
			if($District!=$District1)
			{
				$fldnm='District';
				$old_val=$District1;
				$new_val=$District;
				EditLog($tblnm,$tblsl,$ufnm,$fldnm,$old_val,$new_val,$edt,$edttm,$eby,$con);
			}
			
			if($State!=$State1)
			{
				$fldnm='State';
				$old_val=$State1;
				$new_val=$State;
				EditLog($tblnm,$tblsl,$ufnm,$fldnm,$old_val,$new_val,$edt,$edttm,$eby,$con);
			}
			
			if($PinCode!=$PinCode1)
			{
				$fldnm='PinCode';
				$old_val=$PinCode1;
				$new_val=$PinCode;
				EditLog($tblnm,$tblsl,$ufnm,$fldnm,$old_val,$new_val,$edt,$edttm,$eby,$con);
			}
			
			if($MobileNo!=$MobileNo1)
			{
				$fldnm='MobileNo';
				$old_val=$MobileNo1;
				$new_val=$MobileNo;
				EditLog($tblnm,$tblsl,$ufnm,$fldnm,$old_val,$new_val,$edt,$edttm,$eby,$con);
			}
			
			if($PanNo!=$PanNo1)
			{
				$fldnm='PanNo';
				$old_val=$PanNo1;
				$new_val=$PanNo;
				EditLog($tblnm,$tblsl,$ufnm,$fldnm,$old_val,$new_val,$edt,$edttm,$eby,$con);
			}
			
			if($AadhaarNo!=$AadhaarNo1)
			{
				$fldnm='AadhaarNo';
				$old_val=$AadhaarNo1;
				$new_val=$AadhaarNo;
				EditLog($tblnm,$tblsl,$ufnm,$fldnm,$old_val,$new_val,$edt,$edttm,$eby,$con);
			}
			
			$sql=mysqli_query($con,"UPDATE $TableName SET ReferenceName='$ReferenceName', Village='$Village', PostOffice='$PostOffice', PoliceStation='$PoliceStation', District='$District', State='$State', PinCode='$PinCode', MobileNo='$MobileNo', PanNo='$PanNo', AadhaarNo='$AadhaarNo', udt='$edt', udttm='$edttm', uby='$eby' WHERE sl='$sl'") or die(mysqli_error($con));
			$msg='Updated Successfully. . . ! ! ! \n Thank you. . . ! ! !';
			$returnpage="document.location='ReferenceEntry.php';";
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