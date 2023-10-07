<!-- Create venue content -->
<div class="card-body rounded-3 shadow col-md-3 m-3">
    <h3 class="text-start">Add Venue</h3>
    <form action="./venue_process.php" method="post" autocomplete="on">
        <!-- Venue name -->
        <label for="venue-name" class="control-label">Venue name</label>
        <input type="text" class="form-control form-control-sm rounded-2 mb-3" name="venue-name" id="venue-name" required>
        <!-- Create button -->
        <button class="btn btn-primary btn-sm rounded-2" type="submit">Create</button>
    </form>
</div>

<!-- Display venue -->
<div></div>