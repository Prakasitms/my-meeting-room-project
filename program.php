<?php

ob_start();

session_start();
require 'connect.php';

if (!isset($_SESSION['username'])) {
    header("location: index.php");
} else {

    $member_id = $_SESSION['member_id'];
    $status = $_SESSION['status'];

    $stmt = $con->query("SELECT *,p.p_name,t.title,s.statusName FROM member As m INNER JOIN position As p On m.p_id = p.p_id
    INNER JOIN title As t On m.title_id = t.title_id 
    INNER JOIN status As s On m.status = s.status WHERE member_id = $member_id");
    $stmt->execute();
    $row_member = $stmt->fetch();

    $stmt_require = $con->prepare("SELECT * FROM requirement");
    $stmt_require->execute();
    $row_require = $stmt_require->fetchAll();

    $stmt_room = $con->prepare("SELECT * FROM room");
    $stmt_room->execute();
    $row_room = $stmt_room->fetchAll();

    
$statement = $con->prepare("SELECT * FROM booking As b
INNER JOIN room As r ON b.room_id = r.room_id
INNER JOIN approve As ap On b.booking_id = ap.booking_id
INNER JOIN bstatus As bs ON ap.bstatus = bs.bstatus
INNER JOIN member As m ON b.member_id = m.member_id WHERE ap.bstatus = 2");
$statement->execute();
$result = $statement->fetchAll();



if($result)
{
  
  foreach($result as $row) {

    $data[] = array(
              
      'title' => "มีการจองห้องประชุม",
      'start' => $row['datemeet'],
      'textColor' => '#fff',
      'backgroundColor' => '#b51963',
      'borderColor' => '#b51963'
      );
      
        if($status != 3){

    $data[] = array(
           
            'title' => $row['room_name']."\nหัวข้อ : ".$row['subject']."\nจองโดย : ".$row['fname']." ".$row['lname']." (".$row['bname'].") ",
            'start' => $row['datemeet']."T".$row['s_time'],
            'end' => $row['datemeet']."T".$row['e_time']
            );
            }else{
             $data[] = array(
           
                'title' => $row['room_name'],
                'start' => $row['datemeet']."T".$row['s_time'],
                'end' => $row['datemeet']."T".$row['e_time']
                );
            }
            
          }
   
}else{
  $data[] = array(
           
    'title' => 'Program Start',
    'start' => '2024-01-01',
    'textColor' => '#fff',
    'backgroundColor' => '#b51963',
    'borderColor' => '#b51963'

     
  );
}

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href='./boxicons/css/boxicons.min.css' rel='stylesheet'>

    <link href="./timepicker/css/jquery.timepicker.min.css" rel="stylesheet"/>


    <!-- <link href="./DataTables/DataTables-1.13.8/css/jquery.dataTables.min.css" rel="stylesheet"/> -->
    <link href="./DataTables/DataTables-1.13.8/css/dataTables.bootstrap5.min.css" rel="stylesheet"/>

    <link href="./bootstrap-5.3.2-dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="./select2-bootstrap-5-theme-1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet" />



    <link href="./DataTables/datatables.min.css" rel="stylesheet">
    <link href="./select2/dist/css/select2.min.css" rel="stylesheet" />
    <link href="./fontawesome/css/all.min.css" rel="stylesheet">


    <link rel="stylesheet" href="./css/program.css">
    <link rel="stylesheet" href="./css/build.css">

    <title>Program</title>
    <?php
    if($status !=3){
?>
  
    <script>
  document.addEventListener('DOMContentLoaded', function() {
    
    var calendarEl = document.getElementById('calendar');
    var calendar = new FullCalendar.Calendar(calendarEl, {
      
      initialView: 'dayGridMonth',
      headerToolbar: {
        left: 'prevYear,prev,next,nextYear today',
        center: 'title',
        right: 'dayGridMonth,timeGridWeek,timeGridDay,listWeek'
      },
  
      navLinks: true, // can click day/week names to navigate views
      nowIndicator: true,
      dayMaxEventRows: 2,
      
      displayEventEnd: true,
      locale: 'th',
      firstDay: 0,
      showNonCurrentDates: false,
      eventTimeFormat: {
      hour: 'numeric',
      minute: '2-digit',
      hour12: false
    },
      events: <?php echo json_encode($data);?>
      
    });

    calendar.render();
  });

</script>
<?php }else{ ?>

  <script>
  document.addEventListener('DOMContentLoaded', function() {
    
    var calendarEl = document.getElementById('calendar');
    var calendar = new FullCalendar.Calendar(calendarEl, {
      
      initialView: 'timeGridWeek',
      headerToolbar: {
        left: 'prev,next today',
        center: 'title',
        right: 'timeGridWeek,timeGridDay,listWeek'
      },
  
      navLinks: true, // can click day/week names to navigate views
      nowIndicator: true,
      dayMaxEventRows: 2,
      displayEventEnd: true,
      locale: 'th',
      firstDay: 0,
      showNonCurrentDates: false,
      eventTimeFormat: {
      hour: 'numeric',
      minute: '2-digit',
      hour12: false
    },
      events: <?php echo json_encode($data);?>
      
    });

    calendar.render();
  });

</script>

<?php } ?>


</head>

<body>
    
    <?php
    
require("navbar.php");
   ?>
        <?php
	if(isset ($_GET["page"]))
	{
		$page=$_GET["page"] . ".php";
		include("$page");
	}else {
	?>

        <?php include ("dashboard.php"); ?>

    </div>
    
    <?php } ?>
    

    <?php include ("footer.php"); ?>
    
    <?php   } ?>
 