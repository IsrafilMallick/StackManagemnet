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
	$Rate=$R['Rate'];
    $GstRate=$R['GstRate'];
    $PurchaseRate=$R['PurchaseRate'];
    $PurchaseTaxableAmount=$R['PurchaseTaxableAmount'];
    $PurchaseCgst=$R['PurchaseCgst'];
    $PurchaseSgst=$R['PurchaseSgst'];
    $PurchaseIgst=$R['PurchaseIgst'];
    $TotalPurchaseTax=$R['TotalPurchaseTax'];
    $TotalPurchaseRate=$R['TotalPurchaseRate'];
}
if(empty($sl)){$sl='';}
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
if(empty($Rate)){$Rate='';}
if(empty($GstRate)){$GstRate='';}
if(empty($PurchaseRate)){$PurchaseRate='';}
if(empty($PurchaseTaxableAmount)){$PurchaseTaxableAmount='';}
if(empty($PurchaseCgst)){$PurchaseCgst='';}
if(empty($PurchaseSgst)){$PurchaseSgst='';}
if(empty($PurchaseIgst)){$PurchaseIgst='';}
if(empty($TotalPurchaseTax)){$TotalPurchaseTax='';}
if(empty($TotalPurchaseRate)){$TotalPurchaseRate='';}
if(empty($SupplierBill)){$SupplierBill='';}
?>
	<div class="wrapper row-offcanvas row-offcanvas-left">
		<?php include "left_bar.php";?>
		<aside class="right-side">
			<section class="content-header">
                <h1 align="center"><i class="fa fa-edit fa-lg"></i> Stock Entry</h1>
                <ol class="breadcrumb">
                    <li><a href="index.php"><i class="fa fa-home"></i> Home</a></li>
                    <li class="active">Stock</li>
                    <li class="active"> Stock Entry</li>
                </ol>
			</section>
  			<section class="content">
    			<div class="box box-success">
                	<form name="form" id="form" method="post" action="StockEntrys.php" enctype="multipart/form-data">
						<input type="hidden" name="sl" id="sl" value="<?=$sl;?>" />
						<input type="hidden" name="SgstStatus" id="SgstStatus" value="" />
                        <input type="hidden" name="HsnSac" id="HsnSac" value="<?=$HsnSac;?>" class="form-control" onkeypress="return NumberOnly(event)" />
						<input type="hidden" name="GstRate" id="GstRate" value="<?=$GstRate;?>" class="form-control" onkeypress="return NumberOnly(event)" />
                        <div class="box-body">
                        	<div class="row">
                                <div class="col-sm-3">
                                    <div class="form-group">
                                        <label id="tblhedrow">Company Type</label>
                                        <select name="CompanyType" id="CompanyType" class="form-control" onchange="GetCompany('CompanyDivision','Company',this.value,'3');">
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
                                            <select name="Company" id="Company" class="form-control" onchange="GetProduct();show()">
                                            <option value="">--- Select ---</option>
                                            <?php
                                            $sql=mysqli_query($con,"SELECT sl, CompanyName FROM main_company WHERE sl='$Company' AND stat='0'") or die(mysqli_error($con));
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
                                            <select name="Product" id="Product" class="form-control" onchange="GetHsnSac(this.value)">
                                            <option value="">--- Select ---</option>
                                            <?php
                                            $sql=mysqli_query($con,"SELECT sl, ProductName, PiecePerBox FROM ProductData WHERE CompanyType='$CompanyType' AND Company='$Company' AND stat='0'") or die(mysqli_error($con));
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
                                        <label id="tblhedrow">Supplier Name</label>
                                        <select name="SupplierID" id="SupplierID" class="form-control" onchange="SgstAvailability(0,0,0,this.value)" required>
                                        <option value="">--- Select ---</option>
                                        <?php
										$sql=mysqli_query($con,"SELECT sl, SupplierName FROM SupplierData WHERE stat='0' ORDER BY SupplierName") or die(mysqli_error($con));
										while($R=mysqli_fetch_array($sql))
										{
											$SupplierIDD=$R['sl'];
											$SupplierName=$R['SupplierName'];
											?><option value="<?=$SupplierIDD?>" <?=$SupplierIDD==$SupplierID ? 'selected' : ''?>><?=$SupplierName;?></option><?php
										}
										?>
                                        </select>
                                    </div>
								</div>
							</div>
                            <div class="row">
                                <div class="col-sm-3">
                                    <div class="form-group">
                                        <label id="tblhedrow">Supplier Invoice No.</label>
                                        <input type="text" name="SupplierInvoiceNo" id="SupplierInvoiceNo" value="<?=$SupplierInvoiceNo;?>" class="form-control" required />
                                    </div>
								</div>
                                <div class="col-sm-3">
                                    <div class="form-group">
                                        <label id="tblhedrow">Supplier Invoice Date</label>
                                        <input type="text" name="SupplierInvoiceDate" id="SupplierInvoiceDate" value="<?=$SupplierInvoiceDate;?>" class="form-control dt" required />
                                    </div>
								</div>
                                <div class="col-sm-3">
                                    <div class="form-group">
                                        <label id="tblhedrow">Upload Supplier Bill</label>
                                        <input type="file" name="SupplierBill" id="SupplierBill" value="<?=$SupplierBill;?>" accept="application/pdf" class="form-control" />
                                    </div>
								</div>
                                <div class="col-sm-3">
                                    <div class="form-group">
                                        <label id="tblhedrow">Item Type</label>
                                        <select name="ItemType" id="ItemType" class="form-control">
                                        <?php
                                        for($i=1;$i<count($ItemTypes);$i++)
										{
											?><option value="<?=$i?>"><?=$ItemTypes[$i];?></option><?php
										}
										?>
                                        </select>
                                    </div>
								</div>
							</div>
							<div class="row">
                                <div class="col-sm-3">
                                    <div class="form-group">
                                    <label id="tblhedrow">Rate</label>
                                    <input type="text" name="Rate" id="Rate" value="<?=$Rate;?>" class="form-control" onclick="this.select()" onkeypress="return NumberOnly(event)" />
                                    </div>
								</div>
                                <div class="col-sm-3">
                                    <div class="form-group">
                                        <label id="tblhedrow">Quantity</label>
                                        <input type="text" name="Quantity" id="Quantity" value="<?=$Quantity;?>" class="form-control" onclick="this.select()" onkeypress="return NumberOnly(event)" onblur="GetTaxableAmount();GetGST('Purchase')" />
                                    </div>
								</div>
							</div>
                            <hr />
							<div class="row">
                                <div class="col-sm-2">
                                    <div class="form-group">
                                        <label id="tblhedrow">Taxable Amount</label>
                                        <input type="text" name="PurchaseTaxableAmount" id="PurchaseTaxableAmount" value="<?=$PurchaseTaxableAmount;?>" class="form-control" onclick="this.select()" onblur="GetGST('Purchase')">
                                    </div>
								</div>
                                <div class="col-sm-2">
                                    <div class="form-group">
                                        <label id="tblhedrow">CGST</label>
                                        <input type="text" name="PurchaseCgst" id="PurchaseCgst" value="<?=$PurchaseCgst;?>" class="form-control" onclick="this.select()" onblur="GetTotalTax('Purchase')">
                                    </div>
								</div>
                                <div class="col-sm-2">
                                    <div class="form-group">
                                        <label id="tblhedrow">SGST</label>
                                        <input type="text" name="PurchaseSgst" id="PurchaseSgst" value="<?=$PurchaseSgst;?>" class="form-control" onclick="this.select()" onblur="GetTotalTax('Purchase')">
                                    </div>
								</div>
                                <div class="col-sm-2">
                                    <div class="form-group">
                                        <label id="tblhedrow">IGST</label>
                                        <input type="text" name="PurchaseIgst" id="PurchaseIgst" value="<?=$PurchaseIgst;?>" class="form-control" onclick="this.select()" onblur="GetTotalTax('Purchase')">
                                    </div>
								</div>
                                <div class="col-sm-2">
                                    <div class="form-group">
                                        <label id="tblhedrow">Total Tax</label>
                                        <input type="text" name="TotalPurchaseTax" id="TotalPurchaseTax" value="<?=$TotalPurchaseTax;?>" class="form-control" onclick="this.select()">
                                    </div>
								</div>
                                <div class="col-sm-2">
                                    <div class="form-group">
                                        <label id="tblhedrow">Total Rate</label>
                                        <input type="text" name="TotalPurchaseRate" id="TotalPurchaseRate" value="<?=$TotalPurchaseRate;?>" class="form-control" onclick="this.select()">
                                    </div>
								</div>
							</div>
                            <hr />
                            <div class="card-footer" style="text-align:center;">
                                <input type="button" name="StockAdd" id="StockAdd" value=" Add " class="btn btn-sm btn-info" onclick="StockEntryAdd()">
                            </div>
                            <div class="row">
                                <div class="col-sm-12">
                                    <div class="form-group">
                                    	<br />
                                        <div id="StockEntryAddShow"><hr /></div>
                                    </div>
								</div>
							</div>
                            <div class="card-footer" style="text-align:center;">
                                <input type="submit" name="submtbtn" id="submtbtn" value="<?=$btnval?>" class="<?=$btnclass?>">
                            </div>
                        </div>
					</form>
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
$('#SupplierID').chosen({no_results_text: "Oops, nothing found!",});

function GetCompany(TargetFieldDiv,TargetFieldName,SourceFieldValue,FunctionType)
{
	$('#'+TargetFieldDiv).load('GetCompany.php?TargetFieldName='+TargetFieldName+'&SourceFieldValue='+SourceFieldValue+'&FunctionType='+FunctionType).fadeIn('fast');
}

function GetProduct()
{
	var CompanyType=$('#CompanyType').val();
	var Company=$('#Company').val();
	$('#ProductDivision').load('GetProduct.php?CompanyType='+CompanyType+'&Company='+Company+'&FunctionType=2').fadeIn('fast');
}

function GetHsnSac(Product)
{
	$.get('GetHsnSac.php?Product='+Product, function(data) 
	{
		var val=data.split("@");
		$('#HsnSac').val(val.shift());
		$('#GstRate').val(val.shift());
		$('#PurchaseGstRate').val(val.shift());
		$('#SaleGstRate').val(val.shift());
	});
}

function SgstAvailability(GstField,TableName,SearchField,SearchValue)
{
	$.get('SgstAvailability.php?GstField='+GstField+'&TableName='+TableName+'&SearchField='+SearchField+'&SearchValue='+SearchValue, function(SgstStatus) 
	{
		if(SgstStatus){$('#SgstStatus').val(SgstStatus);}
	});
}

function GetTaxableAmount()
{
	var Quantity=$('#Quantity').val();
	var Rate=$('#Rate').val();
	var TaxableAmount=Quantity*Rate
	$('#PurchaseTaxableAmount').val(TaxableAmount);
}

function GetGST(Text)
{
	var TaxableAmount=Math.round($('#'+Text+'TaxableAmount').val());
	var GstRate=$('#GstRate').val();
	var Cgst=$('#'+Text+'Cgst').val();
	var Sgst=$('#'+Text+'Sgst').val();
	var Igst=$('#'+Text+'Igst').val();
	var SgstStatus=$('#SgstStatus').val();

	if(SgstStatus=='0')
	{
		Cgst=Math.round(TaxableAmount*GstRate/2/100*100)/100;
		Sgst=Math.round(TaxableAmount*GstRate/2/100*100)/100;
		Igst=0;
	}
	else
	{
		Cgst=0;
		Sgst=0;
		Igst=Math.round(TaxableAmount*GstRate/100*100)/100;
	}
	var TotalTax=Cgst+Sgst+Igst;
	var TotalRate=TaxableAmount+TotalTax;
	
	$('#'+Text+'Cgst').val(Cgst);
	$('#'+Text+'Sgst').val(Sgst);
	$('#'+Text+'Igst').val(Igst);
	$('#Total'+Text+'Tax').val(TotalTax);
	$('#Total'+Text+'Rate').val(TotalRate);
	GetTotalTax(Text);
}

function GetTotalTax(Text)
{
	var Cgst=$('#'+Text+'Cgst').val();
	var Sgst=$('#'+Text+'Sgst').val();
	var Igst=$('#'+Text+'Igst').val();
	var TotalTax=Number(Cgst)+Number(Sgst)+Number(Igst);
	$('#Total'+Text+'Tax').val(TotalTax);
	GetTotalRate(Text);
}

function GetTotalRate(Text)
{
	var TaxableAmount=$('#'+Text+'TaxableAmount').val();
	var TotalTax=$('#Total'+Text+'Tax').val();
	var TotalRate=Number(TaxableAmount)+Number(TotalTax);
	$('#Total'+Text+'Rate').val(TotalRate);
}

$(document).ready(function()
{
	$('#StockEntryAddShow').load("StockEntryAddShow.php?stat=1").fadeIn('fast');
});

function StockEntryAdd()
{
	var CompanyType=$('#CompanyType').val();
	var Company=$('#Company').val();		
	var Product=$('#Product').val();
	var SupplierID=$('#SupplierID').val();
	var SupplierInvoiceNo=$('#SupplierInvoiceNo').val();
	var SupplierInvoiceDate=$('#SupplierInvoiceDate').val();
	var HsnSac=$('#HsnSac').val();
	var GstRate=$('#GstRate').val();
	var ItemType=$('#ItemType').val();
	var Quantity=$('#Quantity').val();
	var Rate=$('#Rate').val();

	var PurchaseTaxableAmount=$('#PurchaseTaxableAmount').val();
	var PurchaseCgst=$('#PurchaseCgst').val();
	var PurchaseSgst=$('#PurchaseSgst').val();
	var PurchaseIgst=$('#PurchaseIgst').val();
	var TotalPurchaseTax=$('#TotalPurchaseTax').val();
	var TotalPurchaseRate=$('#TotalPurchaseRate').val();

	$('#StockEntryAddShow').load('StockEntryAdd.php?CompanyType='+CompanyType+'&Company='+Company+'&Product='+Product+'&SupplierID='+SupplierID+'&SupplierInvoiceNo='+SupplierInvoiceNo+'&SupplierInvoiceDate='+SupplierInvoiceDate+'&HsnSac='+HsnSac+'&GstRate='+GstRate+'&ItemType='+ItemType+'&Quantity='+Quantity+'&Rate='+Rate+'&PurchaseTaxableAmount='+PurchaseTaxableAmount+'&PurchaseCgst='+PurchaseCgst+'&PurchaseSgst='+PurchaseSgst+'&PurchaseIgst='+PurchaseIgst+'&TotalPurchaseTax='+TotalPurchaseTax+'&TotalPurchaseRate='+TotalPurchaseRate).fadeIn('fast');	
}

function DeleteRecord(TempTableName, UniqueField, UniqueValue, ReturnPage)
{
	if(confirm('Do you sure to delete this record...???'))
	{
		$('#StockEntryAddShow').load('DeleteRecord.php?TempTableName='+TempTableName+'&UniqueField='+UniqueField+'&UniqueValue='+UniqueValue+'&ReturnPage='+ReturnPage).fadeIn('fast');
	}
}
</script>
