<?php
$requirelevel=3;
include 'ActiveUsers.php';
$TableName='main_stock';
$TempTableName='TempStockRegister';
$StockType=2; //For Sale
$BillNo='';

$ProductCode=isset($_REQUEST['ProductCode']) ? $_REQUEST['ProductCode'] : '';

$BillDate=isset($_REQUEST['BillDate']) ? rawurldecode($_REQUEST['BillDate']) : ''; if($BillDate==''){$BillDate='';}else{$BillDate=date('Y-m-d', strtotime($BillDate));}
$CustomerID=isset($_REQUEST['CustomerID']) ? $_REQUEST['CustomerID'] : '';
$OrderNo=isset($_REQUEST['OrderNo']) ? rawurldecode($_REQUEST['OrderNo']) : '';
$OrderDate=isset($_REQUEST['OrderDate']) ? rawurldecode($_REQUEST['OrderDate']) : ''; if($OrderDate==''){$OrderDate='0000-00-00';}else{$OrderDate=date('Y-m-d', strtotime($OrderDate));}

$ItemType=isset($_REQUEST['ItemType']) ? $_REQUEST['ItemType'] : '';
$Rate=isset($_REQUEST['Rate']) ? rawurldecode($_REQUEST['Rate']) : '';
$Quantity=isset($_REQUEST['Quantity']) ? $_REQUEST['Quantity'] : '';
$TaxableAmount=isset($_REQUEST['TaxableAmount']) ? rawurldecode($_REQUEST['TaxableAmount']) : '';
$CentralGst=isset($_REQUEST['CentralGst']) ? rawurldecode($_REQUEST['CentralGst']) : '';
$StateGst=isset($_REQUEST['StateGst']) ? rawurldecode($_REQUEST['StateGst']) : '';
$IntegratedGst=isset($_REQUEST['IntegratedGst']) ? rawurldecode($_REQUEST['IntegratedGst']) : '';
$TotalTax=isset($_REQUEST['TotalTax']) ? rawurldecode($_REQUEST['TotalTax']) : '';
$TotalRate=isset($_REQUEST['TotalRate']) ? rawurldecode($_REQUEST['TotalRate']) : '';

if($ProductCode==''||$BillDate==''||$CustomerID==''||$ItemType==''||$Rate==''||$Quantity==''||$TaxableAmount==''||$CentralGst==''||$StateGst==''||$IntegratedGst==''||$TotalTax==''||$TotalRate=='')
{
	?><script>alert('Please Fill all fields Correctly. . . .! ! !');</script><?php
}
else
{
	//Product Code er moddhe Box Code / Item Code ,,, haye dhukbe
	$TotCharProductCode=strlen($ProductCode);
	if($TotCharProductCode==10)
	{
		$DataSearch="AND BoxCode='$ProductCode' GROUP BY BoxCode";
		$StockID=substr($ProductCode,0,4);
		$sql=mysqli_query($con,"SELECT BoxCode FROM $TableName WHERE StockID='$StockID' AND stat='0' GROUP BY BoxCode ORDER BY sl ASC LIMIT 0,$Quantity") or die(mysqli_error($con));
		while($R=mysqli_fetch_array($sql))
		{
			$BoxCodes[]=$R['BoxCode'];
		}

		if(count($BoxCodes)==$Quantity)
		{
			if(in_array($ProductCode,$BoxCodes))
			{
				$ProductCode=implode(', ',$BoxCodes);
			}
			else
			{			
				array_pop($BoxCodes);
				array_push($BoxCodes,$ProductCode);
				$ProductCode=implode(', ',$BoxCodes);
			}
			
			foreach($BoxCodes as $BoxCode)
			{
				mysqli_query($con,"UPDATE $TableName SET stat='1', udt='$edt', uby='$eby' WHERE BoxCode='$BoxCode' AND stat='0'") or die(mysqli_error($con));
			}
		}
		else
		{
			?><script>alert('Stock is not available...! ! !');</script><?php
			die();
		}
	}
	else
	if($TotCharProductCode==15)
	{
		$DataSearch="AND ItemCode='$ProductCode' GROUP BY ItemCode";
		$BoxCode=substr($ProductCode,0,10);
		$sql=mysqli_query($con,"SELECT ItemCode FROM $TableName WHERE BoxCode='$BoxCode' AND stat='0' GROUP BY ItemCode ORDER BY sl ASC LIMIT 0,$Quantity") or die(mysqli_error($con));
		while($R=mysqli_fetch_array($sql))
		{
			$ItemCodes[]=$R['ItemCode'];
		}

		if(count($ItemCodes)==$Quantity)
		{
			if(in_array($ProductCode,$ItemCodes))
			{
				$ProductCode=implode(',',$ItemCodes);
			}
			else
			{			
				array_pop($ItemCodes);
				array_push($ItemCodes,$ProductCode);
				$ProductCode=implode(',',$ItemCodes);
			}

			foreach($ItemCodes as $ItemCode)
			{
				mysqli_query($con,"UPDATE $TableName SET stat='1', udt='$edt', uby='$eby' WHERE ItemCode='$ItemCode' AND stat='0'") or die(mysqli_error($con));
			}
		}
		else
		{
			?><script>alert('Stock is not available...! ! !');</script><?php
			die();
		}
	}
	else
	{
		mysqli_query($con,"UPDATE $TableName SET stat='1', udt='$edt', uby='$eby' WHERE StockID='$ProductCode' AND stat='0'") or die(mysqli_error($con));
		$DataSearch="AND StockID='$ProductCode' GROUP BY StockID";
		/*
		$DataSearch="AND StockID='$ProductCode' GROUP BY StockID";
		$StockID=substr($ProductCode,0,4);
		$sql=mysqli_query($con,"SELECT StockID FROM $TableName WHERE StockID='$StockID' AND stat='0' GROUP BY StockID ORDER BY sl ASC LIMIT 0,$Quantity") or die(mysqli_error($con));
		while($R=mysqli_fetch_array($sql))
		{
			$StockIDs[]=$R['StockID'];
		}
		
		if(count($StockIDs)==$Quantity)
		{
			if(in_array($ProductCode,$StockIDs))
			{
				$ProductCode=implode(',',$StockIDs);
			}
			else
			{			
				array_pop($StockIDs);
				array_push($StockIDs,$ProductCode);
				$ProductCode=implode(',',$StockIDs);
			}

			foreach($StockIDs as $StockID)
			{
				echo "UPDATE $TableName SET stat='1', udt='$edt', uby='$eby' WHERE StockID='$StockID' AND stat='0'";
				mysqli_query($con,"UPDATE $TableName SET stat='1', udt='$edt', uby='$eby' WHERE StockID='$StockID' AND stat='0'") or die(mysqli_error($con));
			}
		}
		else
		{
			?><script>alert('Stock is not available...! ! !');</script><?php
			die();
		}
		*/
	}

	$sql=mysqli_query($con,"SELECT * FROM $TableName WHERE stat='1' $DataSearch") or die(mysqli_error($con));
	while($R=mysqli_fetch_array($sql))
	{
		$StockID=$R['StockID'];
		$CompanyType=$R['CompanyType'];
		$Company=$R['Company'];
		$Product=$R['Product'];
		$HsnSac=$R['HsnSac'];
		$GstRate=$R['GstRate'];
	}
	mysqli_query($con,"INSERT INTO $TempTableName(StockID, CompanyType, Company, Product, ProductCode, StockType, ItemType, HsnSac, GstRate, Quantity, Rate, TaxableAmount, CentralGst, StateGst, IntegratedGst, TotalRate, CustomerID, BillNo, BillDate, OrderNo, OrderDate, edt, edttm, eby) VALUES('$StockID', '$CompanyType', '$Company', '$Product', '$ProductCode', '$StockType', '$ItemType', '$HsnSac', '$GstRate', '$Quantity', '$Rate', '$TaxableAmount', '$CentralGst', '$StateGst', '$IntegratedGst', '$TotalRate', '$CustomerID', '$BillNo', '$BillDate', '$OrderNo', '$OrderDate', '$edt', '$edttm', '$eby')") or die(mysqli_error($con));
}
include 'SaleAddShow.php';
?>