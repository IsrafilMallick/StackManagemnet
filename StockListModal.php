<?php
$requirelevel=3;
include 'ActiveUsers.php';
?>
<div class="box-body">
    <div class="row">
    	<div class="col-sm-3">
            <div class="form-group">
                <label id="tblhedrow">Company Type</label>
                <select name="CompanyType" id="CompanyType" class="form-control" onchange="show();GetCompany('CompanyDivision','Company',this.value,'3');">
                <option value="">--- Select ---</option>
                <?php
                $sql=mysqli_query($con,"SELECT * FROM CompanyType WHERE stat='0' ORDER BY CompanyType ASC") or die(mysqli_error($con));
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
                <label id="tblhedrow">Search</label>
                <input type="text" name="srch" id="srch" value="" class="form-control" onkeyup="show()" />
            </div>
        </div>
    </div>
</div>
<hr />
<div id="ShowData"></div>
<script>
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
	var srch=encodeURI($('#srch').val());
	$('#ShowData').load('StockListModalShow.php?CompanyType='+CompanyType+'&Company='+Company+'&Product='+Product+'&srch='+srch).fadeIn('fast');
}

function pagnt(pno)
{
   	var ps=$('#ps').val();
	var CompanyType=$('#CompanyType').val();
	var Company=$('#Company').val();
	var Product=$('#Product').val();
	var srch=encodeURI($('#srch').val());
	$('#ShowData').load('StockListModalShow.php?pno='+pno+'&ps='+ps+'&CompanyType='+CompanyType+'&Company='+Company+'&Product='+Product+'&srch='+srch).fadeIn('fast');
	$('#pgn').val=pno;
}

function pagnt1()
{
	var pno=$('#pgn').val();
	pagnt(pno);
}
</script>
