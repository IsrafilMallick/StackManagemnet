<?php
$requirelevel=3;
include 'ActiveUsers.php';
include("Numbers/Words.php");
$new_ammount_in_word = new Numbers_Words();

$sid=isset($_REQUEST['sid']) ? $_REQUEST['sid'] : '';
$billno=isset($_REQUEST['billno']) ? $_REQUEST['billno'] : '';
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
$sql=mysqli_query($con,"SELECT * FROM CustomerData WHERE sl='4'") or die(mysqli_error($con));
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
if(empty($CustomerGstNo)){$CustomerGstNo='';}
if(empty($CustomerName)){$CustomerName='';}
if(empty($Village)){$Village='';}
if(empty($PostOffice)){$PostOffice='';}
if(empty($PoliceStation)){$PoliceStation='';}
if(empty($District)){$District='';}
if(empty($State)){$State='';}
if(empty($PinCode)){$PinCode='';}
if(empty($MobileNo)){$MobileNo='';}
if(empty($EmailID)){$EmailID='';}

	?>
<div style="position:relative;">
    <div id="tblhed">BILL / TAX INVOICE</div>
    <div class="watermark"><img src="<?=$logo2?>"></div>
    <table border="1" width="800px" align="center" style="border: 2px solid #000000;">
    <tr>
        <td rowspan="3" id="tblbody" style="width:15%; border-right:hidden;"><img src="<?=$logo2?>" style="width:100px;"><br></td>
        <td rowspan="3" width="45%">
            <b><?=strtoupper($BusinessName);?></b><br />
            <?=$OfficeAddress;?><br />
            Mobile : <?=$OfficePhone;?><br />
            Email : <?=$OfficeEmail;?><br />
            Website : <?="www.globalenterprise.in"; //$OfficialWebsite;?><br />
            GSTIN/UIN : <?=$GstNo;?><br />
            State Name : West Bengal, Code : 19
        </td>
        <td width="20%">Invoice No.<br /><b><?="GE/0003/2023-24";?></b></td>
        <td width="20%">Dated<br /><b><?="20.08.2023";?></b></td>
    </tr>
    <tr>
        <td>Buyer's Order No.<br /><b><?php //"2119/CHP/23";?></b><br /></td>
        <td>Dated<br /><b><?php //"14.08.2023";?></b><br /></td>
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
                <td width="25%" style="border-top:none;">Description of Goods</td>
                <td width="7.5%" style="border-top:none;">HSN/SAC</td>
                <td width="7.5%" style="border-top:none;">Quantity</td>
                <td width="10%" style="border-top:none;">Rate</td>
                <td width="10%" style="border-top:none;">Total Amount</td>
                <td width="10%" style="border-top:none;">Taxable Amount</td>
                <td width="5%" style="border-top:none;">GST Rate</td>
                <td width="10%" style="border-top:none;">GST Value</td>
                <td width="10%" style="border-right:none; border-top:none;">Net Amount</td>
            </tr>
            <?php
			$Row=1;
			$RowHeight=480;
            for($i=0;$i<$Row;$i++)
			{
				$RowHeight-=80;
				if($i==0||($i==$Row-1&&$i>1)){$TrStyle='style="vertical-align:top;"';}else{$TrStyle='style="vertical-align:top; border-style:hidden;"';}
				?>
				<tr height="80" id="tblbody" <?=$TrStyle?>>
					<td style="border-left:none;"><?=$i+1;?></td>
					<td><b>HP Laptop</b><br />15S-FQ5202TU<br />Intel Core i5 (12th Gen)/ 8GB RAM/ 512GB SSD/ Windows 11/ MS Office</td>
					<td>84713010</td>
					<td>1 Piece</td>
					<td align="right">48,940.68</td>
					<td align="right">48,940.68</td>
					<td align="right">48,940.68</td>
					<td>18%</td>
                    <td align="right">8,809.32</td>
					<td align="right" style="border-right:none;">57,750.00</td>
				</tr>
				<?php
			}
			for($i=0;$i<$Row;$i++)
			{
				$RowHeight-=80;
				if($i==1||($i==$Row-1&&$i>1)){$TrStyle='style="vertical-align:top;"';}else{$TrStyle='style="vertical-align:top; border-style:hidden;"';}
				?>
				<tr height="80" id="tblbody" <?=$TrStyle?>>
					<td style="border-left:none;"><?=$i+1+1;?></td>
					<td><b>Mobile Phone (Android)</b><br />RAM 6GB, Internal Memory 128GB</td>
					<td>85171300</td>
					<td>1 Piece</td>
					<td align="right">16100.85</td>
					<td align="right">16100.85</td>
					<td align="right">16100.85</td>
					<td>18%</td>
                    <td align="right">2898.15</td>
					<td align="right" style="border-right:none;">18999.00</td>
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
                    <td style="border-top:hidden;">&nbsp;</td>
                    <td style="border-top:hidden; border-right:none;"></td>
                </tr>
				<?php 
			}
			?>
            <tr id="tblhed" style="background-color:#E9E7D3;">
                <td colspan="2" style="border-bottom:none; border-left:none;">Sub Total</td>
                <td style="border-bottom:none;">&nbsp;</td>
                <td style="border-bottom:none;">2 Piece</td>
                <td align="right" style="border-bottom:none;">65,041.53</td>
                <td align="right" style="border-bottom:none;">65,041.53</td>
                <td align="right" style="border-bottom:none;">65,041.53</td>
                <td style="border-bottom:none;">&nbsp;</td>
                <td align="right" style="border-bottom:none;">11,707.47</td>
                <td align="right" style="border-bottom:none; border-right:none;">76,749.00</td>
            </tr>
            <tr style="background-color:#E9E7D3;">
            	<td colspan="6" style="border-bottom:none; border-left:none;">Invoice Value (in words) : <b>Rupees Eighty Thousand Only</b></td>
                <td colspan="3" style="border-bottom:none;" align="right">Total Amount before Tax</td>
                <td style="border-bottom:none; border-right:none;" align="right">65,041.53</td>
            </tr>
            <tr>
            	<td colspan="6" style="border-bottom:none; border-left:none;" id="tblhed">Company's Bank Details</td>
                <td colspan="3" style="border-bottom:none;" align="right">Add : CGST</td>
                <td style="border-bottom:none; border-right:none;" align="right">4,404.66</td>
            </tr>
            <tr>
            	<td rowspan="4" style="border-right:hidden; border-left:none; vertical-align:top">
            	<td rowspan="4" style="border-right:hidden; vertical-align:top">
                A/c Holder's Name <br />
                Bank Name <br />
                A/c No. <br />
                Branch Name <br />
                </td>
                <td id="tblbody" rowspan="4" style="border-right:hidden; vertical-align:top"> : <br /> : <br /> : <br /> : </td>                
                <td colspan="3" rowspan="4" style="border-bottom:none; vertical-align:top">
                <b><?=strtoupper($BusinessName);?></b><br />
                <b>State Bank of India</b><br />
                <b>42002531540</b><br />
                <b>Mayapur (SBIN0015273)</b>
                </td>
                <td colspan="3" align="right">Add : SGST</td>
                <td style="border-right:none;" align="right">4,404.66</td>
            </tr>
            <tr>
                <td colspan="3" align="right">Add : IGST</td>
                <td style="border-right:none;" align="right">2898.15</td>
            </tr>
            <tr>
                <td colspan="3" align="right">Tax Amount : GST</td>
                <td style="border-right:none;" align="right">11,707.47</td>
            </tr>
            <tr>
                <td colspan="3" style="background-color:#E9E7D3;" align="right"><b>Total</b></td>
                <td style="border-right:none; background-color:#E9E7D3;" align="right"><b>76,749.00</b></td>
            </tr>
            <tr>
            	<td colspan="6" rowspan="3" style="border-bottom:none; border-left:none; text-align:justify; padding:5px;">
                Certified that the particulars given above are true and correct.
                Term and Conditions :-<br />
                1. Goods once sold cannot be taken back.<br />
                2. Any discrepancy found in the invoice should be informed immediately at Unloading time. No claim shall be entertained thereafter.<br />
                3. After sales any technical problems is to be attended by the service centre of the respective Company as per norms of the Mfg. Co.
                </td>
                <td colspan="3" align="right">Round Off (+/-)</td>
                <td style="border-right:none;" align="right">0.00</td>
            </tr>
            <tr>
                <td colspan="3" style=" background-color:#E9E7D3;" align="right"><b>Net Payable</b></td>
                <td style="border-right:none; background-color:#E9E7D3;" align="right"><b>76,749.00</b></td>
            </tr>
            <tr>
                <td id="tblbody" colspan="4" rowspan="2" style="border-bottom:none; border-right:none;">
                    <b>For, <?=strtoupper($BusinessName);?></b><br /><br /><br /><br /><br /><br /><br />
                    Authorised Signatory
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