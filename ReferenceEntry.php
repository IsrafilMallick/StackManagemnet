<?php
$requirelevel=0;
include 'ActiveUsers.php';
include 'header.php';
$TableName='ReferenceData';

$sl=isset($_REQUEST['sl']) ? $_REQUEST['sl'] : '';
if($sl==""){$btnval="Submit"; $btnclass="btn btn-success";}else{$btnval="Update"; $btnclass="btn btn-warning";}

$sql=mysqli_query($con,"SELECT * FROM $TableName WHERE sl='$sl'") or die(mysqli_error($con));
while($R=mysqli_fetch_array($sql))
{
    $sl=$R['sl'];
    $ReferenceID=$R['ReferenceID'];
    $ReferenceName=$R['ReferenceName'];
    $Village=$R['Village'];
    $PostOffice=$R['PostOffice'];
    $PoliceStation=$R['PoliceStation'];
    $District=$R['District'];
    $State=$R['State'];
    $PinCode=$R['PinCode'];
    $MobileNo=$R['MobileNo'];
    $PanNumber=$R['PanNo'];
    $AadhaarNo=$R['AadhaarNo'];
}
if(empty($sl)){$sl='';}
if(empty($ReferenceID)){$ReferenceID='';}
if(empty($ReferenceName)){$ReferenceName='';}
if(empty($Village)){$Village='';}
if(empty($PostOffice)){$PostOffice='';}
if(empty($PoliceStation)){$PoliceStation='';}
if(empty($District)){$District='';}
if(empty($State)){$State='';}
if(empty($PinCode)){$PinCode='';}
if(empty($MobileNo)){$MobileNo='';}
if(empty($PanNumber)){$PanNumber='';}
if(empty($AadhaarNo)){$AadhaarNo='';}
?>
	<div class="wrapper row-offcanvas row-offcanvas-left">
		<?php include "left_bar.php";?>
		<aside class="right-side">
			<section class="content-header">
                <h1 align="center"><i class="fa fa-user fa-lg"></i> Reference Entry</h1>
                <ol class="breadcrumb">
                    <li><a href="index.php"><i class="fa fa-home"></i> Home</a></li>
                    <li class="active">Entry</li>
                    <li class="active"> Reference Entry</li>
                </ol>
			</section>
  			<section class="content">
    			<div class="box box-success">
                	<form name="form" id="form" method="post" action="ReferenceEntrys.php" enctype="multipart/form-data">
						<input type="hidden" name="sl" id="sl" value="<?=$sl;?>">
                        <div class="box-body">
                        	<div class="row">
                                <div class="col-sm-3">
                                    <div class="form-group">
                                        <label id="tblhedrow">Name of the Reference</label>
                                        <input type="text" name="ReferenceName" id="ReferenceName" value="<?=$ReferenceName?>"  class="form-control" required onkeyup="show()" />
                                    </div>
								</div>
                                <div class="col-sm-3">
                                    <div class="form-group">
                                        <label id="tblhedrow">Mobile No.</label>
                                        <input type="text" name="MobileNo" id="MobileNo" value="<?=$MobileNo;?>" class="form-control" onkeypress="return NumberOnly(event)" required onkeyup="show()" />
                                    </div>
								</div>
                                <div class="col-sm-3">
                                    <div class="form-group">
                                        <label id="tblhedrow">PAN No.</label>
                                        <input type="text" name="PanNo" id="PanNo" value="<?=$PanNumber;?>" class="form-control UpperCase Pan" onkeyup="show()" />
                                    </div>
								</div>
                                <div class="col-sm-3">
                                    <div class="form-group">
                                        <label id="tblhedrow">Aadhaar No.</label>
                                        <input type="text" name="AadhaarNo" id="AadhaarNo" value="<?=$AadhaarNo;?>" class="form-control Aadhaar" required onkeyup="show()" />
                                    </div>
								</div>
							</div>
                            <div class="row">
                            	<div class="col-sm-3">
                                    <div class="form-group">
                                        <label id="tblhedrow">Village</label>
                                        <input type="text" name="Village" id="Village" value="<?=$Village?>" class="form-control" onkeyup="show()" />
                                    </div>
								</div>
                                <div class="col-sm-3">
                                    <div class="form-group">
                                        <label id="tblhedrow">Pin Code</label>
                                        <input type="text" name="PinCode" id="PinCode" value="<?=$PinCode?>" class="form-control" onblur="GetPostOffice(this.value,'PostOfficeDiv','PostOffice','PoliceStation','District','State')"  onkeyup="show()" />
                                    </div>
								</div>
                                <div class="col-sm-3">
                                    <div class="form-group">
                                        <label id="tblhedrow">Post Office</label>
                                        <div id="PostOfficeDiv"><input type="text" name="PostOffice" id="PostOffice" value="<?=$PostOffice;?>" class="form-control" required /></div>
                                    </div>
								</div>
                                <div class="col-sm-3">
                                    <div class="form-group">
                                        <label id="tblhedrow">Police Station</label>
                                        <input type="text" name="PoliceStation" id="PoliceStation" value="<?=$PoliceStation;?>" class="form-control" />
                                    </div>
								</div>
							</div>
                            <div class="row">
                                <div class="col-sm-3">
                                    <div class="form-group">
                                        <label id="tblhedrow">District</label>
                                        <input type="text" name="District" id="District" value="<?=$District;?>" class="form-control" />
                                    </div>
								</div>
                                <div class="col-sm-3">
                                    <div class="form-group">
                                        <label id="tblhedrow">State</label>
                                        <input type="text" name="State" id="State" value="<?=$State;?>" class="form-control" required onkeyup="show()" title="All Search Field" />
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
show();
function show()
{	
	var ReferenceName=encodeURI($('#ReferenceName').val());
	var MobileNo=$('#MobileNo').val();
	var PanNo=$('#PanNo').val();
	var AadhaarNo=$('#AadhaarNo').val();
	var Village=encodeURI($('#Village').val());
	var PinCode=$('#PinCode').val();
	var State=encodeURI($('#State').val());
	$('#show').load('ReferenceEntryShow.php?ReferenceName='+ReferenceName+'&MobileNo='+MobileNo+'&PanNo='+PanNo+'&AadhaarNo='+AadhaarNo+'&Village='+Village+'&AadhaarNo='+AadhaarNo+'&PinCode='+PinCode+'&State='+State).fadeIn('fast');
}

function pagnt(pno)
{
   	var ps=$('#ps').val();
	var ReferenceName=encodeURI($('#ReferenceName').val());
	var MobileNo=$('#MobileNo').val();
	var PanNo=$('#PanNo').val();
	var AadhaarNo=$('#AadhaarNo').val();
	var Village=encodeURI($('#Village').val());
	var PinCode=$('#PinCode').val();
	var State=encodeURI($('#State').val());
	$('#show').load('ReferenceEntryShow.php?pno='+pno+'&ps='+ps+'&ReferenceName='+ReferenceName+'&MobileNo='+MobileNo+'&PanNo='+PanNo+'&AadhaarNo='+AadhaarNo+'&Village='+Village+'&AadhaarNo='+AadhaarNo+'&PinCode='+PinCode+'&State='+State).fadeIn('fast');
	$('#pgn').val=pno;
}

function pagnt1()
{
	var pno=$('#pgn').val();
	pagnt(pno);
}
</script>
