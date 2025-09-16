<?php
require_once('../../config.php');
if(isset($_GET['id'])){
    $qry = $conn->query("SELECT b.*, p.fullname as patient 
                         FROM `bills` b 
                         INNER JOIN `patient_list` p ON b.patient_id = p.id 
                         WHERE b.bill_id = '{$_GET['id']}'");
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
    #uni_modal .modal-footer{
        display:none;
    }
</style>
<div class="container-fluid" id="bill-details">
    <dl>
        <dt class="text-primary"><b>Patient</b></dt>
        <dd class="pl-4"><?= isset($patient) && !empty($patient) ? $patient : 'N/A' ?></dd>
        <dt class="text-primary"><b>Date</b></dt>
        <dd class="pl-4"><?= isset($date) ? date("M d, Y", strtotime($date)) : 'N/A' ?></dd>
        <dt class="text-primary"><b>Amount Due</b></dt>
        <dd class="pl-4"><?= isset($amount_due) ? number_format($amount_due,2) : '0.00' ?></dd>
        <dt class="text-primary"><b>Amount Paid</b></dt>
        <dd class="pl-4"><?= isset($amount_paid) ? number_format($amount_paid,2) : '0.00' ?></dd>
        <dt class="text-primary"><b>Balance</b></dt>
        <dd class="pl-4"><?= isset($balance) ? number_format($balance,2) : '0.00' ?></dd>
        <dt class="text-primary"><b>Status</b></dt>
        <dd class="pl-4"><?= isset($status) && !empty($status) ? $status : 'N/A' ?></dd>
    </dl>
    <div class="col-12 text-right">
        <button class="btn btn-dark btn-flat btn-sm" type="button" id="print_bill" data-id="<?= isset($bill_id) && !empty($bill_id) ? $bill_id : '' ?>"><i class="fa fa-print"></i> Print</button>
        <button class="btn btn-success btn-flat btn-sm" type="button" id="download_bill"><i class="fa fa-download"></i> Download</button>
        <button class="btn btn-danger btn-flat btn-sm" id="delete_bill"><i class="fa fa-trash"></i> Delete</button>
        <button class="btn btn-primary btn-flat btn-sm" id="edit_bill"><i class="fa fa-edit"></i> Edit</button>
        <button class="btn btn-secondary btn-flat btn-sm" type="button" data-dismiss='modal'><i class="fa fa-times"></i> Close</button>
    </div>
</div>

<script>
    $(function(){
        $('#uni_modal #delete_bill').click(function(){
            _conf("Are you sure to delete this bill record?",'delete_bill',['<?= isset($bill_id) ? $bill_id : '' ?>'])
        })
        $('#edit_bill').click(function(){
            uni_modal("Edit Bill","patients/manage_bill.php?patient_id=<?= isset($patient_id) ? $patient_id : '' ?>&id=<?= isset($bill_id) ? $bill_id : '' ?>",'mid-large')
        })

        // Print Bill
        // $('#print_bill').click(function(){
        //     var printContents = document.getElementById('bill-details').innerHTML;
        //     var originalContents = document.body.innerHTML;
        //     document.body.innerHTML = "<h3 class='text-center'>Bill Details</h3>" + printContents;
        //     window.print();
        //     document.body.innerHTML = originalContents;
        //     location.reload();
        // });

        $(document).on('click','#print_bill',function(){
            var id = $(this).attr('data-id');
            window.open('patients/print_bill.php?id='+id,'_blank');
        });
        

        // Download Bill (as text/HTML)
        $('#download_bill').click(function(){
            var content = document.getElementById('bill-details').innerText;
            var blob = new Blob([content], { type: "text/plain;charset=utf-8" });
            var link = document.createElement("a");
            link.href = URL.createObjectURL(blob);
            link.download = "bill_<?= isset($bill_id) ? $bill_id : 'record' ?>.txt";
            link.click();
        });
    })

    function delete_bill($id){
        start_loader();
        $.ajax({
            url:_base_url_+"classes/Master.php?f=delete_patient_bill",
            method:"POST",
            data:{id: $id},
            dataType:"json",
            error:err=>{
                console.log(err)
                alert_toast("An error occured.",'error');
                end_loader();
            },
            success:function(resp){
                if(typeof resp== 'object' && resp.status == 'success'){
                    location.reload();
                }else{
                    alert_toast("An error occured.",'error');
                    end_loader();
                }
            }
        })
    }
</script>
