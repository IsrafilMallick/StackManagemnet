<?php
$requirelevel=3;
include 'ActiveUsers.php';
include 'header.php';
$TableName='main_stock';

$sl=isset($_REQUEST['sl']) ? $_REQUEST['sl'] : '';
if($sl==""){$btnval="Submit"; $btnclass="btn btn-success";}else{$btnval="Update"; $btnclass="btn btn-warning";}

$sql=mysqli_query($con,"SELECT * FROM $TableName WHERE sl='$sl'") or die(mysqli_error($con));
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
}
if(empty($sl)){$sl='';}
if(empty($StockID)){$StockID='';}
if(empty($CompanyType)){$CompanyType='';}
if(empty($Company)){$Company='';}
if(empty($Product)){$Product='';}
if(empty($SupplierID)){$SupplierID='';}
if(empty($BoxCode)){$BoxCode='';}
if(empty($ItemCode)){$ItemCode='';}
if(empty($SupplierInvoiceNo)){$SupplierInvoiceNo='';}
if(empty($SupplierInvoiceDate)){$SupplierInvoiceDate=date('d-m-Y', strtotime($edt));}
if(empty($HsnSac)){$HsnSac='';}
if(empty($Quantity)){$Quantity='';}
if(empty($GstRate)){$GstRate='';}
if(empty($PurchaseRate)){$PurchaseRate='';}
if(empty($PurchaseTaxableAmount)){$PurchaseTaxableAmount='';}
if(empty($PurchaseCgst)){$PurchaseCgst='';}
if(empty($PurchaseSgst)){$PurchaseSgst='';}
if(empty($PurchaseIgst)){$PurchaseIgst='';}
if(empty($TotalPurchaseTax)){$TotalPurchaseTax='';}
if(empty($TotalPurchaseRate)){$TotalPurchaseRate='';}
if(empty($SaleRate)){$SaleRate='';}
if(empty($SaleTaxableAmount)){$SaleTaxableAmount='';}
if(empty($SaleCgst)){$SaleCgst='';}
if(empty($SaleSgst)){$SaleSgst='';}
if(empty($SaleIgst)){$SaleIgst='';}
if(empty($TotalSaleTax)){$TotalSaleTax='';}
if(empty($TotalSaleRate)){$TotalSaleRate='';}
if(empty($SupplierBill)){$SupplierBill='';}
?>
	<div class="wrapper row-offcanvas row-offcanvas-left">
		<?php include "left_bar.php";?>
		<aside class="right-side">
			<section class="content-header">
                <h1 align="center"><i class="fa fa-list-ol fa-lg"></i> Sale List</h1>
                <ol class="breadcrumb">
                    <li><a href="index.php"><i class="fa fa-home"></i> Home</a></li>
                    <li class="active">Sale</li>
                    <li class="active"> Sale List</li>
                </ol>
			</section>
  			<section class="content">
    			<div class="box box-success">
                    <div class="box-body">
                    	<div class="row">
                            <div class="col-sm-3">
                                <div class="form-group">
                                    <label id="tblhedrow">Company Type</label>
                                    <select name="CompanyType" id="CompanyType" class="form-control" onchange="show();GetCompany('CompanyDivision','Company',this.value,'3');">
                                    <option value="">--- Select ---</option>
                                    <?php
                                    $sql=mysqli_query($con,"SELECT * FROM CompanyType WHERE stat='0'") or die(mysqli_error($con));
                                    while($R=mysqli_fetch_array($sql))
                                    {
                                        $CompanyTypeSerial=$R['sl'];
                                        $CompanyTypeName=$R['CompanyType'];
                                        ?><option value="<?=$CompanyTypeSerial?>" <?=$CompanyType==$CompanyTypeSerial ? 'selected' : ''?>><?=$CompanyTypeName;?></option><?php
                                    }
                                    ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm-3">
                                <div class="form-group">
                                    <label id="tblhedrow">Company Name</label>
                                    <div id="CompanyDivision">
                                        <select name="Company" id="Company" class="form-control" onchange="show();GetProduct()">
                                        <option value="">--- Select ---</option>
                                        <?php
                                        $sql=mysqli_query($con,"SELECT sl, CompanyName FROM main_company WHERE stat='0'") or die(mysqli_error($con));
                                        while($R=mysqli_fetch_array($sql))
                                        {
                                            $Companysl=$R['sl'];
                                            $CompanyName=$R['CompanyName'];
                                            ?><option value="<?=$Companysl?>" <?=$Companysl==$Company ? 'selected' : ''?>><?=$CompanyName;?></option><?php
                                        }
                                        ?>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-3">
                                <div class="form-group">
                                    <label id="tblhedrow">Product Name</label>
                                    <div id="ProductDivision">
                                        <select name="Product" id="Product" class="form-control" onchange="show()">
                                        <option value="">--- Select ---</option>
                                        <?php
                                        $sql=mysqli_query($con,"SELECT sl, ProductName, PiecePerBox FROM ProductData WHERE stat='0'") or die(mysqli_error($con));
                                        while($R=mysqli_fetch_array($sql))
                                        {
                                            $Productsl=$R['sl'];
                                            $ProductName=$R['ProductName'];
                                            $PiecePerBox=$R['PiecePerBox'];
                                            ?><option value="<?=$Productsl?>" <?=$Productsl==$Product ? 'selected' : ''?>><?=$ProductName;?> @ <?=$PiecePerBox;?> per Box</option><?php
                                        }
                                        ?>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-3">
                                <div class="form-group">
                                    <label id="tblhedrow">Customer Name</label>
                                    <select name="CustomerID" id="CustomerID" class="form-control" onchange="show()" required>
                                    <option value="">--- Select ---</option>
                                    <?php
                                    $CustomerID='';
                                    $sql=mysqli_query($con,"SELECT CustomerID, CustomerName, Village FROM CustomerData WHERE stat='0' ORDER BY CustomerName") or die(mysqli_error($con));
                                    while($R=mysqli_fetch_array($sql))
                                    {
                                        $CustomerIDD=$R['CustomerID'];
                                        $CustomerName=$R['CustomerName'];
                                        $Village=$R['Village'];
                                        ?><option value="<?=$CustomerIDD?>" <?=$CustomerIDD==$CustomerID ? 'selected' : ''?>><?=$CustomerName;?>, <?=$Village;?></option><?php
                                    }
                                    ?>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                        	<div class="col-sm-3">
                                <div class="form-group">
                                    <label id="tblhedrow">From Date</label>
                                    <input type="text" name="FromDate" id="FromDate" value="" class="form-control dt" onchange="show()" />
                                </div>
                            </div>
                            <div class="col-sm-3">
                                <div class="form-group">
                                    <label id="tblhedrow">To Date</label>
                                    <input type="text" name="ToDate" id="ToDate" value="" class="form-control dt" onchange="show()" />
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label id="tblhedrow">Search</label>
                                    <input type="text" name="srch" id="srch" value="" class="form-control" onkeyup="show()" />
                                </div>
                            </div>
                        </div>
                    </div>
                    <div id="ShowData"></div>
				</div>
			</section>
		</aside>
	</div>
	<?php include 'footer.php';?>
</body>
</html>
<script>
$('#CompanyType').chosen({no_results_text: "Oops, nothing found!",});
$('#Company').chosen({no_results_text: "Oops, nothing found!",});
$('#Product').chosen({no_results_text: "Oops, nothing found!",});
$('#CustomerID').chosen({no_results_text: "Oops, nothing found!",});

function GetCompany(TargetFieldDiv,TargetFieldName,SourceFieldValue,FunctionType)
{
	$('#'+TargetFieldDiv).load('GetCompany.php?TargetFieldName='+TargetFieldName+'&SourceFieldValue='+SourceFieldValue+'&FunctionType='+FunctionType).fadeIn('fast');
}

function GetProduct()
{
	var CompanyType=$('#CompanyType').val();
	var Company=$('#Company').val();
	$('#ProductDivision').load('GetProduct.php?CompanyType='+CompanyType+'&Company='+Company+'&FunctionType=1').fadeIn('fast');
}

$(document).ready(function(){show();});
function show()
{
	var CompanyType=$('#CompanyType').val();
	var Company=$('#Company').val();
	var Product=$('#Product').val();
	var CustomerID=$('#CustomerID').val();
	var FromDate=$('#FromDate').val();
	var ToDate=$('#ToDate').val();
	var srch=encodeURI($('#srch').val());
	$('#ShowData').load('SaleListShow.php?CompanyType='+CompanyType+'&Company='+Company+'&Product='+Product+'&CustomerID='+CustomerID+'&FromDate='+FromDate+'&ToDate='+ToDate+'&srch='+srch).fadeIn('fast');
}

function pagnt(pno)
{
   	var ps=$('#ps').val();
	var CompanyType=$('#CompanyType').val();
	var Company=$('#Company').val();
	var Product=$('#Product').val();
	var CustomerID=$('#CustomerID').val();
	var FromDate=$('#FromDate').val();
	var ToDate=$('#ToDate').val();
	var srch=encodeURI($('#srch').val());
	$('#ShowData').load('SaleListShow.php?pno='+pno+'&ps='+ps+'&CompanyType='+CompanyType+'&Company='+Company+'&Product='+Product+'&CustomerID='+CustomerID+'&FromDate='+FromDate+'&ToDate='+ToDate+'&srch='+srch).fadeIn('fast');
	$('#pgn').val=pno;
}

function pagnt1()
{
	var pno=$('#pgn').val();
	pagnt(pno);
}
</script>
