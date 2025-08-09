<?php
$requirelevel=3;
include 'ActiveUsers.php';
include 'header.php';
$TableName='SupplierData';

$sl=isset($_REQUEST['sl']) ? $_REQUEST['sl'] : '';
if($sl==""){$btnval="Submit"; $btnclass="btn btn-success";}else{$btnval="Update"; $btnclass="btn btn-warning";}
$sql=mysqli_query($con,"SELECT * FROM $TableName WHERE sl='$sl'") or die(mysqli_error($con));
while($R=mysqli_fetch_array($sql))
{
    $SupplierName=$R['SupplierName'];
    $SupplierAddress=$R['SupplierAddress'];
    $SupplierPhone=$R['SupplierPhone'];
    $SupplierEmail=$R['SupplierEmail'];
    $SupplierWebsite=$R['SupplierWebsite'];
    $SupplierGST=$R['SupplierGST'];
}
if(empty($SupplierName)){$SupplierName='';}
if(empty($SupplierAddress)){$SupplierAddress='';}
if(empty($SupplierPhone)){$SupplierPhone='';}
if(empty($SupplierEmail)){$SupplierEmail='';}
if(empty($SupplierWebsite)){$SupplierWebsite='';}
if(empty($SupplierGST)){$SupplierGST='';}
?>
	<div class="wrapper row-offcanvas row-offcanvas-left">
		<?php include "left_bar.php";?>
		<aside class="right-side">
			<section class="content-header">
                <h1 align="center"><i class="fa fa-edit fa-lg"></i> Supplier Entry</h1>
                <ol class="breadcrumb">
                    <li><a href="index.php"><i class="fa fa-home"></i> Home</a></li>
                    <li class="active">Entry</li>
                    <li class="active"> Supplier Entry</li>
                </ol>
			</section>
  			<section class="content">
    			<div class="box box-success">
                	<form name="form" id="form" method="post" action="SupplierEntrys.php" enctype="multipart/form-data">
						<input type="hidden" name="sl" id="sl" value="<?=$sl;?>">
                        <div class="box-body">
                        	<div class="row">
                                <div class="col-sm-4">
                                    <div class="form-group">
                                        <label id="tblhedrow">Supplier Name</label>
                                        <input type="text" name="SupplierName" id="SupplierName" value="<?=$SupplierName;?>" class="form-control" required onkeyup="show()">
                                    </div>
								</div>
                                <div class="col-sm-4">
                                    <div class="form-group">
                                        <label id="tblhedrow">Address</label>
                                        <input type="text" name="SupplierAddress" id="SupplierAddress" value="<?=$SupplierAddress;?>" class="form-control" onkeyup="show()">
                                    </div>
								</div>
                                <div class="col-sm-4">
                                    <div class="form-group">
                                        <label id="tblhedrow">Phone No.</label>
                                        <input type="text" name="SupplierPhone" id="SupplierPhone" value="<?=$SupplierPhone;?>" class="form-control" onkeyup="show()">
                                    </div>
								</div>
							</div>
                            <div class="row">
                                <div class="col-sm-4">
                                    <div class="form-group">
                                        <label id="tblhedrow">Email ID</label>
                                        <input type="email" name="SupplierEmail" id="SupplierEmail" value="<?=$SupplierEmail;?>" class="form-control" onkeyup="show()">
                                    </div>
								</div>
                                <div class="col-sm-4">
                                    <div class="form-group">
                                        <label id="tblhedrow">Website</label>
                                        <input type="text" name="SupplierWebsite" id="SupplierWebsite" value="<?=$SupplierWebsite;?>" class="form-control" onkeyup="show()">
                                    </div>
								</div>
                                <div class="col-sm-4">
                                    <div class="form-group">
                                        <label id="tblhedrow">GST No.</label>
                                        <input type="text" name="SupplierGST" id="SupplierGST" value="<?=$SupplierGST;?>" class="form-control" onkeyup="show()">
                                    </div>
								</div>
							</div>
                            <hr />
                            <div class="card-footer" style="text-align:center;">
                                <input type="submit" name="submtbtn" id="submtbtn" value="<?=$btnval?>" class="<?=$btnclass?>">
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
$(document).ready(function(){show();});
function show()
{
	var SupplierName=encodeURI($('#SupplierName').val());
	var SupplierAddress=encodeURI($('#SupplierAddress').val());
	var SupplierPhone=$('#SupplierPhone').val();
	var SupplierEmail=encodeURI($('#SupplierEmail').val());
	var SupplierWebsite=encodeURI($('#SupplierWebsite').val());
	var SupplierGST=$('#SupplierGST').val();
	$('#show').load('SupplierEntryShow.php?SupplierName='+SupplierName+'&SupplierAddress='+SupplierAddress+'&SupplierPhone='+SupplierPhone+'&SupplierEmail='+SupplierEmail+'&SupplierWebsite='+SupplierWebsite+'&SupplierGST='+SupplierGST).fadeIn('fast');
}

function pagnt(pno)
{
   	var ps=$('#ps').val();
	var SupplierName=encodeURI($('#SupplierName').val());
	var SupplierAddress=encodeURI($('#SupplierAddress').val());
	var SupplierPhone=$('#SupplierPhone').val();
	var SupplierEmail=encodeURI($('#SupplierEmail').val());
	var SupplierWebsite=encodeURI($('#SupplierWebsite').val());
	var SupplierGST=$('#SupplierGST').val();
	$('#show').load('SupplierEntryShow.php?pno='+pno+'&ps='+ps+'&SupplierName='+SupplierName+'&SupplierAddress='+SupplierAddress+'&SupplierPhone='+SupplierPhone+'&SupplierEmail='+SupplierEmail+'&SupplierWebsite='+SupplierWebsite+'&SupplierGST='+SupplierGST).fadeIn('fast');
	$('#pgn').val=pno;
}

function pagnt1()
{
	var pno=$('#pgn').val();
	pagnt(pno);
}
</script>
