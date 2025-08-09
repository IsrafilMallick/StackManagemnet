<?php
$requirelevel=3;
include 'ActiveUsers.php';
include 'header.php';
$TableName='main_stock';

$ProductCode=isset($_REQUEST['ProductCode']) ? $_REQUEST['ProductCode'] : '';
?>
	<div class="wrapper row-offcanvas row-offcanvas-left">
		<?php include "left_bar.php";?>
		<aside class="right-side">
			<section class="content-header">
                <h1 align="center"><i class="fa fa-truck fa-lg"></i> Sale Entry</h1>
                <ol class="breadcrumb">
                    <li><a href="index.php"><i class="fa fa-home"></i> Home</a></li>
                    <li class="active">Stock</li>
                    <li class="active"> Stock Entry</li>
                </ol>
			</section>
  			<section class="content">
    			<div class="box box-success">
                	<form name="form" id="form" method="post" action="SaleEntrys.php" enctype="multipart/form-data">
						<input type="hidden" name="sl" id="sl" value="<?=$sl='';?>">
                        <input type="hidden" name="SgstStatus" id="SgstStatus" value="" onclick="this.select()" />
                        <div class="box-body">
                            <div class="row">
                                <div class="col-sm-3">
                                    <div class="form-group">
                                        <label id="tblhedrow">Sale Date</label>
                                        <input type="text" name="BillDate" id="BillDate" value="<?=date('d-m-Y', strtotime($edt));?>" class="form-control dt" required="required" />
                                    </div>
                                </div>
                                <div class="col-sm-3">
                                    <div class="form-group">
                                        <label id="tblhedrow">Customer Name</label>
                                        <div id="GetCustomer">
                                            <select name="CustomerID" id="CustomerID" class="form-control" onchange="NewCustomer(this.value);SgstAvailability(1,1,1,this.value)" required>
                                            <option value="">--- Select ---</option>
                                            <option value="0">Add New Customer</option>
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
                                <div class="col-sm-3">
                                    <div class="form-group">
                                        <label id="tblhedrow">Supply Order No.</label>
                                        <input type="text" name="OrderNo" id="OrderNo" value="<?=$OrderNo='';?>" class="form-control" onclick="this.select()">
                                    </div>
                                </div>
                                <div class="col-sm-3">
                                    <div class="form-group">
                                        <label id="tblhedrow">Order Date</label>
                                        <input type="text" name="OrderDate" id="OrderDate" value="<?=$OrderDate='';?>" class="form-control dt" />
                                    </div>
                                </div>
                            </div>
                            <hr />
                        	<div class="row" id="ProductCodeDiv" style="display:none;">
                                <div class="col-sm-3"></div>
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <div class="input-group margin">
                                            <input type="text" id="ProductCode" name="ProductCode" value="<?=$ProductCode?>" class="form-control" onClick="this.select();" onBlur="ProductDetails(this.value)" />
                                            <span class="input-group-btn">
                                                <button class="btn btn-warning" type="button" id="srchbtn" onClick="GetProductCode()"><i class="fa fa-search"></i>.</button>
                                            </span>
                                    	</div>
                                    </div>
								</div>
                                <div class="col-sm-3"></div>
							</div>
                            <div class="row">
                                <div class="col-sm-12">
                                    <div class="form-group">
                                        <div id="ShowProductData"></div>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-sm-12">
                                    <div class="form-group">
                                        <div id="SaleAddShow"></div>
                                    </div>
                                </div>
                            </div>
						</div>
					</form>
				</div>
			</section>
		</aside>
	</div>
    <div class="modal fade modal-lg" id="modal_box" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog" style="width:70%;">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                    <h4 class="modal-title"><i class="fa fa-list-ol"></i> <span id="ttl">Processed Complain Details</span></h4>
                </div>
                <div class="modal-body">
                    <div id="page"></div>
                </div>
            </div>
        </div>
    </div>
	<?php include 'footer.php';?>
</body>
</html>
<script>
$('#CustomerID').chosen({no_results_text: "Oops, nothing found!",});
function GetProductCode()
{
	$('#page').load('StockListModal.php?stat=0').fadeIn("fast");
	$('#modal_box').modal('show');
	$('#ttl').html('Available Stocks');
}

function ShowProductCode(ProductCode)
{
	$('#ProductCode').val(ProductCode);
	$('#modal_box').modal('hide');
	ProductDetails(ProductCode);
}

function ProductDetails(ProductCode)
{
	$('#ShowProductData').load('ProductDetails.php?ProductCode='+ProductCode).fadeIn("fast");
	SaleAddShows();
}

function NewCustomer(CustomerID)
{
	if(CustomerID=='0')
	{
		$('#page').load('CustomerEntryModal.php?stat=0').fadeIn("fast");
		$('#modal_box').modal('show');
		$('#ttl').html('New Customer Entry');
	}
}

function NewCustomers()
{
	var CustomerName=encodeURI($('#CustomerName').val());
	var CustomerGstNo=$('#CustomerGstNo').val();
	var Village=encodeURI($('#Village').val());
	var PostOffice=encodeURI($('#PostOffice').val());
	var PoliceStation=encodeURI($('#PoliceStation').val());
	var District=encodeURI($('#District').val());
	var State=encodeURI($('#State').val());
	var PinCode=$('#PinCode').val();
	var MobileNo=$('#MobileNo').val();
	var EmailID=encodeURI($('#EmailID').val());
	$('#GetCustomer').load('CustomerEntryModals.php?CustomerName='+CustomerName+'&CustomerGstNo='+CustomerGstNo+'&Village='+Village+'&PostOffice='+PostOffice+'&PoliceStation='+PoliceStation+'&District='+District+'&State='+State+'&PinCode='+PinCode+'&MobileNo='+MobileNo+'&EmailID='+EmailID).fadeIn('fast');
	$('#modal_box').modal('hide');
}

function SgstAvailability(GstField,TableName,SearchField,SearchValue)
{
	if(SearchValue=='')
	{
		$('#ProductCodeDiv').hide();
	}
	else
	{
		$.get('SgstAvailability.php?GstField='+GstField+'&TableName='+TableName+'&SearchField='+SearchField+'&SearchValue='+SearchValue, function(SgstStatus) 
		{
			if(SgstStatus)
			{
				$('#SgstStatus').val(SgstStatus);
				$('#ProductCodeDiv').show();
			}
		});
	}
}

function GetTaxableAmount()
{
	var Quantity=$('#Quantity').val();
	var Rate=$('#Rate').val();
	var TaxableAmount=Quantity*Rate
	$('#TaxableAmount').val(TaxableAmount);
	GetGST();
}

function GetGST()
{
	var TaxableAmount=$('#TaxableAmount').val();
	var GstRate=$('#GstRate').val();
	var SgstStatus=$('#SgstStatus').val();
	if(SgstStatus=='0')
	{
		Cgst=Math.round((TaxableAmount*GstRate/200)*100)/100;
		Sgst=Math.round((TaxableAmount*GstRate/200)*100)/100;
		Igst=0;
	}
	else
	{
		Cgst=0;
		Sgst=0;
		Igst=Math.round((TaxableAmount*GstRate/100)*100)/100;
	}
	
	$('#TaxableAmount').val(TaxableAmount);
	$('#CentralGst').val(Cgst);
	$('#StateGst').val(Sgst);
	$('#IntegratedGst').val(Igst);
	GetTotalTax();
}

function GetTotalTax()
{
	var Cgst=$('#CentralGst').val();
	var Sgst=$('#StateGst').val();
	var Igst=$('#IntegratedGst').val();
	
	var TotalTax=Math.round((Number(Cgst)+Number(Sgst)+Number(Igst))*100)/100;
	$('#TotalTax').val(TotalTax);
	GetTotalRate();
}

function GetTotalRate()
{
	var TaxableAmount=$('#TaxableAmount').val();
	var TotalTax=$('#TotalTax').val();
	
	var TotalRate=Math.round((Number(TaxableAmount)+Number(TotalTax))*100)/100;
	$('#TotalRate').val(TotalRate);
}

$(document).ready(function()
{
	SaleAddShows();
});

function SaleAddShows()
{
	$('#SaleAddShow').load("SaleAddShow.php?stat=1").fadeIn('fast');
}

function SaleAdd()
{
	var ProductCode=$('#ProductCode').val();
	
	var BillDate=encodeURI($('#BillDate').val());
	var CustomerID=$('#CustomerID').val();
	var OrderNo=encodeURI($('#OrderNo').val());
	var OrderDate=encodeURI($('#OrderDate').val());
		
	var ItemType=$('#ItemType').val();	
	var Rate=encodeURI($('#Rate').val());
	var Quantity=$('#Quantity').val();	
	var TaxableAmount=encodeURI($('#TaxableAmount').val());
	var CentralGst=encodeURI($('#CentralGst').val());
	var StateGst=encodeURI($('#StateGst').val());
	var IntegratedGst=encodeURI($('#IntegratedGst').val());
	var TotalTax=encodeURI($('#TotalTax').val());
	var TotalRate=encodeURI($('#TotalRate').val());
	
	$('#SaleAddShow').load('SaleAdd.php?ProductCode='+ProductCode+'&BillDate='+BillDate+'&CustomerID='+CustomerID+'&OrderNo='+OrderNo+'&OrderDate='+OrderDate+'&ItemType='+ItemType+'&Rate='+Rate+'&Quantity='+Quantity+'&TaxableAmount='+TaxableAmount+'&CentralGst='+CentralGst+'&StateGst='+StateGst+'&IntegratedGst='+IntegratedGst+'&TotalTax='+TotalTax+'&TotalRate='+TotalRate).fadeIn('fast');
}

function DeleteRecord(TableName, TempTableName, UniqueField, UniqueValue, ReturnPage)
{
	if(confirm('Do you sure to delete this record...???'))
	{
		$('#SaleAddShow').load('DeleteRecord.php?TableName='+TableName+'&TempTableName='+TempTableName+'&UniqueField='+UniqueField+'&UniqueValue='+UniqueValue+'&ReturnPage='+ReturnPage).fadeIn('fast');
	}
}
</script>
