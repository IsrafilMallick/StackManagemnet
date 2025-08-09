<?php
$requirelevel=3;
include 'ActiveUsers.php';
$TableName='main_stock';

$ProductCode=isset($_REQUEST['ProductCode']) ? $_REQUEST['ProductCode'] : '';
if(!empty($ProductCode))
{
	$TotCharProductCode=strlen($ProductCode);
	if($TotCharProductCode==10){$DataSearch="AND BoxCode='$ProductCode' GROUP BY BoxCode";}else
	if($TotCharProductCode==15){$DataSearch="AND ItemCode='$ProductCode' GROUP BY ItemCode";}else{$DataSearch="AND StockID='$ProductCode'";}

	$sql=mysqli_query($con,"SELECT *, SUM(PurchaseTaxableAmount) AS TotalPurchaseTaxableAmount, SUM(PurchaseCgst) AS TotalPurchaseCgst, SUM(PurchaseSgst) AS TotalPurchaseSgst, SUM(PurchaseIgst) AS TotalPurchaseIgst, SUM(SaleRate) AS Rate, SUM(SaleTaxableAmount) AS TaxableAmount, SUM(SaleCgst) AS CentralGst, SUM(SaleSgst) AS StateGst, SUM(SaleIgst) AS IntegratedGst FROM $TableName WHERE stat='0' $DataSearch") or die(mysqli_error($con));
	if(mysqli_num_rows($sql)==0)
	{
		?>
		<script>
        alert('Please Enter Box Code or Item Code correctly. . . .! ! !');
        </script>
        <?php
	}
	else
	{
		while($R=mysqli_fetch_array($sql))
		{
			$sl=$R['sl'];
			$StockID=$R['StockID'];
			$CompanyType=$R['CompanyType'];
			$Company=$R['Company'];
			$Product=$R['Product'];
			$SupplierID=$R['SupplierID'];
			$BoxCode=$R['BoxCode'];
			$ItemCode=$R['ItemCode'];
			$SupplierInvoiceNo=$R['SupplierInvoiceNo'];
			$SupplierInvoiceDate=$R['SupplierInvoiceDate'];
			$HsnSac=$R['HsnSac'];
			$Quantity=$R['Quantity'];
			$GstRate=$R['GstRate'];
			$PurchaseRate=$R['PurchaseRate'];
			
			$TotalPurchaseTaxableAmount=$R['TotalPurchaseTaxableAmount'];
			$TotalPurchaseCgst=$R['TotalPurchaseCgst'];
			$TotalPurchaseSgst=$R['TotalPurchaseSgst'];
			$TotalPurchaseIgst=$R['TotalPurchaseIgst'];
			$TotalPurchaseTax=$R['TotalPurchaseTax'];
			$TotalPurchaseRate=$R['TotalPurchaseRate'];

			$Rate=$R['Rate'];
			$TaxableAmount=$R['TaxableAmount'];
			$CentralGst=$R['CentralGst'];
			$StateGst=$R['StateGst'];
			$IntegratedGst=$R['IntegratedGst'];
			//$TotalSaleTax=$R['TotalSaleTax'];
			//$TotalSaleRate=$R['TotalSaleRate'];
		}
		$PurchaseDetails="$TotalPurchaseTaxableAmount+$TotalPurchaseCgst+$TotalPurchaseSgst+$TotalPurchaseIgst=".$TotalPurchaseTaxableAmount+$TotalPurchaseCgst+$TotalPurchaseSgst+$TotalPurchaseIgst;
		$IntegratedGst=0;
		if(empty($CentralGst)){$CentralGst=round($TaxableAmount*($GstRate/200),2);}
		if(empty($StateGst)){$StateGst=round($TaxableAmount*($GstRate/200),2);}
		$TotalTax=$CentralGst+$StateGst+$IntegratedGst;
		$TotalRate=$TaxableAmount+$TotalTax;

		$sql=mysqli_query($con,"SELECT ProductName, ProductConfiguration, PiecePerBox FROM ProductData WHERE sl='$Product' AND stat='0'") or die(mysqli_error($con));
		while($R=mysqli_fetch_array($sql))
		{
			$ProductName=$R['ProductName'];
			$ProductConfiguration=$R['ProductConfiguration'];
			$PiecePerBox=$R['PiecePerBox'];
		}
		
		if($ProductCode==$BoxCode)
		{
			$ItemType=1;
		}
		else
		if($ProductCode==$ItemCode)
		{
			$ItemType=2;
		}		
		else
		if($ProductCode==$StockID)
		{
			$ItemType=3;
		}
		?>
        <input type="hidden" name="GstRate" id="GstRate" value="<?=$GstRate?>" />
        <hr />
		<table class="table table-hover table-striped table-bordered">
		<tr>
			<td id="tblhed">Company Details</td>
			<td id="tblhed">Description of Goods / Services</td>
			<td id="tblhed">HSN/SAC</td>
			<td id="tblhed">GST Rate</td>
		</tr>
		<tr>
			<td id="tblbody">
			<span id="TypeofCompany"><?=get_value('CompanyType','sl',$CompanyType,'CompanyType','',$con);?></span><br />
			<span id="NameofCompany"><?=get_value('main_company','sl',$Company,'CompanyName','',$con);?></span>
			</td>
			<td id="tblbody" style="width:50%">
				<b><span id="ProductName"><?=$ProductName?></span></b><br />
				<span id="ProductConfiguration" title="<?=$PurchaseDetails;?>" style="cursor:pointer;"><?=$ProductConfiguration?></span>
			</td>
			<td id="tblbody"><span id="HsnSac"><?=$HsnSac?></span></td>
			<td id="tblbody"><span id="GstRate"><?=$GstRate?></span>%</td>
		</tr>
		</table>
		<hr />
		<table class="table table-striped table-bordered">
		<tr>
			<td id="tblhed" style="width:7%">Item Type</td>
			<td id="tblhed">Rate</td>
			<td id="tblhed">Quantity</td>
			<td id="tblhed">Taxable Amount</td>
			<td id="tblhed">CGST</td>
			<td id="tblhed">SGST</td>
			<td id="tblhed">IGST</td>
			<td id="tblhed">GST Value</td>
			<td id="tblhed">Total Rate</td>
		</tr>
		<tr>
			<td id="tblhed">
				<select name="ItemType" id="ItemType" class="form-control">
				<?php
				for($i=1;$i<count($ItemTypes);$i++)
				{
					?><option value="<?=$i?>" <?=$i==$ItemType ? 'selected' : ''?>><?=$ItemTypes[$i];?></option><?php
				}
				?>
				</select>
			</td>
			<td id="tblbody">
				<input type="text" name="Rate" id="Rate" value="<?=$Rate;?>" class="form-control" onclick="this.select()" onkeypress="return NumberOnly(event)" onblur="GetTaxableAmount()" />
			</td>
			<td id="tblbody">
				<input type="text" name="Quantity" id="Quantity" value="<?=$Quantity;?>" class="form-control" onclick="this.select()" onkeypress="return NumberOnly(event)" onblur="GetTaxableAmount()" />
			</td>
			<td id="tblbody">
				<input type="text" name="TaxableAmount" id="TaxableAmount" value="<?=$TaxableAmount;?>" class="form-control" onclick="this.select()" onkeypress="return NumberOnly(event)" onblur="GetGST()">
			</td>
			<td id="tblbody">
				<input type="text" name="CentralGst" id="CentralGst" value="<?=$CentralGst;?>" class="form-control" onclick="this.select()" onkeypress="return NumberOnly(event)" onblur="GetTotalTax('Sale')">
			</td>
			<td id="tblbody">
				<input type="text" name="StateGst" id="StateGst" value="<?=$StateGst;?>" class="form-control" onclick="this.select()" onkeypress="return NumberOnly(event)" onblur="GetTotalTax('Sale')">
			</td>
			<td id="tblbody">
				<input type="text" name="IntegratedGst" id="IntegratedGst" value="<?=$IntegratedGst;?>" class="form-control" onclick="this.select()" onkeypress="return NumberOnly(event)" onblur="GetTotalTax('Sale')">
			</td>
			<td id="tblbodyrow"><input type="text" name="TotalTax" id="TotalTax" value="<?=$TotalTax;?>" class="form-control" onclick="this.select()"></td>
			<td id="tblbodyrow"><input type="text" name="TotalRate" id="TotalRate" value="<?=$TotalRate;?>" class="form-control" onclick="this.select()"></td>
		</tr>
		</table>
		<hr />
		<div class="card-footer" style="text-align:center;">
			<input type="button" name="AddSale" id="AddSale" value=" Add " class="btn btn-sm btn-info" onclick="SaleAdd()">
		</div>
		<?php
	}
}
?>