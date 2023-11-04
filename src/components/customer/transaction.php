<!-- Requests header -->
<section class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h3>My Transactions</h3>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="../customer/home.php"><p class="small">Home</p></a></li>
                    <li class="breadcrumb-item"><p class="small"><i class="bi bi-chevron-right"></p></i></li>
                    <li class="breadcrumb-item active"><p class="small">My Transactions</p></li>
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
                                        <th><h6>Transaction Date</h6></th>
                                        <th><h6>Name</h6></th>
                                        <th><h6>Venue Total</h6></th>
                                        <th><h6>Equipment Total</h6></th>
                                        <th><h6>Status</h6></th>
                                        <th><h6>Total Amount</h6></th>
                                        <th><h6>Action</h6></th>
                                    </tr>
                                </thead>
                                <tbody>
                                        <tr>
                                            <td><p class="small">10/15/23 23:00</p></td>
                                            <td><p class="small">Testing Name</p></td>
                                            <td><p class="small">₱7,200.00</p></td>
                                            <td><p class="small">₱420.00</p></td>
                                            <td><p class="small"><span class="badge badge-success">Paid</p></td>
                                            <td><p class="small">₱7,620.00</p></td>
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