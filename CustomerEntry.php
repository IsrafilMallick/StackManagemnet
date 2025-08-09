<?php
$requirelevel=0;
include 'ActiveUsers.php';
include 'header.php';
$TableName='CustomerData';

$sl=isset($_REQUEST['sl']) ? $_REQUEST['sl'] : '';
if($sl==""){$btnval="Submit"; $btnclass="btn btn-success";}else{$btnval="Update"; $btnclass="btn btn-warning";}

$sql=mysqli_query($con,"SELECT * FROM $TableName WHERE sl='$sl'") or die(mysqli_error($con));
while($R=mysqli_fetch_array($sql))
{
    $sl=$R['sl'];
    $CustomerGstNo=$R['CustomerGstNo'];
    $CustomerName=$R['CustomerName'];
    $Village=$R['Village'];
    $PostOffice=$R['PostOffice'];
    $PoliceStation=$R['PoliceStation'];
    $District=$R['District'];
    $State=$R['State'];
    $PinCode=$R['PinCode'];
    $MobileNo=$R['MobileNo'];
    $EmailID=$R['EmailID'];
}
if(empty($CustomerGstNo)){$CustomerGstNo='';}
if(empty($CustomerName)){$CustomerName='';}
if(empty($Village)){$Village='';}
if(empty($PostOffice)){$PostOffice='';}
if(empty($PoliceStation)){$PoliceStation='';}
if(empty($District)){$District='';}
if(empty($State)){$State='';}
if(empty($PinCode)){$PinCode='';}
if(empty($MobileNo)){$MobileNo='';}
if(empty($EmailID)){$EmailID='';}
?>
	<div class="wrapper row-offcanvas row-offcanvas-left">
		<?php include "left_bar.php";?>
		<aside class="right-side">
			<section class="content-header">
                <h1 align="center"><i class="fa fa-users fa-lg"></i> Customer Entry</h1>
                <ol class="breadcrumb">
                    <li><a href="index.php"><i class="fa fa-home"></i> Home</a></li>
                    <li class="active">Entry</li>
                    <li class="active"> Customer Entry</li>
                </ol>
			</section>
  			<section class="content">
    			<div class="box box-success">
                	<form name="form" id="form" method="post" action="CustomerEntrys.php" enctype="multipart/form-data">
						<input type="hidden" name="sl" id="sl" value="<?=$sl;?>">
                        <div class="box-body">
                        	<div class="row">
                                <div class="col-sm-3">
                                    <div class="form-group">
                                        <label id="tblhedrow">Customer Name</label>
                                        <input type="text" name="CustomerName" id="CustomerName" value="<?=$CustomerName?>"  class="form-control" required onkeyup="show()" />
                                    </div>
								</div>
                                <div class="col-sm-3">
                                    <div class="form-group">
                                        <label id="tblhedrow">Customer GST No.</label>
                                        <input type="text" name="CustomerGstNo" id="CustomerGstNo" value="<?=$CustomerGstNo?>"  class="form-control UpperCase GstNo" onkeyup="show()" />
                                    </div>
								</div>
                                
                                <div class="col-sm-3">
                                    <div class="form-group">
                                        <label id="tblhedrow">Mobile No.</label>
                                        <input type="text" name="MobileNo" id="MobileNo" value="<?=$MobileNo;?>" maxlength="10" class="form-control" onkeypress="return NumberOnly(event)" required onkeyup="show()" />
                                    </div>
								</div>
                                <div class="col-sm-3">
                                    <div class="form-group">
                                        <label id="tblhedrow">Email ID</label>
                                        <input type="email" name="EmailID" id="EmailID" value="<?=$EmailID;?>" class="form-control" required onkeyup="show()" />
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
show();
function show()
{	
	var CustomerName=encodeURI($('#CustomerName').val());
	var CustomerGstNo=$('#CustomerGstNo').val();
	var MobileNo=$('#MobileNo').val();
	var EmailID=encodeURI($('#EmailID').val());
	var Village=encodeURI($('#Village').val());
	var PinCode=$('#PinCode').val();
	var State=encodeURI($('#State').val());
	$('#show').load('CustomerEntryShow.php?CustomerName='+CustomerName+'&CustomerGstNo='+CustomerGstNo+'&MobileNo='+MobileNo+'&EmailID='+EmailID+'&Village='+Village+'&PinCode='+PinCode+'&State='+State).fadeIn('fast');
}

function pagnt(pno)
{
   	var ps=$('#ps').val();
	var CustomerName=encodeURI($('#CustomerName').val());
	var CustomerGstNo=$('#CustomerGstNo').val();
	var MobileNo=$('#MobileNo').val();
	var EmailID=encodeURI($('#EmailID').val());
	var Village=encodeURI($('#Village').val());
	var PinCode=$('#PinCode').val();
	var State=encodeURI($('#State').val());
	$('#show').load('CustomerEntryShow.php?pno='+pno+'&ps='+ps+'&CustomerName='+CustomerName+'&CustomerGstNo='+CustomerGstNo+'&MobileNo='+MobileNo+'&EmailID='+EmailID+'&Village='+Village+'&PinCode='+PinCode+'&State='+State).fadeIn('fast');
	$('#pgn').val=pno;
}

function pagnt1()
{
	var pno=$('#pgn').val();
	pagnt(pno);
}
</script>
