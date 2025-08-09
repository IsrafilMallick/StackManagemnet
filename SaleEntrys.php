<?php
$requirelevel=3;
include 'ActiveUsers.php';
$TableName='StockRegister';
$TempTableName='TempStockRegister';

$ProductCode=isset($_POST['ProductCode']) ? $_POST['ProductCode'] : '';
$BillDate=isset($_REQUEST['BillDate']) ? $_REQUEST['BillDate'] : ''; if($BillDate==''){$BillDate='';}else{$BillDate=date('Y-m-d', strtotime($BillDate));}
$CustomerID=isset($_POST['CustomerID']) ? $_POST['CustomerID'] : '';

if($BillDate==''||$CustomerID=='')
{
	$msg='Please Fill all fields Correctly. . . .! ! !';
	$returnpage="window.history.go(-1);";
}
else
{
	$increment=0;
	$abbrev='GE/';
	
	$StartDate=$FinancialSession."-04-01";
	$EndDate=($FinancialSession+1)."-03-31";
	$sql=mysqli_query($con,"SELECT BillNo FROM $TableName WHERE BillNo LIKE '$abbrev%' AND BillDate BETWEEN '$StartDate' AND '$EndDate' ORDER BY sl DESC LIMIT 0,1");
	while($R=mysqli_fetch_array($sql))
	{
		$BillNo=$R['BillNo'];
		$increment=substr($BillNo,3,5);
	}
	
	$count=1;
	while($count>0)
	{
		$increment+=1;
		$BillNo=$abbrev.str_pad($increment, 5, '0', STR_PAD_LEFT).'/'.$FinancialYearHipen;
		$sql=mysqli_query($con,"SELECT sl FROM $TableName WHERE BillNo='$BillNo'");
		$count=mysqli_num_rows($sql);
	}
	$sql=mysqli_query($con,"INSERT INTO $TableName(StockID, CompanyType, Company, Product, ProductCode, StockType, ItemType, HsnSac, GstRate, Quantity, Rate, TaxableAmount, CentralGst, StateGst, IntegratedGst, TotalRate, CustomerID, BillNo, BillDate, OrderNo, OrderDate, edt, edttm, eby) SELECT StockID, CompanyType, Company, Product, ProductCode, StockType, ItemType, HsnSac, GstRate, Quantity, Rate, TaxableAmount, CentralGst, StateGst, IntegratedGst, TotalRate, CustomerID, '$BillNo', BillDate, OrderNo, OrderDate, edt, edttm, eby FROM $TempTableName WHERE BillDate='$BillDate' AND CustomerID='$CustomerID' AND edt='$edt' AND eby='$eby' ORDER BY sl") or die(mysqli_error($con));
	if($sql)
	{
		$sql=mysqli_query($con,"SELECT ProductCode FROM $TempTableName WHERE BillDate='$BillDate' AND CustomerID='$CustomerID' AND edt='$edt' AND eby='$eby' ORDER BY sl") or die(mysqli_error($con));
		while($R=mysqli_fetch_array($sql))
		{
			$ProductCode=$R['ProductCode'];
			$ProductCodes=explode(', ',$ProductCode);
			foreach($ProductCodes as $ProductCode)
			{
				$TotCharProductCode=strlen($ProductCode);
				if($TotCharProductCode==10)
				{
					$DataSearch="AND BoxCode='$ProductCode'";
				}
				else
				if($TotCharProductCode==15)
				{
					$DataSearch="AND ItemCode='$ProductCode'";
				}
				else
				{
					$DataSearch="AND StockID='$ProductCode'";
				}
				mysqli_query($con,"UPDATE main_stock SET BillNo='$BillNo', BillDate='$BillDate', stat='2', udt='$edt', udttm='$edttm', uby='$eby' WHERE stat='1' $DataSearch") or die(mysqli_error($con));
			}
		}
		mysqli_query($con,"DELETE FROM $TempTableName WHERE BillDate='$BillDate' AND CustomerID='$CustomerID' AND edt='$edt' AND eby='$eby' ORDER BY sl") or die(mysqli_error($con));
	
		$msg='Sale Completed Successfully. . . ! ! ! \n Thank you. . . ! ! !';
		$returnpage="document.location='BillPrint.php?BillNo=$BillNo';";
	}
}
?>
<script>
alert('<?=$msg?>');
<?=$returnpage?>
</script>