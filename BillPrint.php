<?php
$requirelevel=3;
$TableName='StockRegister';
include 'ActiveUsers.php';
include("Numbers/Words.php");
$new_ammount_in_word = new Numbers_Words();

$BillNo=isset($_REQUEST['BillNo']) ? $_REQUEST['BillNo'] : '';
$prntcopy=isset($_REQUEST['prntcopy']) ? $_REQUEST['prntcopy'] : 1;
?>
<link rel="stylesheet" paytype="text/css" href="css/mystyle.css" />
<link rel="stylesheet" paytype="text/css" href="css/font-awesome.css" />
<link rel="icon" href="<?php echo $logo1?>" width="5" height="7" >
<style>
td
{
	border: 1px solid black;
}

table 
{
	border-collapse: collapse;
}
</style>
<?php
$sql=mysqli_query($con,"SELECT * FROM $TableName WHERE StockType='2' AND BillNo='$BillNo' ") or die(mysqli_error($con));
while($R=mysqli_fetch_array($sql))
{
	$sl=$R['sl'];
    $StockID=$R['StockID'];
    $CompanyType=$R['CompanyType'];
    $Company=$R['Company'];
    $Product[]=$R['Product'];
    $ProductCode[]=$R['ProductCode'];
    $SupplierID=$R['SupplierID'];
    $SupplierInvoiceNo=$R['SupplierInvoiceNo'];
    $SupplierInvoiceDate=$R['SupplierInvoiceDate'];
    $StockType=$R['StockType'];
    $ItemType[]=$R['ItemType'];
    $HsnSac[]=$R['HsnSac'];
    $GstRate[]=$R['GstRate'];
    $Quantity[]=$R['Quantity'];
    $Rate[]=$R['Rate'];
    $TaxableAmount[]=$R['TaxableAmount'];
    $CentralGst[]=$CGST=$R['CentralGst'];
    $StateGst[]=$SGST=$R['StateGst'];
    $IntegratedGst[]=$IGST=$R['IntegratedGst'];
    $TotalRate[]=$R['TotalRate'];
    $CustomerID=$R['CustomerID'];
    $BillNo=$R['BillNo'];
    $BillDate=$R['BillDate'];
    $OrderNo=$R['OrderNo'];
    $OrderDate=$R['OrderDate'];
    $VehicleID=$R['VehicleID'];
	
	$TotalTax[]=$CGST+$SGST+$IGST;
	
    //$BoxCode=$R['BoxCode'];
    //$ItemCode=$R['ItemCode'];
}
if($OrderDate=='0000-00-00'){$OrderDate='<br>';}else{$OrderDate=date('d-m-Y', strtotime($OrderDate));}
if($BillDate=='0000-00-00'){$BillDate='<br>';}else{$BillDate=date('d-m-Y', strtotime($BillDate));}

$sql=mysqli_query($con,"SELECT * FROM CustomerData WHERE CustomerID='$CustomerID'") or die(mysqli_error($con));
while($R=mysqli_fetch_array($sql))
{
    $sl=$R['sl'];
    $CustomerGstNo=$R['CustomerGstNo'];
    $CustomerName=$R['CustomerName'];
    $Village=$R['Village'];
    $PostOffice=$R['PostOffice'];
    $PoliceStation=$R['PoliceStation'];
    $District=$R['District'];
    $State=$R['State'];
    $PinCode=$R['PinCode'];
    $MobileNo=$R['MobileNo'];
    $EmailID=$R['EmailID'];
}
?>
<div style="position:relative;">
    <div id="tblhed" style="font-size:18px;">BILL / TAX INVOICE</div>
    <div class="watermark"><img src="<?=$logo2?>"></div>
    <table border="1" width="800px" align="center" style="border: 2px solid #000000;">
    <tr>
        <td rowspan="3" id="tblbody" style="width:15%; border-right:hidden;"><img src="<?=$logo2?>" style="width:100px;"><br></td>
        <td rowspan="3" width="45%">
            <b><?=strtoupper($BusinessName);?></b><br />
            <?=$OfficeAddress;?><br />
            Mobile : <?=$OfficePhone;?><br />
            Email : <?=$OfficeEmail;?><br />
            Website : <?=$OfficialWebsite;?><br />
            GSTIN/UIN : <?=$BusinessGstNo;?><br />
            State Name : <?=get_value('GstStateCode','StateCode',substr($BusinessGstNo, 0, 2),'StateName','',$con);?>, Code : <?=substr($BusinessGstNo, 0, 2);?>
        </td>
        <td width="20%" style="vertical-align:top;">Invoice No.<br /><b><?=$BillNo;?></b></td>
        <td width="20%">Dated<br /><b><?=$BillDate;?></b></td>
    </tr>
    <tr>
        <td style="vertical-align:top;">Buyer's Order No.<br /><b><?=$OrderNo;?></b></td>
        <td>Dated<br /><b><?=$OrderDate;?></b></td>
    </tr>
    <tr><td colspan="2" rowspan="2">&nbsp;</td></tr>
    <tr>
        <td colspan="2" style="padding:5px;">
            Buyer (Bill to)<br />
            <b><?=$CustomerName;?></b><br />
            <?=$Village;?><br />
            <?="$PostOffice, $PoliceStation, $District, $State - $PinCode";?><br />
            Mobile : <?=$MobileNo;?><br />
            Email : <?=$EmailID;?><br />
            <?php
			if($CustomerGstNo!='')
			{
				?>
                GSTIN/UIN : <?=$CustomerGstNo;?><br />
                State Name : <?=get_value('GstStateCode','StateCode',substr($CustomerGstNo, 0, 2),'StateName','',$con);?>, Code : <?=substr($CustomerGstNo, 0, 2);?>
                <?php 
			}
			?>
        </td>
    </tr>
    <tr>
        <td colspan="4" style="padding:0">
            <table width="100%">
            <tr id="tblhed" style="background-color:#E9E7D3; height:40px;">
                <td width="5%" style="border-left:none; border-top:none;">Sl No.</td>
                <td width="35%" style="border-top:none;">Description of Goods / Services</td>
                <td width="7.5%" style="border-top:none;">HSN/SAC</td>
                <td width="10%" style="border-top:none;">Rate</td>
                <td width="7.5%" style="border-top:none;">Quantity</td>
                <td width="10%" style="border-top:none;">Taxable Amount</td>
                <td width="5%" style="border-top:none;">GST Rate</td>
                <td width="10%" style="border-top:none;">GST Value</td>
                <td width="10%" style="border-right:none; border-top:none;">Net Amount</td>
            </tr>
            <?php
			$Row=count($Product);
			$RowHeight=480;
            for($i=0;$i<$Row;$i++)
			{
				$RowHeight-=30;
				if($i==0||($i==$Row-1&&$i>1)){$TrStyle='style="vertical-align:top;"';}else{$TrStyle='style="vertical-align:top; border-style:hidden;"';}
				?>
				<tr height="30" id="tblbody" <?=$TrStyle?>>
					<td style="border-left:none;"><?=$i+1;?></td>
					<td align="left"><?=get_value('ProductData','sl',$Product[$i],'ProductName','',$con);?><br /><?=$ProductCode[$i];?></td>
					<td><?=$HsnSac[$i];?></td>
					<td align="right"><?=number_format($Rate[$i],2);?></td>
					<td><?=$Quantity[$i];?> <?=$ItemTypes[$ItemType[$i]];?></td>
					<td align="right"><?=number_format($TaxableAmount[$i],2);?></td>
					<td><?=$GstRate[$i];?>%</td>
					<td align="right"><?=number_format($TotalTax[$i],2);?></td>
					<td align="right" style="border-right:none;"><?=number_format($TotalRate[$i],2);?></td>
				</tr>
				<?php
			}
			
			if($RowHeight>0)
			{
				?>
                <tr height="<?=$RowHeight?>">
                	<td style="border-top:hidden; border-left:none;">&nbsp;</td>
                    <td style="border-top:hidden;">&nbsp;</td>
                    <td style="border-top:hidden;">&nbsp;</td>
                    <td style="border-top:hidden;">&nbsp;</td>
                    <td style="border-top:hidden;">&nbsp;</td>
                    <td style="border-top:hidden;">&nbsp;</td>
                    <td style="border-top:hidden;">&nbsp;</td>
                    <td style="border-top:hidden;">&nbsp;</td>
                    <td style="border-top:hidden; border-right:none;"></td>
                </tr>
				<?php 
			}
			?>
            <tr id="tblhed" style="background-color:#E9E7D3;">
                <td colspan="2" style="border-bottom:none; border-left:none;">Sub Total</td>
                <td style="border-bottom:none;">&nbsp;</td>
                <td align="right" style="border-bottom:none;">&nbsp;</td>
                <td style="border-bottom:none;"><?=array_sum($Quantity);?></td>
                <td align="right" style="border-bottom:none;"><?=number_format(array_sum($TaxableAmount),2);?></td>
                <td style="border-bottom:none;">&nbsp;</td>
                <td align="right" style="border-bottom:none;"><?=number_format(array_sum($TotalTax),2);?></td>
                <td align="right" style="border-bottom:none; border-right:none;"><?=number_format(array_sum($TotalRate),2);?></td>
            </tr>
            <tr style="background-color:#E9E7D3;">
            	<td colspan="5" style="border-bottom:none; border-left:none;">Invoice Value (in words) : <b><?=ucwords($new_ammount_in_word->toWords(array_sum($TotalRate)))?> Only</b></td>
                <td colspan="3" style="border-bottom:none;" align="right">Total Amount before Tax</td>
                <td style="border-bottom:none; border-right:none;" align="right"><?=number_format(array_sum($TaxableAmount),2);?></td>
            </tr>
            <tr>
            	<td colspan="6" style="border-bottom:none; border-left:none;" id="tblhed">Company's Bank Details</td>
                <td colspan="2" style="border-bottom:none;" align="right">Add : CGST</td>
                <td style="border-bottom:none; border-right:none;" align="right"><?=number_format(array_sum($CentralGst),2);?></td>
            </tr>
            <tr>
            	<td rowspan="4" style="border-right:hidden; border-left:none; vertical-align:top">
            	<td rowspan="4" style="border-right:hidden; vertical-align:top">
                &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; A/c Holder's Name <br />
                &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; Bank Name <br />
                &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; A/c No. <br />
                &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; Branch Name
                </td>
                <td id="tblbody" rowspan="4" style="border-right:hidden; vertical-align:top"><b> : <br /> : <br /> : <br /> : </b></td>                
                <td colspan="3" rowspan="4" style="vertical-align:top">
                <b><?=strtoupper($BusinessName);?></b><br />
                <b>State Bank of India</b><br />
                <b>42002531540</b><br />
                <b>Mayapur (SBIN0015273)</b>
                </td>
                <td colspan="2" align="right">Add : SGST</td>
                <td style="border-right:none;" align="right"><?=number_format(array_sum($StateGst),2);?></td>
            </tr>
            <tr>
                <td colspan="2" align="right">Add : IGST</td>
                <td style="border-right:none;" align="right"><?=number_format(array_sum($IntegratedGst),2);?></td>
            </tr>
            <tr>
                <td colspan="2" align="right">Total Tax : GST</td>
                <td style="border-right:none;" align="right"><?=number_format(array_sum($TotalTax),2);?></td>
            </tr>
            <tr>
                <td colspan="2" style="background-color:#E9E7D3;" align="right"><b>Total</b></td>
                <td style="border-right:none; background-color:#E9E7D3;" align="right"><b><?=number_format(array_sum($TotalRate),2);?></b></td>
            </tr>
            <tr>
            	<td colspan="6" rowspan="3" style="border-bottom:none; border-left:none; text-align:justify; padding:5px;">
                Certified that the particulars given above are true and correct.
                Term and Conditions :-<br />
                1. Goods once sold cannot be taken back.<br />
                2. Any discrepancy found in the invoice should be informed immediately at Unloading time. No claim shall be entertained thereafter.<br />
                3. After sales any technical problems is to be attended by the Service Centre of the respective Company as per norms of the Mfg. Co.
                </td>
                <td colspan="2" align="right">Round (+/-)</td>
                <td style="border-right:none;" align="right">
                <?php
				$TotalRate=array_sum($TotalRate);
                $LastDigit=($TotalRate*100)%100;
				if($LastDigit>=50)
				{
					$Sign='+';
					$RoundOff=1-($LastDigit/100);
					$TotalRate=$TotalRate+$RoundOff;
				}
				else
				{
					$Sign='-';
					$RoundOff=$LastDigit/100;
					$TotalRate=$TotalRate-$RoundOff;
				}
				echo $Sign.number_format($RoundOff,2);
				?>
                </td>
            </tr>
            <tr>
                <td colspan="2" style=" background-color:#E9E7D3;" align="right"><b>Net Payable</b></td>
                <td style="border-right:none; background-color:#E9E7D3;" align="right"><b><?=number_format($TotalRate,2)?></b></td>
            </tr>
            <tr>
                <td id="tblbody" colspan="3" rowspan="2" style="border-bottom:none; border-right:none;">
                    <b><font size="-1">For, <?=strtoupper($BusinessName);?></font></b><br /><br /><br /><!--<img src="pic/Afija_Sign.png" width="70%" />--><br /><br /><br />
                    Authorized Signatory
                </td>
            </tr>
            <tr height="50">
            	<td id="tblhed" colspan="6" style="border-bottom:none; border-left:none; vertical-align:bottom; color:#CCC;">Customer's Signature</td>
            </tr>
            </table>
        </td>
    </tr>
    </table>
</div>