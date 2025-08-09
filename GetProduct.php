<?php
include 'connect.php';
$CompanyType=isset($_REQUEST['CompanyType']) ? $_REQUEST['CompanyType'] : '';
$Company=isset($_REQUEST['Company']) ? $_REQUEST['Company'] : '';
$FunctionType=isset($_REQUEST['FunctionType']) ? $_REQUEST['FunctionType'] : 1;

$Functions=array('','onChange="show()"','onChange="GetHsnSac(this.value)"','onChange="GetHsnSac(this.value),show()"');

$sql=mysqli_query($con,"SELECT sl, ProductName, PiecePerBox FROM ProductData WHERE CompanyType='$CompanyType' AND Company='$Company' AND stat=0 ORDER BY CompanyType ASC") or die(mysqli_error($con));
?>
<select name="Product" id="Product" class="form-control" <?=$Functions[$FunctionType];?>>
<option value="">--- Select ---</option>
<?php
while($R=mysqli_fetch_array($sql))
{
    $Productsl=$R['sl'];
	$ProductName=$R['ProductName'];
	$PiecePerBox=$R['PiecePerBox'];
	?><option value="<?=$Productsl?>"><?=$ProductName;?> @ <?=$PiecePerBox;?> per Box</option><?php
}
?>
</select>
<script>
$('#Product').chosen({no_results_text: "Oops, nothing found!",});
</script>