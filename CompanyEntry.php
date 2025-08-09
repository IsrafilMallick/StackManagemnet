<?php
$requirelevel=3;
include 'ActiveUsers.php';
include 'header.php';
$TableName='main_company';

$sl=isset($_REQUEST['sl']) ? $_REQUEST['sl'] : '';
if($sl==""){$btnval="Submit"; $btnclass="btn btn-success";}else{$btnval="Update"; $btnclass="btn btn-warning";}

$sql=mysqli_query($con,"SELECT * FROM $TableName WHERE sl='$sl'") or die(mysqli_error($con));
while($R=mysqli_fetch_array($sql))
{
    $sl=$R['sl'];
    $CompanyType=$R['CompanyType'];
    $CompanyName=$R['CompanyName'];
}
if(empty($sl)){$sl='';}
if(empty($CompanyType)){$CompanyType='';}
if(empty($CompanyName)){$CompanyName='';}
?>
	<div class="wrapper row-offcanvas row-offcanvas-left">
		<?php include "left_bar.php";?>
		<aside class="right-side">
			<section class="content-header">
                <h1 align="center"><i class="fa fa-edit fa-lg"></i> Company Entry</h1>
                <ol class="breadcrumb">
                    <li><a href="index.php"><i class="fa fa-home"></i> Home</a></li>
                    <li class="active">Entry</li>
                    <li class="active"> Company Entry</li>
                </ol>
			</section>
  			<section class="content">
    			<div class="box box-success">
                	<form name="form" id="form" method="post" action="CompanyEntrys.php" enctype="multipart/form-data">
						<input type="hidden" name="sl" id="sl" value="<?=$sl;?>">
                        <div class="box-body">
                        	<div class="row">
                                <div class="col-sm-4">
                                    <div class="form-group">
                                        <label id="tblhedrow">Type of the Company</label>
                                        <select name="CompanyType" id="CompanyType" class="form-control" required onchange="show()">
                                        <option value="">--- Select ---</option>
                                        <?php
										$sql=mysqli_query($con,"SELECT * FROM CompanyType WHERE stat='0' ORDER BY CompanyType ASC") or die(mysqli_error($con));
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
                                <div class="col-sm-8">
                                    <div class="form-group">
                                        <label id="tblhedrow">Name of the Company</label>
                                        <input type="text" name="CompanyName" id="CompanyName" value="<?=$CompanyName;?>" class="form-control" required onkeyup="show()">
                                    </div>
								</div>
							</div>
                            <hr />
                            <div class="card-footer" style="text-align:center;">
                                <input type="submit" name="submtbtn" id="submtbtn" value="<?=$btnval?>" class="<?=$btnclass?>"></td>
                            </div>
                        </div>
					</form>
                    <hr />
                    <div id="show"></div>
				</div>
			</section>
		</aside>
	</div>
	<?php include 'footer.php';?>
</body>
</html>
<script>
$('#CompanyType').chosen({no_results_text: "Oops, nothing found!",});
$(document).ready(function(){show();});
function show()
{	
	var CompanyType=$('#CompanyType').val();
	var CompanyName=encodeURI($('#CompanyName').val());
	$('#show').load('CompanyEntryShow.php?CompanyType='+CompanyType+'&CompanyName='+CompanyName).fadeIn('fast');
}

function pagnt(pno)
{
   	var ps=$('#ps').val();
	var CompanyType=$('#CompanyType').val();
	var CompanyName=encodeURI($('#CompanyName').val());
	$('#show').load('CompanyEntryShow.php?pno='+pno+'&ps='+ps+'&CompanyType='+CompanyType+'&CompanyName='+CompanyName).fadeIn('fast');
	$('#pgn').val=pno;
}

function pagnt1()
{
	var pno=$('#pgn').val();
	pagnt(pno);
}
</script>
