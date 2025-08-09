<?php
$requirelevel=3;
include 'ActiveUsers.php';
$TableName='StockRegister';

$sl=isset($_REQUEST['sl']) ? $_REQUEST['sl'] : '';
$sql=mysqli_query($con,"SELECT * FROM $TableName WHERE StockType='1' AND stat='1' AND sl='$sl'") or die(mysqli_error($con));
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
?>
<form name="form" id="form" method="post" action="StockShifts.php" enctype="multipart/form-data">
<input type="hidden" name="sl" id="sl" value="<?=$sl;?>" />
<input type="hidden" name="GstRate" id="GstRate" value="<?=$GstRate;?>" />
<table class="table table-hover table-striped table-bordered">
<tr>
    <td id="tblhed">Suppliers Details</td>
    <td id="tblhed">Description of Goods / Services</td>
    <td id="tblhed">HSN/SAC</td>
    <td id="tblhed">GST Rate</td>
</tr>
<tr>
    <td id="tblbodynm">
        <b>Name :</b> <?=get_value('SupplierData','sl',$SupplierID,'SupplierName','',$con);?><br />
        <b>Invoice No. :</b> <a href="<?=$TargetPath?>" target="_blank"><?=$SupplierInvoiceNo;?></a>
        Dated <?=date('d-m-Y', strtotime($SupplierInvoiceDate));?>
    </td>
    <td id="tblbody">
        <b><?=get_value('ProductData','sl',$Product,'ProductName','',$con);?></b><br />
        <?=get_value('ProductData','sl',$Product,'ProductConfiguration','',$con);?>
    </td>
    <td id="tblbody"><?=$HsnSac;?></td>
    <td id="tblbody"><?=$GstRate;?>%</td>
</tr>
</table>
<hr />
<table class="table table-striped table-bordered">
<tr>
    <td id="tblhed">Transport Type</td>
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
    <td id="tblhed">Purchase</td>
    <td id="tblbodyrow"><input type="text" value="<?=round($Rate,2);?>" class="form-control" readonly="readonly"></td>
    <td id="tblbody"><input type="text" value="<?=$Quantity;?>" class="form-control" readonly="readonly"></td>
    <td id="tblbodyrow"><input type="text" value="<?=round($TaxableAmount,2);?>" class="form-control" readonly="readonly"></td>
    <td id="tblbodyrow"><input type="text" value="<?=round($CentralGst,2);?>" class="form-control" readonly="readonly"></td>
    <td id="tblbodyrow"><input type="text" value="<?=round($StateGst,2);?>" class="form-control" readonly="readonly"></td>
    <td id="tblbodyrow"><input type="text" value="<?=round($IntegratedGst,2);?>" class="form-control" readonly="readonly"></td>
    <td id="tblbodyrow"><input type="text" value="<?=round($TotalTax,2);?>" class="form-control" readonly="readonly"></td>
    <td id="tblbodyrow"><input type="text" value="<?=round($TotalRate,2);?>" class="form-control" readonly="readonly"></td>
</tr>
<?php
if(empty($CentralGst)){$CentralGst=round($TaxableAmount*($GstRate/200),2);}
if(empty($StateGst)){$StateGst=round($TaxableAmount*($GstRate/200),2);}
$TotalTax=$CentralGst+$StateGst+$IntegratedGst;
?>
<tr>
    <td id="tblhed">Sale</td>
    <td id="tblbody">
    	<input type="text" name="SaleRate" id="SaleRate" value="<?=round($Rate,2);?>" class="form-control" onclick="this.select()" onkeypress="return NumberOnly(event)" onblur="GetTaxableAmount('Sale')" />
    </td>
    <td id="tblbody">
        <input type="text" name="Quantity" id="Quantity" value="<?=$Quantity;?>" class="form-control" onclick="this.select()" onkeypress="return NumberOnly(event)" onblur="GetTaxableAmount('Sale')" />
	</td>
    <td id="tblbody">
    	<input type="text" name="SaleTaxableAmount" id="SaleTaxableAmount" value="<?=round($TaxableAmount,2);?>" class="form-control" onclick="this.select()" onkeypress="return NumberOnly(event)" onblur="GetTotalTax('Sale')">
    </td>
    <td id="tblbody">
    	<input type="text" name="SaleCgst" id="SaleCgst" value="<?=round($CentralGst,2);?>" class="form-control" onclick="this.select()" onkeypress="return NumberOnly(event)" onblur="GetTotalTax('Sale')">
    </td>
    <td id="tblbody">
    	<input type="text" name="SaleSgst" id="SaleSgst" value="<?=round($StateGst,2);?>" class="form-control" onclick="this.select()" onkeypress="return NumberOnly(event)" onblur="GetTotalTax('Sale')">
    </td>
    <td id="tblbody">
    	<input type="text" name="SaleIgst" id="SaleIgst" value="<?=round($IntegratedGst,2);?>" class="form-control" onclick="this.select()" onkeypress="return NumberOnly(event)" onblur="GetTotalTax('Sale')">
    </td>
    <td id="tblbodyrow"><input type="text" name="TotalSaleTax" id="TotalSaleTax" value="<?=round($TotalTax,2);?>" class="form-control" onclick="this.select()"></td>
    <td id="tblbodyrow"><input type="text" name="TotalSaleRate" id="TotalSaleRate" value="<?=round($TotalRate,2);?>" class="form-control" onclick="this.select()"></td>
</tr>
</table>
<div align="right"><input type="submit" name="submtbtn" id="submtbtn" value="Submit" class="btn btn-success"></div>
</form>
<script>
function GetTaxableAmount(Text)
{
	var Quantity=$('#Quantity').val();
	var Rate=$('#SaleRate').val();
	var TaxableAmount=Quantity*Rate
	$('#SaleTaxableAmount').val(TaxableAmount);
	GetGST(Text);
}

function GetGST(Text)
{
	var TaxableAmount=$('#'+Text+'TaxableAmount').val();
	var GstRate=$('#GstRate').val();
	
	Cgst=Math.round((TaxableAmount*GstRate/200)*100)/100;
	Sgst=Math.round((TaxableAmount*GstRate/200)*100)/100;
	Igst=0;
	
	$('#'+Text+'TaxableAmount').val(TaxableAmount);
	$('#'+Text+'Cgst').val(Cgst);
	$('#'+Text+'Sgst').val(Sgst);
	$('#'+Text+'Igst').val(Igst);
	GetTotalTax(Text);
}

function GetTotalTax(Text)
{
	var Cgst=$('#'+Text+'Cgst').val();
	var Sgst=$('#'+Text+'Sgst').val();
	var Igst=$('#'+Text+'Igst').val();
	
	var TotalTax=Math.round((Number(Cgst)+Number(Sgst)+Number(Igst))*100)/100;
	$('#Total'+Text+'Tax').val(TotalTax);
	GetTotalRate(Text);
}

function GetTotalRate(Text)
{
	var TaxableAmount=$('#'+Text+'TaxableAmount').val();
	var TotalTax=$('#Total'+Text+'Tax').val();
	
	var TotalRate=Math.round((Number(TaxableAmount)+Number(TotalTax))*100)/100;
	$('#Total'+Text+'Rate').val(TotalRate);
}
</script>
