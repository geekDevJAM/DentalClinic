<?php
include('include/config.php');
if(!empty($_POST["branchId"])) 
{

 $sql=mysqli_query($con,"select dentName,id from dentists where branchDeployment ='".$_POST['branchId']."'");?>
 <option selected="selected">Select Dentist </option>
 <?php
 while($row=mysqli_fetch_array($sql))
 	{?>
  <option value="<?php echo htmlentities($row['id']); ?>"><?php echo htmlentities($row['dentName']); ?></option>
  <?php
}
}


if(!empty($_POST["dentist"])) 
{

 $sql=mysqli_query($con,"select dentFees from dentists where id='".$_POST['dentist']."'");
 while($row=mysqli_fetch_array($sql))
 	{?>
 <option value="<?php echo htmlentities($row['dentFees']); ?>"><?php echo htmlentities($row['dentFees']); ?></option>
  <?php
}
}

?>

