<?php
$requirelevel=3;
include 'ActiveUsers.php';
$TableName='StockRegister';
/*
$sl=isset($_POST['sl']) ? $_POST['sl'] : '';    if($sl==''){$sl1="";}else{$sl1="AND sl!='$sl'";}
$StockID=isset($_POST['StockID']) ? $_POST['StockID'] : '';
$CompanyType=isset($_POST['CompanyType']) ? $_POST['CompanyType'] : '';
$Company=isset($_POST['Company']) ? $_POST['Company'] : '';
$Product=isset($_POST['Product']) ? $_POST['Product'] : '';
$SupplierID=isset($_POST['SupplierID']) ? $_POST['SupplierID'] : '';
$BoxCode=isset($_POST['BoxCode']) ? $_POST['BoxCode'] : '';
$ItemCode=isset($_POST['ItemCode']) ? $_POST['ItemCode'] : '';
$SupplierInvoiceNo=isset($_POST['SupplierInvoiceNo']) ? $_POST['SupplierInvoiceNo'] : '';
$SupplierInvoiceDate=isset($_POST['SupplierInvoiceDate']) ? date('Y-m-d', strtotime($_POST['SupplierInvoiceDate'])) : '';
$HsnSac=isset($_POST['HsnSac']) ? $_POST['HsnSac'] : '';
$Quantity=isset($_POST['Quantity']) ? $_POST['Quantity'] : '';
$GstRate=isset($_POST['GstRate']) ? $_POST['GstRate'] : '';
$PurchaseRate=isset($_POST['PurchaseRate']) ? $_POST['PurchaseRate'] : '';
$PurchaseTaxableAmount=isset($_POST['PurchaseTaxableAmount']) ? $_POST['PurchaseTaxableAmount'] : '';
$PurchaseCgst=isset($_POST['PurchaseCgst']) ? $_POST['PurchaseCgst'] : '';
$PurchaseSgst=isset($_POST['PurchaseSgst']) ? $_POST['PurchaseSgst'] : '';
$PurchaseIgst=isset($_POST['PurchaseIgst']) ? $_POST['PurchaseIgst'] : '';
$TotalPurchaseTax=isset($_POST['TotalPurchaseTax']) ? $_POST['TotalPurchaseTax'] : '';
$TotalPurchaseRate=isset($_POST['TotalPurchaseRate']) ? $_POST['TotalPurchaseRate'] : '';
$SaleRate=isset($_POST['SaleRate']) ? $_POST['SaleRate'] : '';
$SaleTaxableAmount=isset($_POST['SaleTaxableAmount']) ? $_POST['SaleTaxableAmount'] : '';
$SaleCgst=isset($_POST['SaleCgst']) ? $_POST['SaleCgst'] : '';
$SaleSgst=isset($_POST['SaleSgst']) ? $_POST['SaleSgst'] : '';
$SaleIgst=isset($_POST['SaleIgst']) ? $_POST['SaleIgst'] : '';
$TotalSaleTax=isset($_POST['TotalSaleTax']) ? $_POST['TotalSaleTax'] : '';
$TotalSaleRate=isset($_POST['TotalSaleRate']) ? $_POST['TotalSaleRate'] : '';
*/

$SupplierID=isset($_POST['SupplierID']) ? $_POST['SupplierID'] : '';
$SupplierInvoiceNo=isset($_POST['SupplierInvoiceNo']) ? $_POST['SupplierInvoiceNo'] : '';
$SupplierInvoiceDate=isset($_POST['SupplierInvoiceDate']) ? date('Y-m-d', strtotime($_POST['SupplierInvoiceDate'])) : '';

$SupplierBill=$_FILES['SupplierBill']['tmp_name'];
$TargetFolder="SupplierBill/";	if(!is_dir($TargetFolder)){mkdir($TargetFolder);}
$InvoiceNo=StringReplace($SupplierInvoiceNo,'/','-');
$TargetPath=$TargetFolder.$SupplierID.'-'.$InvoiceNo.' Dated '.date('d-m-Y', strtotime($SupplierInvoiceDate)).'.pdf';

if($SupplierInvoiceNo==''||$SupplierInvoiceDate=='')
{
	$msg='Please Fill all fields Correctly. . . .! ! !';
	$returnpage="window.history.go(-1);";
}
else
{
	$sql=mysqli_query($con,"SELECT sl FROM $TableName WHERE SupplierID='$SupplierID' AND SupplierInvoiceNo='$SupplierInvoiceNo' AND SupplierInvoiceDate='$SupplierInvoiceDate' ORDER BY sl") or die(mysqli_error($con));
	if(mysqli_num_rows($sql)==0)
	{
		$sl='';
		if($sl=='')
		{
			mysqli_query($con,"INSERT INTO $TableName(StockID, CompanyType, Company, Product, SupplierID, SupplierInvoiceNo, SupplierInvoiceDate, StockType, ItemType, HsnSac, GstRate, Quantity, Rate, TaxableAmount, CentralGst, StateGst, IntegratedGst, TotalRate, edt, edttm, eby, stat) SELECT StockID, CompanyType, Company, Product, SupplierID, SupplierInvoiceNo, SupplierInvoiceDate, StockType, ItemType, HsnSac, GstRate, Quantity, Rate, TaxableAmount, CentralGst, StateGst, IntegratedGst, TotalRate, edt, edttm, eby, stat FROM TempStockRegister WHERE SupplierID='$SupplierID' AND SupplierInvoiceNo='$SupplierInvoiceNo' AND SupplierInvoiceDate='$SupplierInvoiceDate' AND eby='$eby' ORDER BY sl") or die(mysqli_error($con));
			mysqli_query($con,"DELETE FROM TempStockRegister WHERE SupplierID='$SupplierID' AND SupplierInvoiceNo='$SupplierInvoiceNo' AND SupplierInvoiceDate='$SupplierInvoiceDate' AND eby='$eby' ORDER BY sl") or die(mysqli_error($con));
			
			if(file_exists($SupplierBill))
			{
				move_uploaded_file($SupplierBill,$TargetPath);
			}
			
			$msg='Submitted Successfully. . . ! ! ! \n Thank you. . . ! ! !';
			$returnpage="document.location='StockEntry.php';";
		}
		else
		{
			/*$sql=mysqli_query($con,"SELECT * FROM $TableName WHERE sl='$sl'") or die(mysqli_error($con));
			while($R=mysqli_fetch_array($sql))
			{
				$StockID1=$R['StockID'];
				$CompanyType1=$R['CompanyType'];
				$Company1=$R['Company'];
				$Product1=$R['Product'];
				$SupplierID1=$R['SupplierID'];
				$BoxCode1=$R['BoxCode'];
				$ItemCode1=$R['ItemCode'];
				$SupplierInvoiceNo1=$R['SupplierInvoiceNo'];
				$SupplierInvoiceDate1=$R['SupplierInvoiceDate'];
				$HsnSac1=$R['HsnSac'];
				$Quantity1=$R['Quantity'];
				$GstRate1=$R['GstRate'];
				$PurchaseRate1=$R['PurchaseRate'];
				$PurchaseTaxableAmount1=$R['PurchaseTaxableAmount'];
				$PurchaseCgst1=$R['PurchaseCgst'];
				$PurchaseSgst1=$R['PurchaseSgst'];
				$PurchaseIgst1=$R['PurchaseIgst'];
				$TotalPurchaseTax1=$R['TotalPurchaseTax'];
				$TotalPurchaseRate1=$R['TotalPurchaseRate'];
				$SaleRate1=$R['SaleRate'];
				$SaleTaxableAmount1=$R['SaleTaxableAmount'];
				$SaleCgst1=$R['SaleCgst'];
				$SaleSgst1=$R['SaleSgst'];
				$SaleIgst1=$R['SaleIgst'];
				$TotalSaleTax1=$R['TotalSaleTax'];
				$TotalSaleRate1=$R['TotalSaleRate'];
			}
			
			$tblnm=$TableName;
			$tblsl=$sl;
			$ufnm='sl';
			if($StockID!=$StockID1)
			{
				$fldnm='StockID';
				$old_val=$StockID1;
				$new_val=$StockID;
				EditLog($tblnm,$tblsl,$ufnm,$fldnm,$old_val,$new_val,$edt,$edttm,$eby,$con);
			}
			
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
			
			if($Product!=$Product1)
			{
				$fldnm='Product';
				$old_val=$Product1;
				$new_val=$Product;
				EditLog($tblnm,$tblsl,$ufnm,$fldnm,$old_val,$new_val,$edt,$edttm,$eby,$con);
			}
			
			if($SupplierID!=$SupplierID1)
			{
				$fldnm='SupplierID';
				$old_val=$SupplierID1;
				$new_val=$SupplierID;
				EditLog($tblnm,$tblsl,$ufnm,$fldnm,$old_val,$new_val,$edt,$edttm,$eby,$con);
			}
			
			if($BoxCode!=$BoxCode1)
			{
				$fldnm='BoxCode';
				$old_val=$BoxCode1;
				$new_val=$BoxCode;
				EditLog($tblnm,$tblsl,$ufnm,$fldnm,$old_val,$new_val,$edt,$edttm,$eby,$con);
			}
			
			if($ItemCode!=$ItemCode1)
			{
				$fldnm='ItemCode';
				$old_val=$ItemCode1;
				$new_val=$ItemCode;
				EditLog($tblnm,$tblsl,$ufnm,$fldnm,$old_val,$new_val,$edt,$edttm,$eby,$con);
			}
			
			if($SupplierInvoiceNo!=$SupplierInvoiceNo1)
			{
				$fldnm='SupplierInvoiceNo';
				$old_val=$SupplierInvoiceNo1;
				$new_val=$SupplierInvoiceNo;
				EditLog($tblnm,$tblsl,$ufnm,$fldnm,$old_val,$new_val,$edt,$edttm,$eby,$con);
			}
			
			if($SupplierInvoiceDate!=$SupplierInvoiceDate1)
			{
				$fldnm='SupplierInvoiceDate';
				$old_val=$SupplierInvoiceDate1;
				$new_val=$SupplierInvoiceDate;
				EditLog($tblnm,$tblsl,$ufnm,$fldnm,$old_val,$new_val,$edt,$edttm,$eby,$con);
			}
			
			if($HsnSac!=$HsnSac1)
			{
				$fldnm='HsnSac';
				$old_val=$HsnSac1;
				$new_val=$HsnSac;
				EditLog($tblnm,$tblsl,$ufnm,$fldnm,$old_val,$new_val,$edt,$edttm,$eby,$con);
			}
			
			if($Quantity!=$Quantity1)
			{
				$fldnm='Quantity';
				$old_val=$Quantity1;
				$new_val=$Quantity;
				EditLog($tblnm,$tblsl,$ufnm,$fldnm,$old_val,$new_val,$edt,$edttm,$eby,$con);
			}
			
			if($GstRate!=$GstRate1)
			{
				$fldnm='GstRate';
				$old_val=$GstRate1;
				$new_val=$GstRate;
				EditLog($tblnm,$tblsl,$ufnm,$fldnm,$old_val,$new_val,$edt,$edttm,$eby,$con);
			}
			
			if($PurchaseRate!=$PurchaseRate1)
			{
				$fldnm='PurchaseRate';
				$old_val=$PurchaseRate1;
				$new_val=$PurchaseRate;
				EditLog($tblnm,$tblsl,$ufnm,$fldnm,$old_val,$new_val,$edt,$edttm,$eby,$con);
			}
			
			if($PurchaseTaxableAmount!=$PurchaseTaxableAmount1)
			{
				$fldnm='PurchaseTaxableAmount';
				$old_val=$PurchaseTaxableAmount1;
				$new_val=$PurchaseTaxableAmount;
				EditLog($tblnm,$tblsl,$ufnm,$fldnm,$old_val,$new_val,$edt,$edttm,$eby,$con);
			}
			
			if($PurchaseCgst!=$PurchaseCgst1)
			{
				$fldnm='PurchaseCgst';
				$old_val=$PurchaseCgst1;
				$new_val=$PurchaseCgst;
				EditLog($tblnm,$tblsl,$ufnm,$fldnm,$old_val,$new_val,$edt,$edttm,$eby,$con);
			}
			
			if($PurchaseSgst!=$PurchaseSgst1)
			{
				$fldnm='PurchaseSgst';
				$old_val=$PurchaseSgst1;
				$new_val=$PurchaseSgst;
				EditLog($tblnm,$tblsl,$ufnm,$fldnm,$old_val,$new_val,$edt,$edttm,$eby,$con);
			}
			
			if($PurchaseIgst!=$PurchaseIgst1)
			{
				$fldnm='PurchaseIgst';
				$old_val=$PurchaseIgst1;
				$new_val=$PurchaseIgst;
				EditLog($tblnm,$tblsl,$ufnm,$fldnm,$old_val,$new_val,$edt,$edttm,$eby,$con);
			}
			
			if($TotalPurchaseTax!=$TotalPurchaseTax1)
			{
				$fldnm='TotalPurchaseTax';
				$old_val=$TotalPurchaseTax1;
				$new_val=$TotalPurchaseTax;
				EditLog($tblnm,$tblsl,$ufnm,$fldnm,$old_val,$new_val,$edt,$edttm,$eby,$con);
			}
			
			if($TotalPurchaseRate!=$TotalPurchaseRate1)
			{
				$fldnm='TotalPurchaseRate';
				$old_val=$TotalPurchaseRate1;
				$new_val=$TotalPurchaseRate;
				EditLog($tblnm,$tblsl,$ufnm,$fldnm,$old_val,$new_val,$edt,$edttm,$eby,$con);
			}
			
			if($SaleRate!=$SaleRate1)
			{
				$fldnm='SaleRate';
				$old_val=$SaleRate1;
				$new_val=$SaleRate;
				EditLog($tblnm,$tblsl,$ufnm,$fldnm,$old_val,$new_val,$edt,$edttm,$eby,$con);
			}
			
			if($SaleTaxableAmount!=$SaleTaxableAmount1)
			{
				$fldnm='SaleTaxableAmount';
				$old_val=$SaleTaxableAmount1;
				$new_val=$SaleTaxableAmount;
				EditLog($tblnm,$tblsl,$ufnm,$fldnm,$old_val,$new_val,$edt,$edttm,$eby,$con);
			}
			
			if($SaleCgst!=$SaleCgst1)
			{
				$fldnm='SaleCgst';
				$old_val=$SaleCgst1;
				$new_val=$SaleCgst;
				EditLog($tblnm,$tblsl,$ufnm,$fldnm,$old_val,$new_val,$edt,$edttm,$eby,$con);
			}
			
			if($SaleSgst!=$SaleSgst1)
			{
				$fldnm='SaleSgst';
				$old_val=$SaleSgst1;
				$new_val=$SaleSgst;
				EditLog($tblnm,$tblsl,$ufnm,$fldnm,$old_val,$new_val,$edt,$edttm,$eby,$con);
			}
			
			if($SaleIgst!=$SaleIgst1)
			{
				$fldnm='SaleIgst';
				$old_val=$SaleIgst1;
				$new_val=$SaleIgst;
				EditLog($tblnm,$tblsl,$ufnm,$fldnm,$old_val,$new_val,$edt,$edttm,$eby,$con);
			}
			
			if($TotalSaleTax!=$TotalSaleTax1)
			{
				$fldnm='TotalSaleTax';
				$old_val=$TotalSaleTax1;
				$new_val=$TotalSaleTax;
				EditLog($tblnm,$tblsl,$ufnm,$fldnm,$old_val,$new_val,$edt,$edttm,$eby,$con);
			}
			
			if($TotalSaleRate!=$TotalSaleRate1)
			{
				$fldnm='TotalSaleRate';
				$old_val=$TotalSaleRate1;
				$new_val=$TotalSaleRate;
				EditLog($tblnm,$tblsl,$ufnm,$fldnm,$old_val,$new_val,$edt,$edttm,$eby,$con);
			}
			
			mysqli_query($con,"UPDATE $TableName SET StockID='$StockID', CompanyType='$CompanyType', Company='$Company', Product='$Product', SupplierID='$SupplierID', SupplierInvoiceNo='$SupplierInvoiceNo', SupplierInvoiceDate='$SupplierInvoiceDate', HsnSac='$HsnSac', Quantity='$Quantity', GstRate='$GstRate', PurchaseRate='$PurchaseRate', PurchaseTaxableAmount='$PurchaseTaxableAmount', PurchaseCgst='$PurchaseCgst', PurchaseSgst='$PurchaseSgst', PurchaseIgst='$PurchaseIgst', TotalPurchaseTax='$TotalPurchaseTax', TotalPurchaseRate='$TotalPurchaseRate', SaleRate='$SaleRate', SaleTaxableAmount='$SaleTaxableAmount', SaleCgst='$SaleCgst', SaleSgst='$SaleSgst', SaleIgst='$SaleIgst', TotalSaleTax='$TotalSaleTax', TotalSaleRate='$TotalSaleRate', udt='$edt', udttm='$edttm', uby='$eby' WHERE sl='$sl'") or die(mysqli_error($con));
			if(file_exists($SupplierBill))
			{
				move_uploaded_file($SupplierBill,$TargetPath);
			}
			
			$msg='Update process is under processing. . . ! ! ! \n Than you. . . ! ! !';
			$returnpage="document.location='StockList.php';";*/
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