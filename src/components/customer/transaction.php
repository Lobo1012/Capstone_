<!-- Requests header -->
<section class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1>My Transactions</h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="../customer/home.php">Home</a></li>
                    <li class="breadcrumb-item"><i class="bi bi-chevron-right"></i></li>
                    <li class="breadcrumb-item active">My Transactions</li>
                </ol>
            </div>
        </div>
    </div>
</section>
    
<!-- Requests content -->
<section class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="box">
                    <div class="card card-outline card-dark shadow">                        
                        <div class="card-body">
                            <table id="example" class="table">
                                <thead>
                                    <tr>
                                        <th>Transaction Date</th>
                                        <th>Name</th>
                                        <th>Venue Total</th>
                                        <th>Equipment Total</th>
                                        <th>Status</th>
                                        <th>Total Amount</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                        <tr>
                                            <td>10/15/23 23:00</td>
                                            <td> $Customer name</td>
                                            <td>150</td>
                                            <td>150</td>
                                            <td><span class="badge badge-success"> Paid</td>
                                            <td>300</td>
                                            <td> <button class='btn btn-secondary btn-sm transaction' title="Details"><i class="bi bi-search"></i></button></td>
                                        </tr>
                                        <tr>
                                            <td>10/17/23 12:00</td>
                                            <td> $Customer name</td>
                                            <td>200</td>
                                            <td>150</td>
                                            <td><span class="badge badge-warning">Partial</td>
                                            <td>350</td>
                                            <td><button class='btn btn-secondary btn-sm transaction' title="Details"><i class="bi bi-search"></i></button></td>
                                        </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>