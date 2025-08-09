<?php
$requirelevel=3;
include 'ActiveUsers.php';
$TableName='CustomerData';

$CustomerName=isset($_REQUEST['CustomerName']) ? rawurldecode($_REQUEST['CustomerName']) : '';
$CustomerGstNo=isset($_REQUEST['CustomerGstNo']) ? $_REQUEST['CustomerGstNo'] : '';
$Village=isset($_REQUEST['Village']) ? rawurldecode($_REQUEST['Village']) : '';
$PostOffice=isset($_REQUEST['PostOffice']) ? rawurldecode($_REQUEST['PostOffice']) : '';
$PoliceStation=isset($_REQUEST['PoliceStation']) ? rawurldecode($_REQUEST['PoliceStation']) : '';
$District=isset($_REQUEST['District']) ? rawurldecode($_REQUEST['District']) : '';
$State=isset($_REQUEST['State']) ? rawurldecode($_REQUEST['State']) : '';
$PinCode=isset($_REQUEST['PinCode']) ? $_REQUEST['PinCode'] : '';
$MobileNo=isset($_REQUEST['MobileNo']) ? $_REQUEST['MobileNo'] : '';
$EmailID=isset($_REQUEST['EmailID']) ? rawurldecode($_REQUEST['EmailID']) : '';

if($CustomerName==''||$Village==''||$MobileNo=='')
{
	$msg='Please Fill all fields Correctly. . . .! ! !';
	$returnpage="window.history.go(-1);";
}
else
{
	$sql=mysqli_query($con,"SELECT sl FROM $TableName WHERE MobileNo='$MobileNo'") or die(mysqli_error($con));
	if(mysqli_num_rows($sql)==0)
	{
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
		$msg='New Customer Added Successfully. . . ! ! ! \n Than you. . . ! ! !';
	}
	else
	{
		$msg="Sorry. . . Duplicate Entry. . . ! ! !";
	}
}
?>
<select name="CustomerID" id="CustomerID" class="form-control" onchange="NewCustomer(this.value)" required>
<option value="">--- Select ---</option>
<option value="0">New Customer</option>
<?php
$CustomerID='';
$sql=mysqli_query($con,"SELECT CustomerID, CustomerName, Village FROM CustomerData WHERE stat='0' ORDER BY CustomerName") or die(mysqli_error($con));
while($R=mysqli_fetch_array($sql))
{
    $CustomerIDD=$R['CustomerID'];
    $CustomerName=$R['CustomerName'];
    $Village=$R['Village'];
    ?><option value="<?=$CustomerIDD?>" <?=$CustomerIDD==$CustomerID ? 'selected' : ''?>><?=$CustomerName;?>, <?=$Village;?></option><?php
}
?>
</select>
<script>
$('#CustomerID').chosen({no_results_text: "Oops, nothing found!",});
alert('<?=$msg?>');
</script>