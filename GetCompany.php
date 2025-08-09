<?php
include 'connect.php';
$CompanyType=isset($_REQUEST['SourceFieldValue']) ? $_REQUEST['SourceFieldValue'] : '';
$FieldName=isset($_REQUEST['TargetFieldName']) ? $_REQUEST['TargetFieldName'] : '';
$FunctionType=isset($_REQUEST['FunctionType']) ? $_REQUEST['FunctionType'] : 0;

$Functions=array('','onChange="show()"','onChange="GetProduct()"','onChange="GetProduct();show()"');

$sql=mysqli_query($con,"SELECT sl, CompanyName FROM main_company WHERE CompanyType='$CompanyType' AND stat=0 ORDER BY CompanyName") or die(mysqli_error($con));
?>
<select name="<?=$FieldName?>" id="<?=$FieldName?>" class="form-control" <?=$Functions[$FunctionType];?> required>
<option value="">--- Select ---</option>
<?php
while($R=mysqli_fetch_array($sql))
{
    $Companysl=$R['sl'];
	$CompanyName=$R['CompanyName'];
	?><option value="<?=$Companysl?>"><?=$CompanyName;?></option><?php
}
?>
</select>
<script>
$('#Company').chosen({no_results_text: "Oops, nothing found!",});
</script>