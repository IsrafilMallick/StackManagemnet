<?php
$requirelevel=3;
include 'ActiveUsers.php';
include 'header.php';
$TableName='main_stock';
?>
	<div class="wrapper row-offcanvas row-offcanvas-left">
		<?php include "left_bar.php";?>
		<aside class="right-side">
			<section class="content-header">
                <h1 align="center"><i class="fa fa-list-ol fa-lg"></i> Stock List</h1>
                <ol class="breadcrumb">
                    <li><a href="index.php"><i class="fa fa-home"></i> Home</a></li>
                    <li class="active">Stock</li>
                    <li class="active"> Stock List</li>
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
                                        ?><option value="<?=$CompanyTypeSerial?>"><?=$CompanyTypeName;?></option><?php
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
                                        $sql=mysqli_query($con,"SELECT sl, CompanyName FROM main_company WHERE stat='0'") or die(mysqli_error($con));
                                        while($R=mysqli_fetch_array($sql))
                                        {
                                            $Companysl=$R['sl'];
                                            $CompanyName=$R['CompanyName'];
                                            ?><option value="<?=$Companysl?>"><?=$CompanyName;?></option><?php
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
                                            ?><option value="<?=$Productsl?>"><?=$ProductName;?> @ <?=$PiecePerBox;?> per Box</option><?php
                                        }
                                        ?>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-3">
                                <div class="form-group">
                                    <label id="tblhedrow">Product Status</label>
                                    <select name="stat" id="stat" class="form-control" onchange="show()">
                                    <option value="">--- Select ---</option>
                                    <option value="0">Available</option>
                                    <option value="1">Sale Initiated</option>
                                    <option value="2">Sold Out</option>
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
                                    <input type="text" name="srch" id="srch" value="" class="form-control" onclick="this.select()" onkeyup="show()" />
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
$('#stat').chosen({no_results_text: "Oops, nothing found!",});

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
	var stat=$('#stat').val();
	var FromDate=$('#FromDate').val();
	var ToDate=$('#ToDate').val();
	var srch=encodeURI($('#srch').val());
	$('#ShowData').load('StockListShow.php?CompanyType='+CompanyType+'&Company='+Company+'&Product='+Product+'&stat='+stat+'&FromDate='+FromDate+'&ToDate='+ToDate+'&srch='+srch).fadeIn('fast');
}

function pagnt(pno)
{
   	var ps=$('#ps').val();
	var CompanyType=$('#CompanyType').val();
	var Company=$('#Company').val();
	var Product=$('#Product').val();
	var stat=$('#stat').val();
	var FromDate=$('#FromDate').val();
	var ToDate=$('#ToDate').val();
	var srch=encodeURI($('#srch').val());
	$('#ShowData').load('StockListShow.php?pno='+pno+'&ps='+ps+'&CompanyType='+CompanyType+'&Company='+Company+'&Product='+Product+'&stat='+stat+'&FromDate='+FromDate+'&ToDate='+ToDate+'&srch='+srch).fadeIn('fast');
	$('#pgn').val=pno;
}

function pagnt1()
{
	var pno=$('#pgn').val();
	pagnt(pno);
}
</script>
