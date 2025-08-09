<?php
include 'connect.php';
$Quarter=isset($_REQUEST['Quarter']) ? $_REQUEST['Quarter'] : '';
if($Quarter<4){$QuarterStart=$Quarter*3;}else{$QuarterStart=0;}
$QuarterEnd=$QuarterStart+3;
?>
<select name="Period" id="Period" class="form-control">
<option value="">--- Select ---</option>
<?php
for($i=$QuarterStart+1;$i<=$QuarterEnd;$i++)
{
    ?><option value="<?=$i?>" <?=$i==$CurrentMonth ? 'selected' : ''?>><?=$Months[$i];?></option><?php
}
?>
</select>
<script>
$('#Period').chosen({no_results_text: "Oops, nothing found!",});
</script>