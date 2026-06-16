<?php
$sql_regulasi = "SELECT id_regulasi, judul, isi_regulasi FROM regulasi";
$result_regulasi = $conn->query($sql_regulasi);

// Initialize regulations array
$regulations = [];

if ($result_regulasi->num_rows > 0) {
    // Fetch all regulations into an array
    while ($row = $result_regulasi->fetch_assoc()) {
        $regulations[] = $row;
    }
} else {
    echo "No regulations found.";
}

$conn->close();
?>
<div class="wrapper">
    <!-- Content Wrapper. Contains page content -->
    <div class="content-wrapper">
        <!-- Content Header (Page header) -->
        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1>Regulasi</h1>
                        <tr>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <a href="?page=regulasi&action=data_regulasi" class="btn btn-dark btn-lihat-data mb-3">Lihat Data</a>
                        </ol>
                    </div>
                </div>
            </div><!-- /.container-fluid -->
        </section>
        <!-- /.content-header -->

        <!-- Main content -->
        <section class="content">
            <div class="container-fluid">
                <?php if (!empty($regulations)): ?>
                    <?php foreach ($regulations as $regulation): ?>
                        <div class="card card-primary card-outline">
                            <a class="d-block w-100" data-toggle="collapse" href="#collapse<?php echo $regulation['id_regulasi']; ?>">
                                <div class="card-header">
                                    <h4 class="card-title w-100"><?php echo $regulation['judul']; ?></h4>
                                </div>
                            </a>
                            <div id="collapse<?php echo $regulation['id_regulasi']; ?>" class="collapse show" data-parent="#accordion">
                                <div class="card-body"><?php echo $regulation['isi_regulasi']; ?></div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p>No regulations found.</p>
                <?php endif; ?>
            </div><!-- /.container-fluid -->
        </section>
        <!-- /.content -->
    </div>
    <!-- /.content-wrapper -->
</div>