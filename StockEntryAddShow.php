<?php
$requirelevel=3;
$stat=isset($_REQUEST['stat']) ? $_REQUEST['stat'] : '';
if($stat=='1'){include("ActiveUsers.php");}
$TableName='TempStockRegister';

$sql=mysqli_query($con,"SELECT * FROM $TableName WHERE eby='$username'") or die(mysqli_error($con));
if(mysqli_num_rows($sql)>0){
?>
<div class="box box-success">
    <div class="row">
        <div class="col-sm-12">
            <div class="form-group">
                <div class="box-body table-responsive no-padding">
                    <table class="table table-bordered table-hover">
                    <tr id="tblhed">
                        <td style="width:5%;">Sl No.</td>
                        <td>Description of Goods / Services</td>
                        <td>HSN/SAC</td>
                        <td>Quantity</td>
                        <td>Rate</td>
                        <td>Taxable Amount</td>
                        <td>GST Rate</td>
                        <td>GST Value</td>
                        <td>Total Rate</td>
                        <td>Action</td>
                    </tr>
					<?php
					$cnt=0;
                    while($R=mysqli_fetch_array($sql))
                    {
						$cnt++;
                        $sl=$R['sl'];
						$StockID=$R['StockID'];
						$CompanyType=$R['CompanyType'];
						$Company=$R['Company'];
						$Product=$R['Product'];
						$SupplierID=$R['SupplierID'];
						$SupplierInvoiceNo=$R['SupplierInvoiceNo'];
						$SupplierInvoiceDate=$R['SupplierInvoiceDate'];
						$StockType=$R['StockType'];
						$ItemType=$R['ItemType'];
						$HsnSac=$R['HsnSac'];
						$GstRate=$R['GstRate'];
						$QUANTITY[]=$Quantity=$R['Quantity'];
						$Rate=$R['Rate'];
						$TAXABALEAMOUNT[]=$TaxableAmount=$R['TaxableAmount'];
						$CentralGst=$R['CentralGst'];
						$StateGst=$R['StateGst'];
						$IntegratedGst=$R['IntegratedGst'];
						$TOTALRATE[]=$TotalRate=$R['TotalRate'];
						
						$TOTALTAX[]=$TotalTax=$CentralGst+$StateGst+$IntegratedGst;
                    	?>
                        <tr id="tblbodynm">
                            <td id="tblbody"><?=$cnt;?></td>
                            <td id="tblbody">
								<b><?=get_value('ProductData','sl',$Product,'ProductName','',$con);?></b><br />
								<?=get_value('ProductData','sl',$Product,'ProductConfiguration','',$con);?>
                            </td>
                            <td id="tblbody"><?=$HsnSac;?></td>
                            <td id="tblbody"><?=$Quantity;?></td>
                            <td id="tblbodyrow"><?=number_format($Rate,2);?></td>
                            <td id="tblbodyrow"><?=number_format($TaxableAmount,2);?></td>
                            <td id="tblbody"><?=$GstRate;?>%</td>
                            <td id="tblbodyrow"><?=number_format($TotalTax,2);?></td>
                            <td id="tblbodyrow"><?=number_format($TotalRate,2);?></td>
                            <td id="tblbody"><i class="fa fa-trash-o fa-2x" style="color:#F00; cursor:pointer;" onclick="DeleteRecord('<?=$TableName?>','sl','<?=$sl;?>','StockEntryAddShow')" title="Click to Delete"></i></td>
                        </tr>
                    <?php
                    }
					?>
                    <tr id="tblhed">
                        <td colspan="3">Total</td>
                        <td><?=array_sum($QUANTITY);?></td>
                        <td id="tblbodyrow"></td>
                        <td id="tblbodyrow"><?=number_format(array_sum($TAXABALEAMOUNT),2);?></td>
                        <td></td>
                        <td id="tblbodyrow"><?=number_format(array_sum($TOTALTAX),2);?></td>
                        <td id="tblbodyrow"><?=number_format(array_sum($TOTALRATE),2);?></td>
                        <td></td>
                    </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<?php
}