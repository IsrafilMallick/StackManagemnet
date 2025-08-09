<?php
$requirelevel=3;
include 'ActiveUsers.php';
$TableName='CustomerData';

$sl=isset($_POST['sl']) ? $_POST['sl'] : '';    if($sl==''){$sl1="";}else{$sl1="AND sl!='$sl'";}
$CustomerName=isset($_POST['CustomerName']) ? $_POST['CustomerName'] : '';
$CustomerGstNo=isset($_POST['CustomerGstNo']) ? $_POST['CustomerGstNo'] : '';
$Village=isset($_POST['Village']) ? $_POST['Village'] : '';
$PostOffice=isset($_POST['PostOffice']) ? $_POST['PostOffice'] : '';
$PoliceStation=isset($_POST['PoliceStation']) ? $_POST['PoliceStation'] : '';
$District=isset($_POST['District']) ? $_POST['District'] : '';
$State=isset($_POST['State']) ? $_POST['State'] : '';
$PinCode=isset($_POST['PinCode']) ? $_POST['PinCode'] : '';
$MobileNo=isset($_POST['MobileNo']) ? $_POST['MobileNo'] : '';
$EmailID=isset($_POST['EmailID']) ? $_POST['EmailID'] : '';

if($CustomerName==''||$Village==''||$MobileNo=='')
{
	$msg='Please Fill all fields Correctly. . . .! ! !';
	$returnpage="window.history.go(-1);";
}
else
{
	$sql=mysqli_query($con,"SELECT sl FROM $TableName WHERE MobileNo='$MobileNo' $sl1") or die(mysqli_error($con));
	if(mysqli_num_rows($sql)==0)
	{
		if($sl=="")
		{
			UpdatePoliceStation($PinCode,$PostOffice,$PoliceStation,$con);

			$increment=0;
			$abbrev='C';
			$sql=mysqli_query($con,"SELECT CustomerID FROM $TableName WHERE CustomerID LIKE '$abbrev%' ORDER BY sl DESC LIMIT 0,1");
			while($R=mysqli_fetch_array($sql))
			{
				$CustomerID=$R['CustomerID'];
				$increment=substr($CustomerID,2,3);
			}
			
			$count=1;
			while($count>0)
			{
				$increment+=1;
				$CustomerID=$abbrev.str_pad($increment, 3, '0', STR_PAD_LEFT);
				$sql=mysqli_query($con,"SELECT sl FROM $TableName WHERE CustomerID='$CustomerID'");
				$count=mysqli_num_rows($sql);
			}
			
			mysqli_query($con,"INSERT INTO $TableName(CustomerID, CustomerGstNo, CustomerName, Village, PostOffice, PoliceStation, District, State, PinCode, MobileNo, EmailID, edt, edttm, eby) VALUES('$CustomerID', '$CustomerGstNo', '$CustomerName', '$Village', '$PostOffice', '$PoliceStation', '$District', '$State', '$PinCode', '$MobileNo', '$EmailID', '$edt', '$edttm', '$eby')") or die(mysqli_error($con));
			$msg='Submitted Successfully. . . ! ! ! \n Than you. . . ! ! !';
			$returnpage="document.location='CustomerEntry.php';";
		}
		else
		{
			$sql=mysqli_query($con,"SELECT * FROM $TableName WHERE sl='$sl'") or die(mysqli_error($con));
			while($R=mysqli_fetch_array($sql))
			{
				$CustomerGstNo1=$R['CustomerGstNo'];
				$CustomerName1=$R['CustomerName'];
				$Village1=$R['Village'];
				$PostOffice1=$R['PostOffice'];
				$PoliceStation1=$R['PoliceStation'];
				$District1=$R['District'];
				$State1=$R['State'];
				$PinCode1=$R['PinCode'];
				$MobileNo1=$R['MobileNo'];
				$EmailID1=$R['EmailID'];
			}
			
			$tblnm=$TableName;
			$tblsl=$sl;
			$ufnm='sl';
			if($CustomerGstNo!=$CustomerGstNo1)
			{
				$fldnm='CustomerID';
				$old_val=$CustomerGstNo1;
				$new_val=$CustomerGstNo;
				EditLog($tblnm,$tblsl,$ufnm,$fldnm,$old_val,$new_val,$edt,$edttm,$eby,$con);
			}
			
			if($CustomerName!=$CustomerName1)
			{
				$fldnm='CustomerName';
				$old_val=$CustomerName1;
				$new_val=$CustomerName;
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
			
			if($EmailID!=$EmailID1)
			{
				$fldnm='EmailID';
				$old_val=$EmailID1;
				$new_val=$EmailID;
				EditLog($tblnm,$tblsl,$ufnm,$fldnm,$old_val,$new_val,$edt,$edttm,$eby,$con);
			}
			
			$sql=mysqli_query($con,"UPDATE $TableName SET CustomerGstNo='$CustomerGstNo', CustomerName='$CustomerName', Village='$Village', PostOffice='$PostOffice', PoliceStation='$PoliceStation', District='$District', State='$State', PinCode='$PinCode', MobileNo='$MobileNo', EmailID='$EmailID', udt='$edt', udttm='$edttm', uby='$eby' WHERE sl='$sl'") or die(mysqli_error($con));
			$msg='Updated Successfully. . . ! ! ! \n Thank you. . . ! ! !';
			$returnpage="document.location='CustomerEntry.php';";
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