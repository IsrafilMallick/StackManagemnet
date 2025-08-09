<?php
$requirelevel=3;
include 'ActiveUsers.php';
$TableName='main_stock';
$FinancialYear=isset($_REQUEST['FinancialYear']) ? $_REQUEST['FinancialYear'] : '';
$Period=isset($_REQUEST['Period']) ? $_REQUEST['Period'] : '';
$GstRate=isset($_REQUEST['GstRate']) ? $_REQUEST['GstRate'] : '';
if($GstRate==""){$GstRate1="";}else{$GstRate1="AND GstRate='$GstRate'";}

$AssumedDate="$FinancialYear-$Period-10";
$StartDate=date("Y-m-01", strtotime($AssumedDate));
$EndDate=date("Y-m-t", strtotime($AssumedDate));

$sql=mysqli_query($con,"SELECT *, bill_sale.BillNo AS BillNo, bill_sale.BillDate AS BillDate, CustomerData.CustomerGstNo AS CustomerGstNo, CustomerData.CustomerName AS CustomerName, CustomerData.Village AS Village, SUM(bill_sale.SaleTaxableAmount) AS SaleTaxableAmount, GstRate, SUM(bill_sale.SaleCgst) AS SaleCgst, SUM(bill_sale.SaleSgst) AS SaleSgst, SUM(bill_sale.SaleIgst) AS SaleIgst, SUM(bill_sale.TotalSaleTax) AS TotalSaleTax, SUM(bill_sale.TotalSaleRate) AS TotalSaleRate FROM bill_sale, CustomerData WHERE CustomerData.CustomerID=bill_sale.CustomerID AND bill_sale.stat='0' AND CustomerData.CustomerGstNo!='' AND bill_sale.BillDate BETWEEN '$StartDate' AND '$EndDate' $GstRate1 GROUP BY bill_sale.BillNo ORDER By bill_sale.sl ASC") or die(mysqli_error($con));
if(mysqli_num_rows($sql)>0)
{
	?>
	<table class="table table-hover table-striped table-bordered">
	<tr>	
		<td id="tblhed" style="width:4%;">Sl No.</td>
		<td id="tblhed" style="width:10%;">Bill No.</td>
		<td id="tblhed" style="width:15%;">Customer Name</td>
		<td id="tblhed" style="width:10%;">GST No.</td>
		<td id="tblhed" style="width:10%;">Taxable Value <br />( <i class="fa fa-inr"></i> )</td>
		<td id="tblhed" style="width:5%;">GST Rate <br />(%)</td>
		<td id="tblhed" style="width:7%;">CGST <br />( <i class="fa fa-inr"></i> )</td>
		<td id="tblhed" style="width:7%;">SGST <br />( <i class="fa fa-inr"></i> )</td>
		<td id="tblhed" style="width:7%;">IGST <br />( <i class="fa fa-inr"></i> )</td>
		<td id="tblhed" style="width:7%;">Total Tax <br />( <i class="fa fa-inr"></i> )</td>
		<td id="tblhed" style="width:10%;">Total Sale Rate <br />( <i class="fa fa-inr"></i> )</td>
	</tr>
	<?php
	$cnt=0;
	$GrandSaleTaxableAmount=0;
	$GrandSaleCgst=0;
	$GrandSaleSgst=0;
	$GrandSaleIgst=0;
	$GrandTotalSaleTax=0;
	$GrandTotalSaleRate=0;
	while($R=mysqli_fetch_array($sql))
	{
		$cnt++;
		$CustomerGstNo=$R['CustomerGstNo'];
		$CustomerName=$R['CustomerName'];
		$Village=$R['Village'];
	
		$BillNo=$R['BillNo'];
		$BillDate=$R['BillDate'];
		$SaleTaxableAmount=$R['SaleTaxableAmount'];
		$GstRate=$R['GstRate'];
		$SaleCgst=$R['SaleCgst'];
		$SaleSgst=$R['SaleSgst'];
		$SaleIgst=$R['SaleIgst'];
		$TotalSaleTax=$R['TotalSaleTax'];
		$TotalSaleRate=$R['TotalSaleRate'];
		
		$GrandSaleTaxableAmount+=$SaleTaxableAmount;
		$GrandSaleCgst+=$SaleCgst;
		$GrandSaleSgst+=$SaleSgst;
		$GrandSaleIgst+=$SaleIgst;
		$GrandTotalSaleTax+=$TotalSaleTax;
		$GrandTotalSaleRate+=$TotalSaleRate;
		?>
		<tr>
			<td id="tblbody"><?=$cnt?></td>
			<td id="tblbody"><a href="BillPrint.php?BillNo=<?=$BillNo?>" target="_blank"><b><?=$BillNo?></b></a><br />Dated <?=date('d-m-Y', strtotime($BillDate));?></td>
			<td id="tblbody"><?=$CustomerName?>,<br /><?=$Village?></td>
			<td id="tblbody"><?=$CustomerGstNo?></td>
			<td id="tblbody"><?=number_format($SaleTaxableAmount,2)?></td>
			<td id="tblbody"><?=$GstRate?>%</td>
			<td id="tblbody"><?=number_format($SaleCgst,2)?></td>
			<td id="tblbody"><?=number_format($SaleSgst,2)?></td>
			<td id="tblbody"><?=number_format($SaleIgst,2)?></td>
			<td id="tblbody"><?=number_format($TotalSaleTax,2)?></td>
			<td id="tblbody"><?=number_format($TotalSaleRate,2)?></td>
		</tr>
		<?php
	}
	?>
	<tr id="tblhed">
		<td colspan="4">Grand Total</td>
		<td id="tblbody"><?=number_format($GrandSaleTaxableAmount,2)?></td>
		<td id="tblbody">&nbsp;</td>
		<td id="tblbody"><?=number_format($GrandSaleCgst,2)?></td>
		<td id="tblbody"><?=number_format($GrandSaleSgst,2)?></td>
		<td id="tblbody"><?=number_format($GrandSaleIgst,2)?></td>
		<td id="tblbody"><?=number_format($GrandTotalSaleTax,2)?></td>
		<td id="tblbody"><?=number_format($GrandTotalSaleRate,2)?></td>
	</tr>
	</table>
<?php }else{?><center><b><h2><font color="#FF0000"><b>NO RECORD AVAILABLE</b></font></h2></b></center><?php }?>