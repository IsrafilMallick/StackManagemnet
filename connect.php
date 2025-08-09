<?php
include 'ServerDetail.php';
$con=mysqli_connect($servername,$username,$password,$databasename) or die (mysqli_error);

if(mysqli_connect_errno()){echo "Failed to connect to MySQL: " . mysqli_connect_error();}
$Months=array('NA','January','February','March','April','May','June','July','August','September','Octobor','November','December');
$Days=array('NA','Sunday','Monday','Tuesday','Wednesday','Thursday','Friday','Saturday');
$ItemTypes=array('NA','Box','Piece','Stock');

$CurrentSession=date('Y');
$CurrentMonth=date('m');
$edt=date("Y-m-d");
$edttm=date('d-m-Y h:i:s A');
if($CurrentMonth<4)
{
	$FinancialSession=$CurrentSession-1;
	$FinancialYear=($CurrentSession-1).substr($CurrentSession,2,2);
	$FinancialYearHipen=($CurrentSession-1).'-'.substr($CurrentSession,2,2);
}
else
{
	$FinancialSession=$CurrentSession;
	$FinancialYear=$CurrentSession.substr($CurrentSession+1,2,2);
	$FinancialYearHipen=$CurrentSession.'-'.substr($CurrentSession+1,2,2);
}

include 'functions.php';

$strtyr=2023;
$msgstat=1;

$sql=mysqli_query($con,"SELECT * FROM BusinessData WHERE sl='1'") or die(mysqli_error($con));
while($R=mysqli_fetch_array($sql))
{
    $BusinessName=$R['BusinessName'];
    $BusinessTagLine=$R['BusinessTagLine'];
    $BusinessPanNo=$R['PanNo'];
    $BusinessGstNo=$R['GstNo'];
    $PtaxNo=$R['PtaxNo'];
    $OfficeName=$R['OfficeName'];
    $OfficeAddress=$R['OfficeAddress'];
    $OfficePhone=$R['OfficePhone'];
    $OfficeEmail=$R['OfficeEmail'];
    $OfficialWebsite=$R['OfficialWebsite'];
}
if(empty($BusinessName)){$BusinessName='';}
if(empty($BusinessTagLine)){$BusinessTagLine='';}
if(empty($BusinessPanNo)){$PanNo='';}
if(empty($BusinessGstNo)){$GstNo='';}
if(empty($PtaxNo)){$PtaxNo='';}
if(empty($OfficeName)){$OfficeName='';}
if(empty($OfficeAddress)){$OfficeAddress='';}
if(empty($OfficePhone)){$OfficePhone='';}
if(empty($OfficeEmail)){$OfficeEmail='';}
if(empty($OfficialWebsite)){$OfficialWebsite='';}

$logo1="pic/Logo1.png";
$logo2="pic/Logo2.png";
mysqli_query ($con,"set character_set_client='utf8'");
mysqli_query ($con,"set character_set_results='utf8'");
mysqli_query ($con,"set collation_connection='ucs2_unicode_ci'");
?>