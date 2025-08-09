<?php
$requirelevel=3;
include 'ActiveUsers.php';
include 'header.php';
?>
	<div class="wrapper row-offcanvas row-offcanvas-left">
		<?php include "left_bar.php";?>
		<aside class="right-side">
			<section class="content-header">
                <h1 align="center"><i class="fa fa-file"></i> 7 - B2C (Others)</h1>
                <ol class="breadcrumb">
                    <li><a href="index.php"><i class="fa fa-home"></i> GST Report</a></li>
                    <li class="active">GSTR-1</li>
                    <li class="active"> 7 - B2C (Others)</li>
                </ol>
			</section>
  			<section class="content">
    			<div class="box box-success">
                    <div class="box-body">
                        <div class="row">
                            <div class="col-sm-3">
                                <div class="form-group">
                                    <label id="tblhedrow">Financial Year</label>
                                    <select name="FinancialYear" id="FinancialYear" class="form-control">
                                    <option value="">--- Select ---</option>
                                    <?php
                                    for($i=2023;$i<=$CurrentSession;$i++)
                                    {
                                        ?><option value="<?=$i?>"><?=$i?>-<?=$i+1?></option><?php
                                    }
                                    ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm-3">
                                <div class="form-group">
                                    <label id="tblhedrow">Quarter</label>
                                    <select name="Quarter" id="Quarter" class="form-control" onchange="GetPeriod(this.value)">
                                    <option value="">--- Select ---</option>
                                    <?php
                                    $Quarter=$CurrentMonth/3;
                                    ?><option value="1">Quarter-1 (Apr - Jun)</option><?php
                                    ?><option value="2">Quarter-2 (Jul - Sep)</option><?php
                                    ?><option value="3">Quarter-3 (Oct - Dec)</option><?php
                                    ?><option value="4">Quarter-4 (Jan - Mar)</option><?php
                                    ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm-3">
                                <div class="form-group">
                                    <label id="tblhedrow">Period</label>
                                    <div id="PeriodDivision">
                                        <select name="Period" id="Period" class="form-control">
                                        <option value="">--- Select ---</option>
                                        <?php
                                        for($i=1;$i<=12;$i++)
                                        {
                                            ?><option value="<?=$i?>"><?=$Months[$i];?></option><?php
                                        }
                                        ?>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-3">
                                <div class="form-group">
                                    <label id="tblhedrow">GST Rate</label>
                                    <select name="GstRate" id="GstRate" class="form-control" onchange="ShowData()">
                                    <option value="">--- Select ---</option>
                                    <?php
                                    for($i=1;$i<=18;$i++)
                                    {
                                        ?><option value="<?=$i?>"><?=$i;?>%</option><?php
                                    }
                                    ?>
                                    </select>
                                </div>
                            </div>
						</div>
                        <div class="row">
                            <div class="col-sm-12">
                                <div class="form-group" style="text-align:center">
                                    <input type="button" name="srch" id="srch" value="Search" class="btn btn-info" onclick="ShowData()" />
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
$('#FinancialYear').chosen({no_results_text: "Oops, nothing found!",});
$('#Quarter').chosen({no_results_text: "Oops, nothing found!",});
$('#Period').chosen({no_results_text: "Oops, nothing found!",});
$('#GstRate').chosen({no_results_text: "Oops, nothing found!",});

function GetPeriod(Quarter)
{
	$('#PeriodDivision').load('GetPeriod.php?Quarter='+Quarter).fadeIn('fast');
}

function ShowData()
{
	var FinancialYear=$('#FinancialYear').val();
	var Period=$('#Period').val();
	var GstRate=$('#GstRate').val();
	if(FinancialYear==''||Period=='')
	{
		alert('Please Fill all Fields Correctly...!!!!');
	}
	else
	{
		$('#ShowData').load('B2C_OthersShow.php?FinancialYear='+FinancialYear+'&Period='+Period+'&GstRate='+GstRate).fadeIn('fast');
	}
}
</script>
