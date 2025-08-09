<?php 
$requirelevel=0;
include 'ActiveUsers.php';
$TableName='main_drcr';
$PaymentType=10; //Opening

$PaymentDate=isset($_REQUEST['PaymentDate']) ? $_REQUEST['PaymentDate'] : '';
$Ledger=isset($_REQUEST['Ledger']) ? $_REQUEST['Ledger'] : '';
$TransactionAmount=isset($_REQUEST['TransactionAmount']) ? $_REQUEST['TransactionAmount'] : '';
$PaymentDescription=isset($_REQUEST['PaymentDescription']) ? rawurldecode($_REQUEST['PaymentDescription']) : '';

$DebitLedger='';
$CreditLedger='';
$PrimarySerial=get_value('account_ledg','sl',$Ledger,'PrimarySerial','',$con);
if($PrimarySerial==1)
{
	$DebitLedger=$Ledger;
	$CreditLedger=-1;
}
else if($PrimarySerial==2)
{
	$DebitLedger=-1;
	$CreditLedger=$Ledger;
}
else if($PrimarySerial==3)
{
	$DebitLedger=-1;
	$CreditLedger=$Ledger;
}
else if($PrimarySerial==4)
{
	$DebitLedger=$Ledger;
	$CreditLedger=-1;
}

if($PaymentDate==""){$PaymentDate1=="0000-00-00";}else{$PaymentDate1="AND PaymentDate='".date('Y-m-d', strtotime($PaymentDate))."'";}
if($DebitLedger==""){$DebitLedger1="";}else{$DebitLedger1="AND DebitLedger='$DebitLedger'";}
if($CreditLedger==""){$CreditLedger1="";}else{$CreditLedger1="AND CreditLedger='$CreditLedger'";}
if($TransactionAmount==""){$TransactionAmount1="";}else{$TransactionAmount1="AND TransactionAmount='$TransactionAmount'";}
if($PaymentDescription==""){$PaymentDescription1="";}else{$PaymentDescription1="AND PaymentDescription LIKE '%$PaymentDescription%'";}

$sql=mysqli_query($con,"SELECT * FROM main_drcr WHERE PaymentType='$PaymentType' $PaymentDate1 $DebitLedger1 $CreditLedger1 $TransactionAmount1 $PaymentDescription1 ORDER BY sl DESC") or die(mysqli_error());
if(mysqli_num_rows($sql)>0)
{
?>
<hr />
<table class="table table-hover table-striped table-bordered">
<tr>
    <td colspan="8" id="tblhedrecord">Total Amount (<i class="fa fa-rupee"></i>) : <span id="TransactionAmount1"><?=$AMNT?></span></td>
</tr>
<tr>	
	<td id="tblhed">Sl</td>
    <td id="tblhed" style="width:13%;">Transaction Date</td>
	<td id="tblhed" style="width:25%;">Description</td>
	<td id="tblhed" style="width:15%;">Voucher / Bill No.</td>
	<td id="tblhed">Debit</td>
	<td id="tblhed">Credit</td>
	<td id="tblhed">Amount ( <i class="fa fa-inr"></i> )</td>
    <td id="tblhed">Actions</td>
</tr>
<?php
$cnt=0;
$AMNT=0;
while($R=mysqli_fetch_array ($sql))
{
	$cnt++;
	$sl=$R['sl'];
	$dt=date('d-m-Y', strtotime($R['PaymentDate']));
	$PaymentDescription=rawurldecode($R['PaymentDescription']);
	$VoucherNo=$R['VoucherNo'];
	$BillNo=$R['BillNo']; if($VoucherNo==""){$VoucherNo=$BillNo;}
	$DebitLedger=$R['DebitLedger'];
	$CreditLedger=$R['CreditLedger'];
	$TransactionAmount=$R['TransactionAmount'];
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
	$table="main_drcr";
	
	$AMNT=$AMNT+$TransactionAmount;
	if($DebitLedger>0){$ldgr=$DebitLedger;}else{$ldgr=$CreditLedger;}
	?>
	<tr>
	<td id="tblbody"><?=$cnt;?></td>
	<td id="tblbody"><?=$dt;?></td>
	<td id="tblbody"><?=$PaymentDescription;?></td>
	<td id="tblbody"><?=$VoucherNo;?></td>
	<td id="tblbody"><?=get_value('account_ledg','sl',$DebitLedger,'LedgerName','',$con)?></td>
	<td id="tblbody"><?=get_value('account_ledg','sl',$CreditLedger,'LedgerName','',$con);?></td>
	<td id="tblbody"><?=$TransactionAmount;?>/-</td>
    <td id="tblbody"><a href="opening_balence.php?sl=<?=$sl;?>"><i class="fa fa-edit fa-lg" title="Click to Edit" style="cursor:pointer;"></i></a></td>
	</tr>
	<?php
}
?>
</table>
<?php }else{?><center><b><h2><font color="#FF0000"><b>NO RECORD AVAILABLE</b></font></h2></b></center><?php }?>
<script>
$('#TransactionAmount1').html('<?=$AMNT?>/-');
</script>