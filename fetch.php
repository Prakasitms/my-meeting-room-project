<?php
//fetch.php;
if(isset($_POST["view"]))
{
 include("connect.php");
 if($_POST["view"] != '')
 {
    $sql = $con->prepare("UPDATE notice SET nstatus = 1 WHERE nstatus = 0");
    $sql->execute();
    
 }
//  $sql1 = $con->prepare("SELECT * FROM notice ORDER BY notice_id DESC LIMIT 5");
//  $sql1->execute();
//  $output = '';
//  $countNum = $sql1->rowCount();

//  $result = $sql1->fetchAll();

//  if($countNum > 0)
//  {
//    foreach($result as $data)
//    {
//       $output .= '<li ><a href="#" style="color:var(--light)"><strong>'.$data["notice_subject"].'</strong><br /><small><em>'.$data["notice_detail"].'</em></small></a></li>
//       <li class="divider"></li>';

     
//   }
// }else
// {
//  $output .= '<p><center>No Notification Found</center></p>';
// }

//  $sql2 = $con->prepare("SELECT * FROM notice WHERE nstatus = 0");
//  $sql2->execute();
//  $count = $sql2->rowCount();

//  $data = array(
//    'notification'   => $output,
//   'unseen_notification' => $count
//  );

 echo json_encode($data);
 
}
?>