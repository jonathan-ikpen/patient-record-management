
<?php
require_once('../../config.php');
if(!isset($_GET['id'])) die('Vital record ID required');
$id = $_GET['id'];
$qry = $conn->query("SELECT v.*, p.* FROM vital_signs v LEFT JOIN patient_list p ON p.id = v.patient_id WHERE v.vital_id = '{$id}'");
if(!$qry || $qry->num_rows==0) die('Record not found');
$rec = $qry->fetch_assoc();
?>
<!DOCTYPE html>
<html>
<head><title>Vital Record #<?php echo $rec['vital_id'] ?></title>
<style>body{font-family:Arial,Helvetica,sans-serif;padding:20px} .row{display:flex; justify-content:space-between}</style>
</head>
<body>
    <h2>Vital Record #<?php echo $rec['vital_id'] ?></h2>
    <div class="row"><div><strong>Patient:</strong> <?php echo $rec['fullname'] ?></div><div><strong>Date:</strong> <?php echo $rec['date'] ?></div></div>
    <hr/>
    <p><strong>Temperature:</strong> <?php echo $rec['temperature'] ?> °C</p>
    <p><strong>Pulse:</strong> <?php echo $rec['pulse'] ?> bpm</p>
    <p><strong>Respiration:</strong> <?php echo $rec['respiration'] ?> /min</p>
    <p><strong>Blood Pressure:</strong> <?php echo $rec['blood_pressure'] ?></p>
    <hr/>
    <p>Generated: <?php echo date('Y-m-d H:i') ?></p>
    <script>
    const params = new URLSearchParams(window.location.search);
    if(!params.has('download')){
        window.print();
    }
    </script>
</body>
</html>
