
<?php
require_once('../../config.php');
if(isset($_GET['id'])){
    $qry = $conn->query("SELECT * FROM `bills` where bill_id = '{$_GET['id']}'");
    if($qry->num_rows > 0){
        $res = $qry->fetch_array();
        foreach($res as $k => $v){
            if(!is_numeric($k))
            $$k = $v;
        }
    }
}
?>
<style>
    .modal-body .form-group{margin-bottom:.7rem}
</style>
<div class="container-fluid">
    <form action="" id="bill-form">
        <input type="hidden" name="bill_id" value="<?php echo isset($bill_id) ? $bill_id : '' ?>">
        <input type="hidden" name="patient_id" value="<?php echo isset($_GET['patient_id']) ? $_GET['patient_id'] : (isset($patient_id)?$patient_id:'') ?>">
        <div class="form-group">
            <label for="date">Date</label>
            <input type="datetime-local" name="date" class="form-control" value="<?php echo isset($date) ? date('Y-m-d\TH:i',strtotime($date)) : '' ?>">
        </div>
        <div class="form-group">
            <label for="amount_due">Amount Due</label>
            <input type="number" step="0.01" name="amount_due" class="form-control" value="<?php echo isset($amount_due)?$amount_due:'' ?>">
        </div>
        <div class="form-group">
            <label for="amount_paid">Amount Paid</label>
            <input type="number" step="0.01" name="amount_paid" class="form-control" value="<?php echo isset($amount_paid)?$amount_paid:'' ?>">
        </div>
        <div class="form-group">
            <label for="status">Status</label>
            <select name="status" class="form-control">
                <option value="Pending" <?php echo (isset($status) && $status=='Pending')?'selected':'' ?>>Pending</option>
                <option value="Paid" <?php echo (isset($status) && $status=='Paid')?'selected':'' ?>>Paid</option>
                <option value="Partially Paid" <?php echo (isset($status) && $status=='Partially Paid')?'selected':'' ?>>Partially Paid</option>
            </select>
        </div>
        <div class="form-group">
            <label for="balance">Balance</label>
            <input type="number" step="0.01" name="balance" class="form-control" value="<?php echo isset($balance)?$balance:'' ?>">
        </div>
        <div class="d-flex justify-content-end">
            <button class="hide btn btn-primary mr-2" type="submit">Save</button>
            <button class="hide btn btn-secondary mr-2" type="button" id="print-bill">Print</button>
            <button class="hide btn btn-success" type="button" id="download-bill">Download</button>
        </div>
    </form>
</div>
<script>
$('#bill-form').submit(function(e){
    e.preventDefault();
    start_loader();
    $.ajax({
        url:_base_url_+'classes/Master.php?f=save_patient_bill',
        data:$(this).serialize(),
        method:'POST',
        dataType:'json',
        error:err=>{
            console.log(err)
            alert_toast('An error occured.','error');
            end_loader();
        },
        success:function(resp){
            if(resp.status=='success'){
                location.reload();
            }else{
                alert_toast('An error occured.','error');
                end_loader();
            }
        }
    })
});
$('#print-bill').click(function(){
    var id = $('input[name="bill_id"]').val();
    var patient = $('input[name="patient_id"]').val();
    var url = 'view_bill.php?id='+id+'&patient_id='+patient;
    window.open(url,'_blank');
});
$('#download-bill').click(function(){
    var id = $('input[name="bill_id"]').val();
    var patient = $('input[name="patient_id"]').val();
    var url = 'view_bill.php?id='+id+'&patient_id='+patient+'&download=1';
    window.open(url,'_blank');
});
</script>
