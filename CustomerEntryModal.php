<?php
$requirelevel=3;
include 'ActiveUsers.php';
$TableName='CustomerData';
$btnval="Submit";
$btnclass="btn btn-success";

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
    <div class="box box-success">
        <div class="box-body">
            <div class="row">
                <div class="col-sm-3">
                    <div class="form-group">
                        <label id="tblhedrow">Customer Name</label>
                        <input type="text" name="CustomerName" id="CustomerName" value="<?=$CustomerName?>" class="form-control" required onkeyup="show()" />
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
                        <input type="email" name="EmailID" id="EmailID" value="<?=$EmailID;?>" class="form-control" onkeyup="show()" />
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
                <input type="button" name="submtbtn" id="submtbtn" value="<?=$btnval?>" class="<?=$btnclass?>" onclick="NewCustomers()">
            </div>
        </div>
    </div>
</body>
</html>