
<?php
require_once('../../config.php');
if(!isset($_GET['id'])) die('Bill ID required');
$id = $_GET['id'];
$qry = $conn->query("SELECT b.*, p.* FROM bills b LEFT JOIN patient_list p ON p.id = b.patient_id WHERE b.bill_id = '{$id}'");
if(!$qry || $qry->num_rows==0) die('Bill not found');
$bill = $qry->fetch_assoc();
?>
<!DOCTYPE html>
<html>
<head><title>Bill #<?php echo $bill['bill_id'] ?></title>
<style>body{font-family:Arial,Helvetica,sans-serif;padding:20px} .row{display:flex; justify-content:space-between}</style>
</head>
<body>
    <h2>Bill #<?php echo $bill['bill_id'] ?></h2>
    <div class="row"><div><strong>Patient:</strong> <?php echo $bill['fullname'] ?></div><div><strong>Date:</strong> <?php echo $bill['date'] ?></div></div>
    <hr/>
    <p><strong>Amount Due:</strong> <?php echo number_format($bill['amount_due'],2) ?></p>
    <p><strong>Amount Paid:</strong> <?php echo number_format($bill['amount_paid'],2) ?></p>
    <p><strong>Balance:</strong> <?php echo number_format($bill['balance'],2) ?></p>
    <p><strong>Status:</strong> <?php echo $bill['status'] ?></p>
    <hr/>
    <p>Generated: <?php echo date('Y-m-d H:i') ?></p>
    <script>
    // auto print if not download flag
    const params = new URLSearchParams(window.location.search);
    if(!params.has('download')){
        window.print();
    }
    </script>
</body>
</html>
