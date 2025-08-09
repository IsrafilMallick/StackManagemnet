<?php 
$requirelevel=0;
include 'ActiveUsers.php';
$TableName='main_drcr';
$PaymentType=10; //Opening

$sl=isset($_POST['sl']) ? $_POST['sl'] : '';    if($sl==''){$sl1="";}else{$sl1="AND sl!='$sl'";}
$PaymentDate=isset($_POST['PaymentDate']) ? $_POST['PaymentDate'] : '';
$Ledger=isset($_POST['Ledger']) ? $_POST['Ledger'] : '';
$TransactionAmount=isset($_POST['TransactionAmount']) ? $_POST['TransactionAmount'] : '';
$PaymentDescription=isset($_POST['PaymentDescription']) ? $_POST['PaymentDescription'] : '';

if($PaymentDate==""||$PaymentDate=="0000-00-00"){$PaymentDate="";}else{$PaymentDate=date('Y-m-d', strtotime($PaymentDate));}

$PrimarySerial=get_value('account_ledg','sl',$Ledger,'PrimarySerial','',$con);
if($PrimarySerial==1)
{
	$DebitLedger=$Ledger;
	$CreditLedger=-1;
}
else if($PrimarySerial==2)
{
	$DebitLedger=-1;
	$CreditLedger=$Ledger;
}
else if($PrimarySerial==3)
{
	$DebitLedger=-1;
	$CreditLedger=$Ledger;
}
else if($PrimarySerial==4)
{
	$DebitLedger=$Ledger;
	$CreditLedger=-1;
}

if($PaymentDate==""||$Ledger==""||$TransactionAmount==""||$PaymentDescription=="")
{
	$msg='Please Fill all fields Correctly. . . .! ! !';
	$returnpage="window.history.go(-1);";
}
else
{
	$chk=mysqli_query($con,"SELECT * FROM $TableName WHERE PaymentType='$PaymentType' AND DebitLedger='$DebitLedger' AND CreditLedger='$CreditLedger' AND PaymentDate='$PaymentDate' $sl1") or die(mysqli_error());
	if(mysqli_num_rows($chk)==0)
	{
		if($sl=="")
		{
			$abbrev='O'.$FinancialYear;
			$increment=0;
			$sql=mysqli_query($con,"SELECT VoucherNo FROM $TableName WHERE FinancialYear='$FinancialYear' AND VoucherNo LIKE '$abbrev%' ORDER BY sl DESC LIMIT 0,1");
			while($R=mysqli_fetch_array($sql))
			{
				$VoucherNo=$R['VoucherNo'];
				$increment=substr($VoucherNo,6,5);
			}
			
			$count=1;
			while($count>0)
			{
				$increment+=1;
				$VoucherNo=$abbrev.str_pad($increment, 5, '0', STR_PAD_LEFT);
				$sql=mysqli_query($con,"SELECT sl FROM $TableName WHERE FinancialYear='$FinancialYear' AND VoucherNo='$VoucherNo'");
				$count=mysqli_num_rows($sql);
			}

			mysqli_query($con,"INSERT INTO $TableName(FinancialYear, VoucherNo, PaymentDate, PaymentDescription, PaymentType, DebitLedger, CreditLedger, TransactionAmount, eby, edt, edttm) VALUES('$FinancialYear', '$VoucherNo', '$PaymentDate', '$PaymentDescription', '$PaymentType', '$DebitLedger', '$CreditLedger', '$TransactionAmount', '$eby', '$edt', '$edttm')")or die(mysqli_error($con));
			$msg='Submitted Successfully. . . ! ! ! \n Than you. . . ! ! !';
			$returnpage="document.location='OpeningBalance.php';";
		}
		else
		{
			$sql=mysqli_query($con,"SELECT * FROM $TableName WHERE sl='$sl'") or die(mysqli_error());
			while($R=mysqli_fetch_array($sql))
			{
				$FinancialYear1=$R['FinancialYear'];
				$PaymentDate1=$R['PaymentDate'];
				$PaymentDescription1=$R['PaymentDescription'];
				$DebitLedger1=$R['DebitLedger'];
				$CreditLedger1=$R['CreditLedger'];
				$TransactionAmount1=$R['TransactionAmount'];
			}

			$tblsl=$sl;
			$ufnm='sl';
			if($FinancialYear1!=$FinancialYear)
			{
				$fldnm='FinancialYear';
				$old_val=$FinancialYear1;
				$new_val=$FinancialYear;
				edit_log_ntry($TableName,$tblsl,$ufnm,$fldnm,$old_val,$new_val,$edt,$edttm,$eby,$con);
			}
			
			if($PaymentDate!=$PaymentDate1)
			{
				$fldnm='PaymentDate';
				$old_val=$PaymentDate1;
				$new_val=$PaymentDate;
				edit_log_ntry($TableName,$tblsl,$ufnm,$fldnm,$old_val,$new_val,$edt,$edttm,$eby,$con);
			}

			if($PaymentDescription1!=$PaymentDescription)
			{
				$fldnm='PaymentDescription';
				$old_val=$PaymentDescription1;
				$new_val=$PaymentDescription;
				edit_log_ntry($TableName,$tblsl,$ufnm,$fldnm,$old_val,$new_val,$edt,$edttm,$eby,$con);
			}
			
			if($DebitLedger1!=$DebitLedger)
			{
				$fldnm='DebitLedger';
				$old_val=$DebitLedger1;
				$new_val=$DebitLedger;
				edit_log_ntry($TableName,$tblsl,$ufnm,$fldnm,$old_val,$new_val,$edt,$edttm,$eby,$con);
			}
			
			if($CreditLedger1!=$CreditLedger)
			{
				$fldnm='CreditLedger';
				$old_val=$CreditLedger1;
				$new_val=$CreditLedger;
				edit_log_ntry($TableName,$tblsl,$ufnm,$fldnm,$old_val,$new_val,$edt,$edttm,$eby,$con);
			}
				
			if($TransactionAmount1!=$TransactionAmount)
			{
				$fldnm='TransactionAmount';
				$old_val=$TransactionAmount1;
				$new_val=$TransactionAmount;
				edit_log_ntry($TableName,$tblsl,$ufnm,$fldnm,$old_val,$new_val,$edt,$edttm,$eby,$con);
			}
			
			$updt=mysqli_query($con,"UPDATE $TableName SET FinancialYear='$FinancialYear', PaymentDate='$PaymentDate', PaymentDescription='$PaymentDescription', DebitLedger='$DebitLedger', CreditLedger='$CreditLedger', TransactionAmount='$TransactionAmount', uby='$eby', udt='$edt', udttm='$edttm' WHERE sl='$sl'")or die(mysqli_error($con));
			$msg='Updated Successfully. . . ! ! ! \n Than you. . . ! ! !';
			$returnpage="document.location='OpeningBalance.php';";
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