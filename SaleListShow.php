<?php
$requirelevel=3;
include 'ActiveUsers.php';
$TableName='bill_sale';

$CompanyType=isset($_REQUEST['CompanyType']) ? $_REQUEST['CompanyType'] : '';
$Company=isset($_REQUEST['Company']) ? $_REQUEST['Company'] : '';
$Product=isset($_REQUEST['Product']) ? $_REQUEST['Product'] : '';
$CustomerID=isset($_REQUEST['CustomerID']) ? $_REQUEST['CustomerID'] : '';
$FromDate=isset($_REQUEST['FromDate']) ? $_REQUEST['FromDate'] : '';
$ToDate=isset($_REQUEST['ToDate']) ? $_REQUEST['ToDate'] : '';
$srch=isset($_REQUEST['srch']) ? rawurldecode($_REQUEST['srch']) : '';

if($CompanyType==""){$CompanyType1="";}else{$CompanyType1="AND CompanyType='$CompanyType'";}
if($Company==""){$Company1="";}else{$Company1="AND Company='$Company'";}
if($Product==""){$Product1="";}else{$Product1="AND Product='$Product'";}
if($CustomerID==""){$CustomerID1="";}else{$CustomerID1="AND CustomerID='$CustomerID'";}
if($FromDate==""&&$ToDate=="")
{
	$DateSearch="";
}
else
{
	$FromDate=date('Y-m-d', strtotime($FromDate));
	$ToDate=date('Y-m-d', strtotime($ToDate));
	$DateSearch="AND BillDate BETWEEN '$FromDate' AND '$ToDate'";
}

if($srch=='')
{
	$allsrch='';
}
else
{
	$allsrch="AND (StockID LIKE '%$srch%' OR CustomerID LIKE '%$srch%' OR OrderNo LIKE '%$srch%' OR BillNo LIKE '%$srch%' OR CompanyType LIKE '%$srch%' OR Company LIKE '%$srch%' OR Product LIKE '%$srch%' OR BoxCode LIKE '%$srch%' OR ItemCode LIKE '%$srch%' OR HsnSac LIKE '%$srch%' OR Quantity LIKE '%$srch%' OR GstRate LIKE '%$srch%' OR PurchaseRate LIKE '%$srch%' OR PurchaseTaxableAmount LIKE '%$srch%' OR PurchaseCgst LIKE '%$srch%' OR PurchaseSgst LIKE '%$srch%' OR PurchaseIgst LIKE '%$srch%' OR TotalPurchaseTax LIKE '%$srch%' OR TotalPurchaseRate LIKE '%$srch%' OR SaleRate LIKE '%$srch%' OR SaleTaxableAmount LIKE '%$srch%' OR SaleCgst LIKE '%$srch%' OR SaleSgst LIKE '%$srch%' OR SaleIgst LIKE '%$srch%' OR TotalSaleTax LIKE '%$srch%' OR TotalSaleRate LIKE '%$srch%')";
}

$pno=isset($_REQUEST['pno']) ? $_REQUEST['pno'] : '';
$ps=isset($_REQUEST['ps']) ? $_REQUEST['ps'] : '';
if($ps==""){$ps=20;}
if($pno==""){$pno=1;}
$start=($pno-1)*$ps;

$sql=mysqli_query($con,"SELECT * FROM $TableName WHERE sl>0 $CompanyType1 $Company1 $Product1 $CustomerID1 $DateSearch $allsrch") or die(mysqli_error($con));
$rcnt=$rcntttl=mysqli_num_rows($sql);
$sql=mysqli_query($con,"SELECT * FROM $TableName WHERE sl>0 $CompanyType1 $Company1 $Product1 $CustomerID1 $DateSearch $allsrch ORDER BY sl DESC LIMIT $start,$ps") or die(mysqli_error($con));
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
        <td id="tblhed" style="width:15%;">Bill No.</td>
        <td id="tblhed" style="width:15%;">Company Type</td>
        <td id="tblhed" style="width:15%;">Company Name</td>
        <td id="tblhed" style="width:20%;">Product Name</td>
        <?php if($userlevel<0){?><td id="tblhed" style="width:15%;">Purchse Rate</td><?php }?>
        <td id="tblhed" style="width:15%;">Sale Rate</td>
        <td id="tblhed" style="width:15%;">Customers' Details</td>
		<td id="tblhed" style="width:10%;">Action</td>
	</tr>
	<?php
	$cnt=0;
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
		$PurchaseRate=$R['PurchaseRate'];
		$PurchaseTaxableAmount=$R['PurchaseTaxableAmount'];
		$PurchaseCgst=$R['PurchaseCgst'];
		$PurchaseSgst=$R['PurchaseSgst'];
		$PurchaseIgst=$R['PurchaseIgst'];
		$TotalPurchaseTax=$R['TotalPurchaseTax'];
		$TotalPurchaseRate=$R['TotalPurchaseRate'];
		$SaleRate=$R['SaleRate'];
		$SaleTaxableAmount=$R['SaleTaxableAmount'];
		$SaleCgst=$R['SaleCgst'];
		$SaleSgst=$R['SaleSgst'];
		$SaleIgst=$R['SaleIgst'];
		$TotalSaleTax=$R['TotalSaleTax'];
		$TotalSaleRate=$R['TotalSaleRate'];
		$stat=$R['stat'];
		if($stat==1)
		{
			$btnnm="Active";
			$class="fa fa-eye-slash fa-lg";
			$acttl="Click to $btnnm";
			$actbtn="<i class='$class'></i>";
			
		}
		else
		{
			$btnnm="Deactive";
			$class="fa fa-eye fa-lg";
			$acttl="Click to $btnnm";
			$actbtn="<i class='$class'></i>";
		}
		?>
		<tr id="tblbodynm">
            <td id="tblbody"><?php echo $start+$cnt;?></td>
			<td id="tblbody"><a href="BillPrint.php?BillNo=<?=$BillNo?>" target="_blank"><b><?=$BillNo?></b></a><br />Dated <?=date('d-m-Y', strtotime($BillDate));?></td>
            <td id="tblbody"><?=get_value('CompanyType','sl',$CompanyType,'CompanyType','',$con);?></td>
            <td id="tblbody"><?=get_value('ProductData','sl',$Product,'ProductName','',$con);?></td>
            <td id="tblbody"><?=get_value('ProductData','sl',$Product,'ProductName','',$con);?></td>
            <?php if($userlevel<0){?><td align="right">₹ <?=number_format($PurchaseTaxableAmount,2);?></td><?php }?>
            <td align="right">₹ <?=number_format($SaleTaxableAmount,2);?></td>
            <td id="tblbody"><?=get_value('CustomerData','CustomerID',$CustomerID,'CustomerName','',$con);?></td>
        	<td id="tblbody">
            <?php if($userlevel<0){?>
        	<a href="Need to Edit.php?sl=<?=$sl;?>"><i class="fa fa-edit fa-lg" title="Click to Edit" style="cursor:pointer;"></i></a>
            <?php }?>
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