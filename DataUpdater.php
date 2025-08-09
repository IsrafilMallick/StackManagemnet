<?php
$requirelevel=3;
include 'ActiveUsers.php';
$TableName='bill_sale';
//bill_sale
//StockRegister
?>
<table border="1" cellpadding="0">
<tr>
	<th>Sl No.</th>
	<th>OldStockID</th>
	<th>StockID</th>
	<th>Old BoxCode</th>
	<th>BoxCode</th>
	<th>Old ItemCode</th>
	<th>ItemCode</th>
	<th>Product</th>
</tr>
<?php
$cnt=0;
$sql=mysqli_query($con,"SELECT * FROM main_stock") or die(mysqli_error($con));
while($R=mysqli_fetch_array($sql))
{
	$cnt++;
    $sl=$R['sl'];
    $OldStockID=$R['StockID'];
    $OldBoxCode=$R['BoxCode'];
    $OldItemCode=$R['ItemCode'];
    $Product=$R['Product'];
	
	$StockID='S'.substr($OldStockID,3,3);
	$BoxCode=$StockID.'/B'.substr($OldBoxCode,9,4);
	$ItemCode=$BoxCode.'/I'.substr($OldItemCode,17,3);
	?>
    <tr>
    	<td><?=$cnt;?></td>
    	<td><?=$OldStockID;?></td>
    	<td><?=$StockID;?></td>
        <td><?=$OldBoxCode;?></td>
        <td><?=$BoxCode;?></td>
        <td><?=$OldItemCode;?></td>
        <td><?=$ItemCode;?></td>
        <td><?=get_value('ProductData','sl',$Product,'ProductName','',$con);?></td>
    </tr>
    <?php
	//mysqli_query($con,"UPDATE StockRegister SET StockID='$StockID' WHERE StockID='$OldStockID'") or die(mysqli_error($con));
	//mysqli_query($con,"UPDATE main_stock SET StockID='$StockID', BoxCode='$BoxCode', ItemCode='$ItemCode' WHERE sl='$sl'") or die(mysqli_error($con));
}
?>
<?php
/*
?>
<table border="1" cellpadding="0">
<tr>
	<th>Sl No.</th>
	<th>StockID</th>
	<th>CompanyType</th>
	<th>Company</th>
	<th>Product</th>
	<th>SupplierID</th>
	<th>SupplierInvoiceNo</th>
	<th>SupplierInvoiceDate</th>
	<th>StockType</th>
	<th>ItemType</th>
	<th>GstRate</th>
	<th>Quantity</th>
	<th>Rate</th>
	<th>TaxableAmount</th>
	<th>CentralGst</th>
	<th>StateGst</th>
	<th>IntegratedGst</th>
	<th>TotalRate</th>
	<th>CustomerID</th>
	<th>BillNo</th>
	<th>BillDate</th>
	<th>OrderNo</th>
	<th>OrderDate</th>
	<th>VehicleID</th>
	<th>edt</th>
	<th>edttm</th>
	<th>eby</th>
</tr>
<?php
$cnt=0;
//$sql=mysqli_query($con,"SELECT *,COUNT(Product) AS record FROM $TableName GROUP BY BillNo, Product ORDER BY BillDate ASC") or die(mysqli_error($con));
while($R=mysqli_fetch_array($sql))
{
	$cnt++;
	$sl=$R['sl'];
    $StockID=$R['StockID'];
    $CustomerID=$R['CustomerID'];
    $OrderNo=$R['OrderNo'];
    $OrderDate=$R['OrderDate'];
    $BillNo=$R['BillNo'];
    $BillDate=$R['BillDate'];
    $CompanyType=$R['CompanyType'];
    $Company=$R['Company'];
    $Product=$R['Product'];
    $BoxCode=$R['BoxCode'];
    $ItemCode=$R['ItemCode'];
    $HsnSac=$R['HsnSac'];
    $Quantity=$R['Quantity'];
    $GstRate=$R['GstRate'];
	
    $SaleRate=$R['SaleRate'];
    $SaleTaxableAmount=$R['SaleTaxableAmount'];
    $SaleCgst=$R['SaleCgst'];
    $SaleSgst=$R['SaleSgst'];
    $SaleIgst=$R['SaleIgst'];
    $TotalSaleTax=$R['TotalSaleTax'];
    $TotalSaleRate=$R['TotalSaleRate'];
    $edt=$R['edt'];
    $edttm=$R['edttm'];
    $eby=$R['eby'];
	
	$Quantity=$R['record'];
	$StockID='S'.str_pad($Product, 5, '0', STR_PAD_LEFT);

	$StockType='2';
	$ItemType=2;
	$Rate=$SaleTaxableAmount;
	$TaxableAmount=$SaleTaxableAmount*$Quantity;
	if($SaleCgst>0){$CentralGst=round($TaxableAmount*($GstRate/200),2);}else{$CentralGst=$SaleCgst;}
	if($SaleSgst>0){$StateGst=round($TaxableAmount*($GstRate/200),2);}else{$StateGst=$SaleSgst;}
	if($SaleIgst>0){$IntegratedGst=round($TaxableAmount*($GstRate/100),2);}else{$IntegratedGst=$SaleIgst;}
	$TotalRate=$TaxableAmount+$CentralGst+$StateGst+$IntegratedGst;
	
	$VehicleID='';
	?>
    <tr>
    	<td><?=$cnt;?></td>
    	<td><?=$StockID;?></td>
        <td><?=$CompanyType;?></td>
        <td><?=$Company;?></td>
        <td><?=get_value('ProductData','sl',$Product,'ProductName','',$con);?></td>
        <td></td>
        <td></td>
        <td></td>
        <td><?=$StockType;?></td>
        <td><?=$ItemType;?></td>
        <td><?=$GstRate;?></td>
        <td><?=$Quantity;?></td>
        <td><?=$Rate;?></td>
        <td><?=$TaxableAmount;?></td>
        <td><?=$CentralGst;?></td>
        <td><?=$StateGst;?></td>
        <td><?=$IntegratedGst;?></td>
        <td><?=$TotalRate;?></td>
        <td><?=$CustomerID;?></td>
        <td><?=$BillNo;?></td>
        <td><?=$BillDate;?></td>
        <td><?=$OrderNo;?></td>
        <td><?=$OrderDate;?></td>
        <td><?=$VehicleID;?></td>
        <td><?=$edt;?></td>
        <td><?=$edttm;?></td>
        <td><?=$eby;?></td>
    </tr>
    <?php
	mysqli_query($con,"INSERT INTO StockRegister(OrderNo, OrderDate, StockID, CompanyType, Company, Product, StockType, ItemType, HsnSac, GstRate, Quantity, Rate, TaxableAmount, CentralGst, StateGst, IntegratedGst, TotalRate, CustomerID, BillNo, BillDate, edt, edttm, eby) VALUES('$OrderNo', '$OrderDate', '$StockID', '$CompanyType', '$Company', '$Product', '$StockType', '$ItemType', '$HsnSac', '$GstRate', '$Quantity', '$Rate', '$TaxableAmount', '$CentralGst', '$StateGst', '$IntegratedGst', '$TotalRate', '$CustomerID', '$BillNo', '$BillDate', '$edt', '$edttm', '$eby')") or die(mysqli_error($con));

}
*/

/*
?>
<table border="1" cellpadding="0">
<tr>
	<th>Sl No.</th>
	<th>SupplierInvoiceNo</th>
	<th>CompanyType</th>
	<th>Company</th>
	<th>Product</th>
	<th>Quantity</th>
	<th>StockID</th>
	<th>Old Box Code</th>
	<th>New Box Code</th>
	<th>Old Item Code</th>
	<th>New Item Code</th>
</tr>
<?php
$cnt=0;
$xyz=mysqli_query($con,"SELECT *,COUNT(Product) AS record FROM $TableName GROUP BY SupplierInvoiceNo, Product ORDER BY SupplierInvoiceDate ASC") or die(mysqli_error($con));
while($R=mysqli_fetch_array($xyz))
{
	$cnt++;
    $CompanyType=$R['CompanyType'];
    $Company=$R['Company'];
    $SupplierInvoiceNo=$R['SupplierInvoiceNo'];
	$Product=$R['Product'];
	
	$Quantity=$R['record'];
	
	?>
    <tr>
        <td><?=$cnt;?></td>
        <td><?=$SupplierInvoiceNo;?></td>
        <td><?=$CompanyType;?></td>
        <td><?=$Company;?></td>
    <?php
	$sql1=mysqli_query($con,"SELECT * FROM $TableName WHERE SupplierInvoiceNo='$SupplierInvoiceNo' AND Product='$Product' ORDER BY SupplierInvoiceDate ASC") or die(mysqli_error($con));
	$cnt1=0;
	while($R1=mysqli_fetch_array($sql1))
	{
		if($cnt1>0)
		{
			?>
            <tr style="background-color:#FF0">
            	<td><?=$cnt;?>/<?=$cnt1;?></td>
                <td><?=$SupplierInvoiceNo;?></td>
                <td><?=$CompanyType;?></td>
                <td><?=$Company;?></td>
			<?php
			
		}
		$sl=$R1['sl'];
    	$Product=$R1['Product'];
		$StockID='S'.str_pad($Product, 5, '0', STR_PAD_LEFT);
		$BoxCodeOld=$R1['BoxCode'];
    	$ItemCodeOld=$R1['ItemCode'];
		
		$increment=0;
		$abbrev=$StockID.'/B';
		$sql=mysqli_query($con,"SELECT BoxCode FROM main_stock WHERE BoxCode LIKE '$abbrev%' ORDER BY sl DESC LIMIT 0,1");
		while($R=mysqli_fetch_array($sql))
		{
			$BoxCode=$R['BoxCode'];
			$increment=substr($BoxCode,8,5);
		}

		$count=1;
		while($count>0)
		{
			$increment+=1;
			$BoxCode=$abbrev.str_pad($increment, 5, '0', STR_PAD_LEFT);
			$sql=mysqli_query($con,"SELECT sl FROM main_stock WHERE BoxCode='$BoxCode'");
			$count=mysqli_num_rows($sql);
		}
		
		$increment=0;
		$abbrev=$BoxCode.'/I';
		$sql=mysqli_query($con,"SELECT ItemCode FROM main_stock WHERE ItemCode LIKE '$abbrev%' ORDER BY sl DESC LIMIT 0,1");
		while($R=mysqli_fetch_array($sql))
		{
			$ItemCode=$R['ItemCode'];
			$increment=substr($ItemCode,15,5);
		}

		$count=1;
		while($count>0)
		{
			$increment+=1;
			$ItemCode=$abbrev.str_pad($increment, 5, '0', STR_PAD_LEFT);
			$sql=mysqli_query($con,"SELECT sl FROM main_stock WHERE ItemCode='$ItemCode'");
			$count=mysqli_num_rows($sql);
		}
		
		?>
            <td><?=$Product?> => <?=get_value('ProductData','sl',$Product,'ProductName','',$con);?></td>
            <td><?=$Quantity;?></td>
        	<td><?=$StockID;?></td>
            <td><?=$BoxCodeOld;?></td>
            <td><?=$BoxCode;?></td>
            <td><?=$ItemCodeOld;?></td>
            <td><?=$ItemCode;?></td>
        </tr>
        <?php
		mysqli_query($con,"UPDATE $TableName SET StockID='$StockID', BoxCode='$BoxCode', ItemCode='$ItemCode' WHERE sl='$sl' AND SupplierInvoiceNo='$SupplierInvoiceNo' AND Product='$Product' ORDER BY SupplierInvoiceDate ASC") or die(mysqli_error($con));
		$cnt1++;
	}
}
*/
/*
?>
<table border="1" cellpadding="0">
<tr>
	<th>Sl No.</th>
	<th>StockID</th>
	<th>CompanyType</th>
	<th>Company</th>
	<th>Product</th>
	<th>SupplierID</th>
	<th>SupplierInvoiceNo</th>
	<th>SupplierInvoiceDate</th>
	<th>StockType</th>
	<th>ItemType</th>
	<th>GstRate</th>
	<th>Quantity</th>
	<th>Rate</th>
	<th>TaxableAmount</th>
	<th>CentralGst</th>
	<th>StateGst</th>
	<th>IntegratedGst</th>
	<th>TotalRate</th>
	<th>CustomerID</th>
	<th>BillNo</th>
	<th>BillDate</th>
	<th>OrderNo</th>
	<th>OrderDate</th>
	<th>VehicleID</th>
	<th>edt</th>
	<th>edttm</th>
	<th>eby</th>
	<th>udt</th>
	<th>udttm</th>
	<th>uby</th>
	<th>stat</th>
</tr>
<?php
$cnt=0;
$sql=mysqli_query($con,"SELECT *,COUNT(Product) AS record FROM $TableName GROUP BY SupplierInvoiceNo, Product ORDER BY SupplierInvoiceDate ASC") or die(mysqli_error($con));
while($R=mysqli_fetch_array($sql))
{
	$cnt++;
	$sl=$R['sl'];
    //$StockID=$R['StockID'];
    $CompanyType=$R['CompanyType'];
    $Company=$R['Company'];
    $Product=$R['Product'];
    $SupplierID=$R['SupplierID'];
    $SupplierInvoiceNo=$R['SupplierInvoiceNo'];
    $SupplierInvoiceDate=$R['SupplierInvoiceDate'];
    $BoxCode=$R['BoxCode'];
    $ItemCode=$R['ItemCode'];
    $HsnSac=$R['HsnSac'];
    $Quantity=$R['Quantity'];
    $GstRate=$R['GstRate'];
    $SaleRate=$R['SaleRate'];
    $SaleTaxableAmount=$R['SaleTaxableAmount'];
    $SaleCgst=$R['SaleCgst'];
    $SaleSgst=$R['SaleSgst'];
    $SaleIgst=$R['SaleIgst'];
    $TotalSaleTax=$R['TotalSaleTax'];
    $TotalSaleRate=$R['TotalSaleRate'];
    $CustomerID=$R['CustomerID'];
    $BillNo=$R['BillNo'];
    $BillDate=$R['BillDate'];
    $SaleRate=$R['SaleRate'];
    $SaleTaxableAmount=$R['SaleTaxableAmount'];
    $SaleCgst=$R['SaleCgst'];
    $SaleSgst=$R['SaleSgst'];
    $SaleIgst=$R['SaleIgst'];
    $TotalSaleTax=$R['TotalSaleTax'];
    $TotalSaleRate=$R['TotalSaleRate'];
    $edt=$R['edt'];
    $edttm=$R['edttm'];
    $eby=$R['eby'];
    $udt=$R['udt'];
    $udttm=$R['udttm'];
    $uby=$R['uby'];
    $stat=$R['stat'];
	
	$Quantity=$R['record'];
	$StockID='S'.str_pad($Product, 5, '0', STR_PAD_LEFT);

	$StockType=1;
	$ItemType=2;
	$ItemType=2;
	$Rate=$SaleTaxableAmount;
	$TaxableAmount=$SaleTaxableAmount*$Quantity;
	if($SaleCgst>0){$CentralGst=round($TaxableAmount*($GstRate/200),2);}else{$CentralGst=$SaleCgst;}
	if($SaleSgst>0){$StateGst=round($TaxableAmount*($GstRate/200),2);}else{$StateGst=$SaleSgst;}
	if($SaleIgst>0){$IntegratedGst=round($TaxableAmount*($GstRate/100),2);}else{$IntegratedGst=$SaleIgst;}
	$TotalRate=$TaxableAmount+$CentralGst+$StateGst+$IntegratedGst;
	$OrderNo='';
	$OrderDate='';
	$VehicleID='';
	?>
    <tr>
    	<td><?=$cnt;?></td>
    	<td><?=$StockID;?></td>
        <td><?=$CompanyType;?></td>
        <td><?=$Company;?></td>
        <td><?=get_value('ProductData','sl',$Product,'ProductName','',$con);?></td>
        <td><?=$SupplierID;?></td>
        <td><?=$SupplierInvoiceNo;?></td>
        <td><?=$SupplierInvoiceDate;?></td>
        <td><?=$StockType;?></td>
        <td><?=$ItemType;?></td>
        <td><?=$GstRate;?></td>
        <td><?=$Quantity;?></td>
        <td><?=$Rate;?></td>
        <td><?=$TaxableAmount;?></td>
        <td><?=$CentralGst;?></td>
        <td><?=$StateGst;?></td>
        <td><?=$IntegratedGst;?></td>
        <td><?=$TotalRate;?></td>
        <td><?=$CustomerID;?></td>
        <td><?=$BillNo;?></td>
        <td><?=$BillDate;?></td>
        <td><?=$OrderNo;?></td>
        <td><?=$OrderDate;?></td>
        <td><?=$VehicleID;?></td>
        <td><?=$edt;?></td>
        <td><?=$edttm;?></td>
        <td><?=$eby;?></td>
        <td><?=$udt;?></td>
        <td><?=$udttm;?></td>
        <td><?=$uby;?></td>
        <td><?=$stat;?></td>
    </tr>
    <?php
	mysqli_query($con,"INSERT INTO StockRegister(StockID, CompanyType, Company, Product, SupplierID, SupplierInvoiceNo, SupplierInvoiceDate, StockType, ItemType, HsnSac, GstRate, Quantity, Rate, TaxableAmount, CentralGst, StateGst, IntegratedGst, TotalRate, CustomerID, BillNo, BillDate, edt, edttm, eby) VALUES('$StockID', '$CompanyType', '$Company', '$Product', '$SupplierID', '$SupplierInvoiceNo', '$SupplierInvoiceDate', '$StockType', '$ItemType', '$HsnSac', '$GstRate', '$Quantity', '$Rate', '$TaxableAmount', '$CentralGst', '$StateGst', '$IntegratedGst', '$TotalRate', '$CustomerID', '$BillNo', '$BillDate', '$edt', '$edttm', '$eby')") or die(mysqli_error($con));
}
*/
?>
</table>