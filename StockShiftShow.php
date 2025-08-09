<?php
$requirelevel=3;
include 'ActiveUsers.php';
$TableName='StockRegister';

$CompanyType=isset($_REQUEST['CompanyType']) ? $_REQUEST['CompanyType'] : '';
$Company=isset($_REQUEST['Company']) ? $_REQUEST['Company'] : '';
$Product=isset($_REQUEST['Product']) ? $_REQUEST['Product'] : '';
$FromDate=isset($_REQUEST['FromDate']) ? $_REQUEST['FromDate'] : '';
$ToDate=isset($_REQUEST['ToDate']) ? $_REQUEST['ToDate'] : '';
$srch=isset($_REQUEST['srch']) ? rawurldecode($_REQUEST['srch']) : '';
if($CompanyType==""){$CompanyType1="";}else{$CompanyType1="AND CompanyType='$CompanyType'";}
if($Company==""){$Company1="";}else{$Company1="AND Company='$Company'";}
if($Product==""){$Product1="";}else{$Product1="AND Product='$Product'";}

if($FromDate==""&&$ToDate=="")
{
	$DateSearch="";
}
else
{
	$FromDate=date('Y-m-d', strtotime($FromDate));
	$ToDate=date('Y-m-d', strtotime($ToDate));
	$DateSearch="AND SupplierInvoiceDate BETWEEN '$FromDate' AND '$ToDate'";
}

if($srch=='')
{
	$allsrch='';
}
else
{
	$allsrch="AND (StockID LIKE '%$srch%' OR CompanyType LIKE '%$srch%' OR Company LIKE '%$srch%' OR Product LIKE '%$srch%' OR SupplierID LIKE '%$srch%' OR SupplierInvoiceNo LIKE '%$srch%' OR SupplierInvoiceDate LIKE '%$srch%' OR StockType LIKE '%$srch%' OR ItemType LIKE '%$srch%' OR HsnSac LIKE '%$srch%' OR GstRate LIKE '%$srch%' OR Quantity LIKE '%$srch%' OR Rate LIKE '%$srch%' OR TaxableAmount LIKE '%$srch%' OR CentralGst LIKE '%$srch%' OR StateGst LIKE '%$srch%' OR IntegratedGst LIKE '%$srch%' OR TotalRate LIKE '%$srch%')";
}

$pno=isset($_REQUEST['pno']) ? $_REQUEST['pno'] : '';
$ps=isset($_REQUEST['ps']) ? $_REQUEST['ps'] : '';
if($ps==""){$ps=20;}
if($pno==""){$pno=1;}
$start=($pno-1)*$ps;

$sql=mysqli_query($con,"SELECT * FROM $TableName WHERE stat='1' $CompanyType1 $Company1 $Product1 $DateSearch $allsrch") or die(mysqli_error($con));
$rcnt=$rcntttl=mysqli_num_rows($sql);
$sql=mysqli_query($con,"SELECT * FROM $TableName WHERE stat='1' $CompanyType1 $Company1 $Product1 $DateSearch $allsrch ORDER BY stat DESC LIMIT $start,$ps") or die(mysqli_error($con));
$count=mysqli_num_rows($sql);
if($count>0)
{
	?>
	<div align="left">
    	<input sesne="text" name="ps" id="ps" value="<?=$ps;?>" class="form-control" onclick="this.select();" onblur="pagnt1()" style="width:80px;">
    </div>
    <div class="box box-success">
    <table class="table table-hover table-striped table-bordered">
    <tr id="tblhedrecord"><td colspan="<?php if($userlevel<0){?>11<?php }else{?>10<?php }?>">Total Record : <?=$rcntttl?></td></tr>
	<tr>
    	<td id="tblhed" style="width:5%;">Sl No.</td>
        <td id="tblhed">Suppliers Details</td>
        <td id="tblhed">Description of Goods / Services</td>
        <td id="tblhed">HSN/SAC</td>
        <td id="tblhed">Rate</td>
        <td id="tblhed">Quantity</td>
        <td id="tblhed">Taxable Amount</td>
        <td id="tblhed">GST Rate</td>
        <td id="tblhed">GST Value</td>
        <td id="tblhed">Total Rate</td>
        <td id="tblhed">Action</td>
	</tr>
	<?php
	$cnt=0;
	while($R=mysqli_fetch_array($sql))
	{
		$cnt++;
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
		$InvoiceNo=StringReplace($SupplierInvoiceNo,'/','-');
		$TargetPath='SupplierBill/'.$SupplierID.'-'.$InvoiceNo.' Dated '.date('d-m-Y', strtotime($SupplierInvoiceDate)).'.pdf';
		?>
		<tr>
            <td id="tblbody"><?=$start+$cnt;?></td>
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
            <td id="tblbodyrow"><?=number_format($Rate,2);?></td>
            <td id="tblbody"><?=$Quantity;?></td>
            <td id="tblbodyrow"><?=number_format($TaxableAmount,2);?></td>
            <td id="tblbody"><?=$GstRate;?>%</td>
            <td id="tblbodyrow"><?=number_format($TotalTax,2);?></td>
            <td id="tblbodyrow"><?=number_format($TotalRate,2);?></td>
        	<td id="tblbody">
			<?php if($stat==1)
			{
				?><i class="fa fa-truck fa-lg" title="Click here to shift" style="cursor:pointer" onclick="StockShiftModal('<?=$sl?>')"></i><?php
            }
			else
			{
				?><a href="#"><i class="fa fa-building-o fa-lg" style="cursor:pointer"></i></a><?php
			}
			?>
            </td>
        </tr>
		<?php
	}
	?>
	</table>
    </div>
	<?php
	$tp=$rcnt/$ps;
	if(($rcnt%$ps)>0)
	{
		$tp=floor($tp)+1;
	}
	if($pno==1)
	{
		$prev=1;
	}
	else
	{
	$prev=$pno-1;    
	}
	if($pno==$tp)
	{
	 $next=$tp;   
	}
	else
	{
	$next=$pno+1;
	}
	$flt="";
	if($rcnt!=$rcntttl)
	{
		$flt="(filtered from ".$rcntttl." total entries)";
	}
	$to=$start+$cnt;
	if($rcnt<$ps)
	{
		$to=$rcnt;
	}
	?>
	<center>
		<div class="pagination pagination-centered" style="cursor:pointer;">
			<font color="#FF0000"><center><b>Showing <?=$start+1;?> to <?=$to;?> of <?=$rcnt;?> entries <?=$flt?></b></center></font>
			<table style="width:150px; border:none;">
			<tr>
				<td>
					<div class="input-group margin">
						<input type="text" id="pgn" name="pgn" value="<?=$pno;?>" class="form-control" style="text-align:center;" onclick="this.select();">
						<span class="input-group-btn">
							<button class="btn btn-info" type="button" id="srchbtn" onclick="pagnt1()"><b>Go</b></button>
						</span>
					</div>
				</td>
			</tr>
			</table>
			<ul class="pagination pagination-sm inline">
				<li <?php if($pno==1){?>class="disabled"<?php }?>><a onclick="pagnt('1')"><i class="icon-circle-arrow-left"></i>First</a></li>
				<li <?php if($pno==1){?>class="disabled"<?php }?>><a onclick="pagnt('<?=$prev;?>')"><i class="icon-circle-arrow-left"></i>Previous</a></li>
				<?php
				if($tp<=5)
				{
					$n=1;  
					while($n<=$tp)
					{
						?><li <?php if($pno==$n){?>class="active";<?php }?>><a onclick="pagnt('<?=$n;?>')"><?=$n;?></a></li><?php
						$n+=1;
					}  
				}
				else
				{
					if($pno<4)
					{
						$n=1;
						while($n<=5)
						{
							?><li <?php if($pno==$n){?>class="active";<?php }?>><a onclick="pagnt('<?=$n;?>')"><?=$n;?></a></li><?php
							$n+=1;
						}     
					}
					else
					if($pno>$tp-3)
					{
						$n=$tp-5;
						while($n<=5)
						{
							?><li <?php if($pno==$n){?>class="active";<?php }?>><a onclick="pagnt('<?=$n;?>')"><?=$n;?></a></li><?php
							$n+=1;
						}   
					}
					else
					{
						$n=$pno-2; 
						while($n<=$pno+2)
						{
							?><li <?php if($pno==$n){?>class="active";<?php }?>><a onclick="pagnt('<?=$n;?>')"><?=$n;?></a></li><?php
							$n+=1;
						}     
					}
				}
				?>
				<li <?php if($pno==$tp){?>class="disabled"<?php }?>><a onclick="pagnt('<?=$next;?>')">Next<i class="icon-circle-arrow-right"></i></a></li>
				<li <?php if($pno==$tp){?>class="disabled"<?php }?>><a onclick="pagnt('<?=$tp;?>')">Last<i class="icon-circle-arrow-right"></i></a></li>
			</ul>
		</div>
	</center>
	<?php
} else {?><center><b><h2><font color="#FF0000"><b>NO RECORD AVAILABLE</b></font></h2></b></center><?php }
?>