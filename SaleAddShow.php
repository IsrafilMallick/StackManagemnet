<?php
$requirelevel=3;
$stat=isset($_REQUEST['stat']) ? $_REQUEST['stat'] : '';
if($stat=='1'){include("ActiveUsers.php");}
$TableName='main_stock';
$TempTableName='TempStockRegister';

$sql=mysqli_query($con,"SELECT * FROM $TempTableName WHERE eby='$eby' ORDER BY sl DESC") or die(mysqli_error($con));
if(mysqli_num_rows($sql)>0){
?>
<div class="box-body table-responsive no-padding">
    <table class="table table-bordered table-hover">
    <tr>
        <td id="tblhed">Sl No.</td>
        <td id="tblhed" style="width:20%;">Product Name</td>
        <td id="tblhed">Rate</td>
        <td id="tblhed">Quantity</td>
        <td id="tblhed">Taxable Amount</td>
        <td id="tblhed">GST Rate (%)</td>
        <td id="tblhed">CGST</td>
        <td id="tblhed">SGST</td>
        <td id="tblhed">IGST</td>
        <td id="tblhed">Sale Rate</td>
        <td id="tblhed">Action</td>
    </tr>
    <?php
    $cnt=0;
    $TaxableAmount=0;
    $Cgst=0;
    $Sgst=0;
    $Igst=0;
    $SaleRateTotal=0;
    while($R=mysqli_fetch_array($sql))
    {
        $cnt++;
        $sl=$R['sl'];
        $StockID=$R['StockID'];
        $CompanyType=$R['CompanyType'];
        $Company=$R['Company'];
        $Product=$R['Product'];
        $ProductCode=$R['ProductCode'];
        $SupplierID=$R['SupplierID'];
        $SupplierInvoiceNo=$R['SupplierInvoiceNo'];
        $SupplierInvoiceDate=$R['SupplierInvoiceDate'];
        $StockType=$R['StockType'];
        $ItemType=$R['ItemType'];
        $HsnSac=$R['HsnSac'];
        $GstRate=$R['GstRate'];
        $TotalQuantity[]=$Quantity=$R['Quantity'];
        $Rate=$R['Rate'];
        $TotalTaxableAmount[]=$TaxableAmount=$R['TaxableAmount'];
        $TotalCentralGst[]=$CentralGst=$R['CentralGst'];
        $TotalStateGst[]=$StateGst=$R['StateGst'];
        $TotalIntegratedGst[]=$IntegratedGst=$R['IntegratedGst'];
        $TotalRates[]=$TotalRate=$R['TotalRate'];
        $CustomerID=$R['CustomerID'];
        $BillNo=$R['BillNo'];
        $BillDate=$R['BillDate'];
        $OrderNo=$R['OrderNo'];
        $OrderDate=$R['OrderDate'];
        $VehicleID=$R['VehicleID'];
        ?>
        <tr>
            <td id="tblbody"><?=$cnt;?></td>
            <td id="tblbody"><?=get_value('ProductData','sl',$Product,'ProductName','',$con);?></td>
            <td id="tblbody">₹ <?=number_format($Rate,2);?> / <?=$ItemTypes[$ItemType];?></td>
            <td id="tblbody"><?=$Quantity;?></td>
            <td id="tblbody">₹ <?=number_format($TaxableAmount,2);?></td>
            <td id="tblbody"><?=$GstRate;?>%</td>
            <td id="tblbody">₹ <?=number_format($CentralGst,2);?></td>
            <td id="tblbody">₹ <?=number_format($StateGst,2);?></td>
            <td id="tblbody">₹ <?=number_format($IntegratedGst,2);?></td>
            <td id="tblbody">₹ <?=number_format($TotalRate,2);?></td>
            <td id="tblbody"><i class="fa fa-trash-o fa-lg" style="color:#F00; cursor:pointer;" onclick="DeleteRecord('<?=$TableName?>','<?=$TempTableName?>','sl','<?=$sl;?>','SaleAddShow')" title="Click to Delete"></i></td>
        </tr>
    <?php
    }
    ?>
    <tr>
        <td colspan="3" id="tblhed">Total</td>
        <td id="tblhed"><?=array_sum($TotalQuantity);?></td>
        <td id="tblhed">₹ <?=number_format(array_sum($TotalTaxableAmount),2);?></td>
        <td id="tblhed">&nbsp;</td>
        <td id="tblhed">₹ <?=number_format(array_sum($TotalCentralGst),2);?></td>
        <td id="tblhed">₹ <?=number_format(array_sum($TotalStateGst),2);?></td>
        <td id="tblhed">₹ <?=number_format(array_sum($TotalIntegratedGst),2);?></td>
        <td id="tblhed">₹ <?=number_format(array_sum($TotalRates),2);?></td>
        <td id="tblhed">&nbsp;</td>
    </tr>
    </table>
    <hr />
    <div class="card-footer" style="text-align:center;">
        <input type="submit" name="submtbtn" id="submtbtn" value="Submit" class="btn btn-success"></td>
    </div>
</div>
<?php
}