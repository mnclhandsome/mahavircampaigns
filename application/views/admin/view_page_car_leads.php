<?php
if(!$this->session->userdata('id')) {
    redirect(base_url().'admin');
}

// Handle CSV export
if(isset($_GET['export_csv'])) {
    // Set headers for CSV download
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename=car_leads_' . date('Y-m-d') . '.csv');
    
    // Create output stream
    $output = fopen('php://output', 'w');
    
    // Add UTF-8 BOM for Excel compatibility
    fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));
    
    // Add headers
    fputcsv($output, array('SL', 'Model', 'Name', 'Email', 'Mobile', 'City', 'UTM Source', 'Enquired On'));
    
    // Add all data (not just current page)
    $i = 0;
    foreach ($car_leads as $row) {
        $i++;
        fputcsv($output, array(
            $i,
            $row['model'],
            $row['full_name'],
            $row['email'],
            $row['mobile'],
            $row['city'],
            !empty($row['utm_source']) ? $row['utm_source'] : '',
            date('d-m-Y', strtotime($row['created_at']))
        ));
    }
    
    fclose($output);
    exit;
}
?>

<section class="content-header">
    <div class="content-header-left">
        <h1>Car Leads</h1>
    </div>
</section>

<section class="content">
    <div class="row">
        <div class="col-md-12">
            <?php
            if($this->session->flashdata('error')) {
                ?>
                <div class="callout callout-danger">
                    <p><?php echo $this->session->flashdata('error'); ?></p>
                </div>
                <?php
            }
            if($this->session->flashdata('success')) {
                ?>
                <div class="callout callout-success">
                    <p><?php echo $this->session->flashdata('success'); ?></p>
                </div>
                <?php
            }
            ?>
            
            <div class="box box-info">
                <div class="box-body table-responsive">
                    <!-- Export CSV Button -->
                    <div style="margin-bottom: 15px;">
                        <a href="?export_csv=1" class="btn btn-success" onclick="return confirm('Export all leads to CSV?');">
                            <i class="fa fa-file-excel-o"></i> Export All CSV
                        </a>
                        <span class="text-muted">(Exports all <?php echo count($car_leads); ?> records)</span>
                    </div>
                    
                    <table id="carLeadsTable" class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>SL</th>
                                <th>Model</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Mobile</th>
                                <th>City</th>
                                <th>UTM Source</th>
                                <th>Enquired On</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $i=0;
                            foreach ($car_leads as $row) {
                                $i++;
                                ?>
                                <tr>
                                    <td><?php echo $i; ?></td>
                                    <td><?php echo htmlspecialchars($row['model']);?></td>
                                    <td><?php echo htmlspecialchars($row['full_name']);?></td>
                                    <td><?php echo htmlspecialchars($row['email']);?></td>
                                    <td><?php echo htmlspecialchars($row['mobile']);?></td>
                                    <td><?php echo htmlspecialchars($row['city']);?></td>
                                    <td><?php echo !empty($row['utm_source']) ? htmlspecialchars($row['utm_source']) : '-'; ?></td>
                                    <td><?php echo date('d-m-Y', strtotime($row['created_at']));?></td>
                                </tr>
                                <?php
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</section>


<!-- 1. jQuery FIRST (required for everything) -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<!-- DataTables CSS -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">

<!-- DataTables JS -->
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>

<script>
$(document).ready(function() {
    $('#carLeadsTable').DataTable({
        pageLength: 25,
        ordering: true,
        autoWidth: false
    });
});
</script>