<?php
$requirelevel=3;
include 'ActiveUsers.php';
$TableName='main_stock';

$sl=isset($_POST['sl']) ? $_POST['sl'] : '';
$SaleQuantity=isset($_POST['Quantity']) ? $_POST['Quantity'] : '';
$SaleRate=isset($_POST['SaleRate']) ? $_POST['SaleRate'] : '';
$SaleTaxableAmount=isset($_POST['SaleTaxableAmount']) ? $_POST['SaleTaxableAmount'] : '';
$SaleCgst=isset($_POST['SaleCgst']) ? $_POST['SaleCgst'] : '';
$SaleSgst=isset($_POST['SaleSgst']) ? $_POST['SaleSgst'] : '';
$SaleIgst=isset($_POST['SaleIgst']) ? $_POST['SaleIgst'] : '';
$TotalSaleTax=isset($_POST['TotalSaleTax']) ? $_POST['TotalSaleTax'] : '';
$TotalSaleRate=isset($_POST['TotalSaleRate']) ? $_POST['TotalSaleRate'] : '';

if($sl==''||$SaleQuantity==''||$SaleRate==''||$SaleTaxableAmount==''||$SaleCgst==''||$SaleSgst==''||$SaleIgst==''||$TotalSaleTax==''||$TotalSaleRate=='')
{
	$msg='Please Fill all fields Correctly. . . .! ! !';
	$returnpage="window.history.go(-1);";
}
else
{
	$sql=mysqli_query($con,"SELECT * FROM StockRegister WHERE StockType='1' AND stat='1' AND sl='$sl'") or die(mysqli_error($con));
	while($R=mysqli_fetch_array($sql))
	{
		$sl=$R['sl'];		
		$StockID=$R['StockID'];
		$CompanyType=$R['CompanyType'];
		$Company=$R['Company'];
		$Product=$R['Product'];
		$SupplierID=$R['SupplierID'];
		$SupplierInvoiceNo=$R['SupplierInvoiceNo'];
		$SupplierInvoiceDate=$R['SupplierInvoiceDate'];
		$StockType=$R['StockType'];
		$ItemType=$R['ItemType'];
		$HsnSac=$R['HsnSac'];
		$GstRate=$R['GstRate'];
		$Quantity=$R['Quantity'];
		$Rate=$R['Rate'];
		$TaxableAmount=$R['TaxableAmount'];
		$CentralGst=$R['CentralGst'];
		$StateGst=$R['StateGst'];
		$IntegratedGst=$R['IntegratedGst'];
		$TotalRate=$R['TotalRate'];
		$stat=$R['stat'];
		$TotalTax=$CentralGst+$StateGst+$IntegratedGst;
	}

	$PiecePerBox=get_value('ProductData','sl',$Product,'PiecePerBox','AND stat=0',$con);
	$PurchaseRate=round($Rate/$PiecePerBox,2);
	$PurchaseTaxableAmount=round($TaxableAmount/($PiecePerBox*$Quantity),2);
	$PurchaseCgst=round($CentralGst/($PiecePerBox*$Quantity),2);
	$PurchaseSgst=round($StateGst/($PiecePerBox*$Quantity),2);
	$PurchaseIgst=round($IntegratedGst/($PiecePerBox*$Quantity),2);
	$TotalPurchaseTax=round($TotalTax/($PiecePerBox*$Quantity),2);
	$TotalPurchaseRate=round($TotalRate/($PiecePerBox*$Quantity),2);
	
	$SaleRate=round($SaleRate/$PiecePerBox,2);
	$SaleTaxableAmount=round($SaleTaxableAmount/($PiecePerBox*$SaleQuantity),2);
	$SaleCgst=round($SaleCgst/($PiecePerBox*$SaleQuantity),2);
	$SaleSgst=round($SaleSgst/($PiecePerBox*$SaleQuantity),2);
	$SaleIgst=0;
	//$SaleIgst=round($SaleIgst/($PiecePerBox*$SaleQuantity),2);
	$TotalSaleTax=round($TotalSaleTax/($PiecePerBox*$SaleQuantity),2);
	$TotalSaleRate=round($TotalSaleRate/($PiecePerBox*$SaleQuantity),2);
	/*	
	$StockID='S'.substr($OldStockID,3,3);
	$BoxCode=$StockID.'/B'.substr($OldBoxCode,6,4);
	$ItemCode=$BoxCode.'/I'.substr($OldItemCode,12,3);
*/
	for($i=0;$i<$SaleQuantity;$i++)
	{
		$increment=0;
		$abbrev=$StockID.'/B';
		$sql=mysqli_query($con,"SELECT BoxCode FROM main_stock WHERE BoxCode LIKE '$abbrev%' ORDER BY sl DESC LIMIT 0,1");
		while($R=mysqli_fetch_array($sql))
		{
			$BoxCode=$R['BoxCode'];
			$increment=substr($BoxCode,6,4);
		}

		$count=1;
		while($count>0)
		{
			$increment+=1;
			$BoxCode=$abbrev.str_pad($increment, 4, '0', STR_PAD_LEFT);
			$sql=mysqli_query($con,"SELECT sl FROM main_stock WHERE BoxCode='$BoxCode'");
			$count=mysqli_num_rows($sql);
		}

		for($j=0;$j<$PiecePerBox;$j++)
		{
			$increment=0;
			$abbrev=$BoxCode.'/I';
			$sql=mysqli_query($con,"SELECT ItemCode FROM main_stock WHERE ItemCode LIKE '$abbrev%' ORDER BY sl DESC LIMIT 0,1");
			while($R=mysqli_fetch_array($sql))
			{
				$ItemCode=$R['ItemCode'];
				$increment=substr($ItemCode,12,3);
			}

			$count=1;
			while($count>0)
			{
				$increment+=1;
				$ItemCode=$abbrev.str_pad($increment, 3, '0', STR_PAD_LEFT);
				$sql=mysqli_query($con,"SELECT sl FROM main_stock WHERE ItemCode='$ItemCode'");
				$count=mysqli_num_rows($sql);
			}
			mysqli_query($con,"INSERT INTO $TableName(StockID, CompanyType, Company, Product, SupplierID, SupplierInvoiceNo, SupplierInvoiceDate, BoxCode, ItemCode, HsnSac, Quantity, GstRate, PurchaseRate, PurchaseTaxableAmount, PurchaseCgst, PurchaseSgst, PurchaseIgst, TotalPurchaseTax, TotalPurchaseRate, SaleRate, SaleTaxableAmount, SaleCgst, SaleSgst, SaleIgst, TotalSaleTax, TotalSaleRate, edt, edttm, eby) VALUES('$StockID', '$CompanyType', '$Company', '$Product', '$SupplierID', '$SupplierInvoiceNo', '$SupplierInvoiceDate', '$BoxCode', '$ItemCode', '$HsnSac', '1', '$GstRate', '$PurchaseRate', '$PurchaseTaxableAmount', '$PurchaseCgst', '$PurchaseSgst', '$PurchaseIgst', '$TotalPurchaseTax', '$TotalPurchaseRate', '$SaleRate', '$SaleTaxableAmount', '$SaleCgst', '$SaleSgst', '$SaleIgst', '$TotalSaleTax', '$TotalSaleRate', '$edt', '$edttm', '$eby')") or die(mysqli_error($con));
			mysqli_query($con,"UPDATE StockRegister SET stat='0' WHERE StockType='1' AND stat='1' AND sl='$sl'") or die(mysqli_error($con));
			$msg='Stock Shifted to Godown Successfully. . . ! ! ! \n Thank you. . . ! ! !';
			$returnpage="document.location='StockShift.php';";
		}
	}		
}
?>
<script>
alert('<?=$msg?>');
<?=$returnpage?>
</script>