<?php
$requirelevel=3;
include 'ActiveUsers.php';
$TableName='TempStockRegister';

$CompanyType=isset($_REQUEST['CompanyType']) ? $_REQUEST['CompanyType'] : '';
$Company=isset($_REQUEST['Company']) ? $_REQUEST['Company'] : '';
$Product=isset($_REQUEST['Product']) ? $_REQUEST['Product'] : '';
$SupplierID=isset($_REQUEST['SupplierID']) ? $_REQUEST['SupplierID'] : '';
$SupplierInvoiceNo=isset($_REQUEST['SupplierInvoiceNo']) ? $_REQUEST['SupplierInvoiceNo'] : '';
$SupplierInvoiceDate=isset($_REQUEST['SupplierInvoiceDate']) ? date('Y-m-d', strtotime($_REQUEST['SupplierInvoiceDate'])) : '';
$HsnSac=isset($_REQUEST['HsnSac']) ? $_REQUEST['HsnSac'] : '';
$GstRate=isset($_REQUEST['GstRate']) ? $_REQUEST['GstRate'] : '';
$ItemType=isset($_REQUEST['ItemType']) ? $_REQUEST['ItemType'] : '';
$Quantity=isset($_REQUEST['Quantity']) ? $_REQUEST['Quantity'] : '';
$Rate=isset($_REQUEST['Rate']) ? $_REQUEST['Rate'] : '';
$TaxableAmount=isset($_REQUEST['PurchaseTaxableAmount']) ? $_REQUEST['PurchaseTaxableAmount'] : '';
$CentralGst=isset($_REQUEST['PurchaseCgst']) ? $_REQUEST['PurchaseCgst'] : '';
$StateGst=isset($_REQUEST['PurchaseSgst']) ? $_REQUEST['PurchaseSgst'] : '';
$IntegratedGst=isset($_REQUEST['PurchaseIgst']) ? $_REQUEST['PurchaseIgst'] : '';
//$TotalPurchaseTax=isset($_REQUEST['TotalPurchaseTax']) ? $_REQUEST['TotalPurchaseTax'] : '';
$TotalRate=isset($_REQUEST['TotalPurchaseRate']) ? $_REQUEST['TotalPurchaseRate'] : '';

if($CompanyType==''||$Company==''||$Product==''||$SupplierID==''||$SupplierInvoiceNo==''||$SupplierInvoiceDate==''||$HsnSac==''||$ItemType==''||$Quantity==''||$TaxableAmount=='')
{
	$msg='Please Fill all fields Correctly. . . .! ! !';
	$returnpage="window.history.go(-1);";
}
else
{
	$StockID='S'.str_pad($Product, 3, '0', STR_PAD_LEFT);
	$StockType=1; // For Purchase
	$sql=mysqli_query($con,"SELECT sl FROM $TableName WHERE StockID='$StockID' AND SupplierID='$SupplierID' AND SupplierInvoiceNo='$SupplierInvoiceNo' AND SupplierInvoiceDate='$SupplierInvoiceDate'");
	if(mysqli_num_rows($sql)==0)
	{
		mysqli_query($con,"INSERT INTO $TableName(StockID, CompanyType, Company, Product, SupplierID, SupplierInvoiceNo, SupplierInvoiceDate, StockType, ItemType, HsnSac, GstRate, Quantity, Rate, TaxableAmount, CentralGst, StateGst, IntegratedGst, TotalRate, edt, edttm, eby, stat) VALUES('$StockID', '$CompanyType', '$Company', '$Product', '$SupplierID', '$SupplierInvoiceNo', '$SupplierInvoiceDate', '$StockType', '$ItemType', '$HsnSac', '$GstRate', '$Quantity', '$Rate', '$TaxableAmount', '$CentralGst', '$StateGst', '$IntegratedGst', '$TotalRate', '$edt', '$edttm', '$eby', '1')") or die(mysqli_error($con));
	}
	else
	{
		$msg="alert('Sorry. . . Duplicate Entry. . . ! ! !')";
		$returnpage="window.history.go(-1);";
	}
	
	/*
	$PiecePerBox=get_value('ProductData','sl',$Product,'PiecePerBox','AND stat=0',$con);
	$PurchaseRate=round($PurchaseRate/($PiecePerBox*$Quantity),2);
	$PurchaseTaxableAmount=round($PurchaseTaxableAmount/($PiecePerBox*$Quantity),2);
	$PurchaseCgst=round($PurchaseCgst/($PiecePerBox*$Quantity),2);
	$PurchaseSgst=round($PurchaseSgst/($PiecePerBox*$Quantity),2);
	$PurchaseIgst=round($PurchaseIgst/($PiecePerBox*$Quantity),2);
	$TotalPurchaseTax=round($TotalPurchaseTax/($PiecePerBox*$Quantity),2);
	$TotalPurchaseRate=round($TotalPurchaseRate/($PiecePerBox*$Quantity),2);
	
	$SaleRate=round($SaleRate/($PiecePerBox*$Quantity),2);
	$SaleTaxableAmount=round($SaleTaxableAmount/($PiecePerBox*$Quantity),2);
	$SaleCgst=round($SaleCgst/($PiecePerBox*$Quantity),2);
	$SaleSgst=round($SaleSgst/($PiecePerBox*$Quantity),2);
	$SaleIgst=round($SaleIgst/($PiecePerBox*$Quantity),2);
	$TotalSaleTax=round($TotalSaleTax/($PiecePerBox*$Quantity),2);
	$TotalSaleRate=round($TotalSaleRate/($PiecePerBox*$Quantity),2);
	
	$sql=mysqli_query($con,"SELECT sl FROM $TableName ORDER BY sl DESC LIMIT 0,1");
	if(mysqli_num_rows($sql)>0)
	{
		$TableBox=$TableName;
		$TableItem=$TableName;
	}
	else
	{
		$TableBox='main_stock';
		$TableItem='main_stock';
	}
	
	for($i=0;$i<$Quantity;$i++)
	{
		$increment=0;
		$abbrev='B'.$FinancialYear;
		$sql=mysqli_query($con,"SELECT BoxCode FROM $TableBox WHERE BoxCode LIKE '$abbrev%' ORDER BY sl DESC LIMIT 0,1");
		while($R=mysqli_fetch_array($sql))
		{
			$BoxCode=$R['BoxCode'];
			$increment=substr($BoxCode,7,5);
		}
		
		$count=1;
		while($count>0)
		{
			$increment+=1;
			$BoxCode=$abbrev.str_pad($increment, 5, '0', STR_PAD_LEFT);
			$sql=mysqli_query($con,"SELECT sl FROM $TableBox WHERE BoxCode='$BoxCode'");
			$count=mysqli_num_rows($sql);
		}
		
		for($j=0;$j<$PiecePerBox;$j++)
		{
			$increment=0;
			$abbrev='I'.ltrim($BoxCode,'B');
			$sql=mysqli_query($con,"SELECT ItemCode FROM $TableItem WHERE ItemCode LIKE '$abbrev%' ORDER BY sl DESC LIMIT 0,1");
			while($R=mysqli_fetch_array($sql))
			{
				$ItemCode=$R['ItemCode'];
				$increment=substr($ItemCode,7,5);
			}
			
			$count=1;
			while($count>0)
			{
				$increment+=1;
				$ItemCode=$abbrev.str_pad($increment, 5, '0', STR_PAD_LEFT);
				$sql=mysqli_query($con,"SELECT sl FROM $TableItem WHERE ItemCode='$ItemCode'");
				$count=mysqli_num_rows($sql);
			}
			mysqli_query($con,"INSERT INTO $TableName(StockID, CompanyType, Company, Product, SupplierID, BoxCode, ItemCode, SupplierInvoiceNo, SupplierInvoiceDate, HsnSac, Quantity, GstRate, PurchaseRate, PurchaseTaxableAmount, PurchaseCgst, PurchaseSgst, PurchaseIgst, TotalPurchaseTax, TotalPurchaseRate, SaleRate, SaleTaxableAmount, SaleCgst, SaleSgst, SaleIgst, TotalSaleTax, TotalSaleRate, edt, edttm, eby) VALUES('$StockID', '$CompanyType', '$Company', '$Product', '$SupplierID', '$BoxCode', '$ItemCode', '$SupplierInvoiceNo', '$SupplierInvoiceDate', '$HsnSac', '$Quantity', '$GstRate', '$PurchaseRate', '$PurchaseTaxableAmount', '$PurchaseCgst', '$PurchaseSgst', '$PurchaseIgst', '$TotalPurchaseTax', '$TotalPurchaseRate', '$SaleRate', '$SaleTaxableAmount', '$SaleCgst', '$SaleSgst', '$SaleIgst', '$TotalSaleTax', '$TotalSaleRate', '$edt', '$edttm', '$eby')") or die(mysqli_error($con));
		}
	}
	*/
}
include 'StockEntryAddShow.php';
?>
<script>
<?=$msg?>
<?=$returnpage?>
</script>