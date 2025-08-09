<?php
$requirelevel=0;
include 'ActiveUsers.php';
include 'header.php';
$TableName='main_drcr';

$PaymentDate=date('01-04-Y');
$sl=isset($_REQUEST['sl']) ? $_REQUEST['sl'] : '';
if($sl==""){$btnval="Submit"; $btnclass="btn btn-success";}else{$btnval="Update"; $btnclass="btn btn-warning";}
$sql=mysqli_query($con,"SELECT * FROM $TableName WHERE sl='$sl'") or die(mysqli_error($con));
while($R=mysqli_fetch_array($sql))
{
    $FinancialYear=$R['FinancialYear'];
    $MonthSerial=$R['MonthSerial'];
    $UniqueId=$R['UniqueId'];
    $ReferenceNo=$R['ReferenceNo'];
    $VoucherNo=$R['VoucherNo'];
    $BillNo=$R['BillNo'];
    $FromDate=$R['FromDate'];
    $ToDate=$R['ToDate'];
    $PaymentDate=$R['PaymentDate'];
    $PaymentDescription=$R['PaymentDescription'];
    $PaymentType=$R['PaymentType'];
    $FromLedger=$R['FromLedger'];
    $DebitLedger=$R['DebitLedger'];
    $CreditLedger=$R['CreditLedger'];
    $TransactionAmount=$R['TransactionAmount'];
    $BankName=$R['BankName'];
    $BranchName=$R['BranchName'];
    $BranchIFSC=$R['BranchIFSC'];
    $ChequeNo=$R['ChequeNo'];
    $ChequeDate=$R['ChequeDate'];
    $TransactionNo=$R['TransactionNo'];
    $TransactionDate=$R['TransactionDate'];
    $BankDate=$R['BankDate'];
}
if(empty($FinancialYear)){$FinancialYear='';}
if(empty($MonthSerial)){$MonthSerial='';}
if(empty($UniqueId)){$UniqueId='';}
if(empty($ReferenceNo)){$ReferenceNo='';}
if(empty($VoucherNo)){$VoucherNo='';}
if(empty($BillNo)){$BillNo='';}
if(empty($FromDate)){$FromDate='';}
if(empty($ToDate)){$ToDate='';}
if(empty($PaymentDate)){$PaymentDate='';}
if(empty($PaymentDescription)){$PaymentDescription='';}
if(empty($PaymentType)){$PaymentType='';}
if(empty($FromLedger)){$FromLedger='';}
if(empty($DebitLedger)){$DebitLedger='';}
if(empty($CreditLedger)){$CreditLedger='';}
if(empty($TransactionAmount)){$TransactionAmount='';}
if(empty($BankName)){$BankName='';}
if(empty($BranchName)){$BranchName='';}
if(empty($BranchIFSC)){$BranchIFSC='';}
if(empty($ChequeNo)){$ChequeNo='';}
if(empty($ChequeDate)){$ChequeDate='';}
if(empty($TransactionNo)){$TransactionNo='';}
if(empty($TransactionDate)){$TransactionDate='';}
if(empty($BankDate)){$BankDate='';}

if($CreditLedger=='-1'){$Ledger=$DebitLedger;}else
if($DebitLedger=='-1'){$Ledger=$CreditLedger;}else{$Ledger='';}
?>
<html>
<head>
	<link rel="stylesheet" href="dark-hive/jquery.ui.all.css" type="text/css">
    <style type="text/css">
	.ui-datepicker
	{
	   font-family: Arial;
	   font-size: 13px;
	   z-index: 1003 !important;
	   display: none;
	}
	</style>
</head>
<body>
<div class="wrapper row-offcanvas row-offcanvas-left">
	<?php include "left_bar.php";?>
    <aside class="right-side">
        <section class="content-header">
            <h1 align="center"><i class="fa fa-folder-open"></i> Opening Balence</h1>
            <ol class="breadcrumb">
                <li><a href="index.php"><i class="fa fa-briefcase fa-lg"></i> Accounts</a></li>
                <li class="active">Setups</li><li class="active">Opening Balence</li>
            </ol>
        </section>
		<section class="content">
			<div class="box box-success">
<form name="form1" id="form1" method="post" action="OpeningBalances.php">
<input type="hidden" name="sl" id="sl" value="<?=$sl?>">
<div class="table-responsive">
<table class="table table-hover table-striped table-bordered">
<tr>
	<td id="tblhedrow">Transaction Date : </td>
    <td><input type="text" name="PaymentDate" id="PaymentDate" value="<?=$PaymentDate?>" placeholder="DD-MM-YYYY" class="form-control dt" onBlur="show()"></td>
    <td id="tblhedrow">Ledger Name :</td>
    <td id="tblbodynm" style="width:35%;">
    <select id="Ledger" name="Ledger" class="form-control" onChange="show()">
    <option value="">---Select---</option>
    <?php 
    $sql=mysqli_query($con,"SELECT * FROM account_ledg WHERE stat=0 AND sl>0 AND (PrimarySerial BETWEEN 1 AND 2) ORDER BY LedgerName");
    while($R=mysqli_fetch_array($sql))
    {
		$LedgerSerial=$R['sl'];
		$PrimarySerial=$R['PrimarySerial'];
		$GroupSerial=$R['GroupSerial'];
		$LedgerName=$R['LedgerName'];
		if($PrimarySerial==1){$cldgr=" (Dr+)";}else
		if($PrimarySerial==2){$cldgr=" (Cr-)";}
		?><option value="<?=$LedgerSerial;?>"<?=$LedgerSerial==$Ledger? 'selected' : ''?>><?=$LedgerName.$cldgr?>(<?=GetDebitCreditRupees($LedgerSerial,$edt,0,$con)?>/-)</option><?php
    }
    ?>
    </select>
    </td>
</tr>
<tr>
    <td id="tblhedrow">Amount ( <i class="fa fa-inr"></i> ) :</td>
	<td id="tblbodynm"><input type="text" name="TransactionAmount" id="TransactionAmount" value="<?=$TransactionAmount?>" class="form-control" onKeyPress="return check(event)" onKeyUp="show()"></td>
    <td id="tblhedrow">Narration :</td>
	<td  id="tblbodynm"><input type="text" name="PaymentDescription" id="PaymentDescription" value="<?=$PaymentDescription?>" class="form-control" onKeyUp="show()" /></td>
</tr>
<tr>
    <td colspan="4" id="tblbody"><input type="submit" name="submtbtn" id="submtbtn" value="<?=$btnval?>" class="<?=$btnclass?>"></td>
</tr>
</table>
</div>
</form>
<hr />
<div id="show"></div>
            </div>
		</section>
    </aside>
</div>
</body>
</html>
<script>
$('#Ledger').chosen({no_results_text: "Oops, nothing found!",});
show();
function show()
{
	var PaymentDate=document.getElementById('PaymentDate').value;
	var Ledger=document.getElementById('Ledger').value;
	var TransactionAmount=document.getElementById('TransactionAmount').value;
	var PaymentDescription=encodeURI(document.getElementById('PaymentDescription').value);
	$('#show').load('OpeningBalanceShow.php?PaymentDate='+PaymentDate+'&Ledger='+Ledger+'&TransactionAmount='+TransactionAmount+'&PaymentDescription='+PaymentDescription).fadeIn('fast');
}
</script>