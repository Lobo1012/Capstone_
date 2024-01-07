<!-- Add venue -->
<div class="modal fade" id="addVenuemodal" tabindex="-1" role="dialog" aria-labelledby="AddVenue" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="AddVenue"><b>Add Venue</b></h4>
            </div>

            <div class="modal-body">
                <form action="../components/core/admin/venue/venue_create.php" id="venue_create" method="POST" enctype="multipart/form-data">
                    <div class="row">
                        <!-- Venue name input-->
                        <div class="col">
                            <div class="mb-2">
                                <label class="h6" for="venue_name">Venue Name (required)</label>
                                <input type="text" name="venue_name" class="form-control" id="venue_name" required>
                            </div>
                        </div>

                        <!-- Address input-->
                        <div class="col">
                            <div class="mb-2">
                                <label class="h6" for="venue_address">Location (required)</label>
                                <input type="text" name="address" class="form-control" id="venue_address" required>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <!-- Phone number input-->
                        <div class="col">
                            <div class="mb-2">
                                <label class="h6" for="venue_phone">Contact Number (required)</label>
                                <input type="number" name="phone" class="form-control" id="venue_phone" required>
                            </div>
                        </div>

                        <!-- Price/hour input -->
                        <div class="col">
                            <div class="mb-2">
                                <label class="h6" for="venue_price">Price Per Hour (required)</label>
                                <input type="number" name="price" class="form-control" id="venue_price" required>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <!-- Capacity -->
                        <div class="col">
                            <div class="mb-2">
                                <label class="h6" for="capacity">Capacity</label>
                                <input type="number" name="capacity" class="form-control" id="capacity">
                            </div>
                        </div>

                        <!-- Area footage -->
                        <div class="col">
                            <div class="mb-2">
                                <label class="h6" for="area">Area</label>
                                <input type="number" name="area" class="form-control" id="area">
                            </div>
                        </div>
                    </div>

                    <!-- Amenities -->
                    <div class="form-group">
                        <label class="h6" for="amenities">Amenities</label>
                        <textarea type="text" name="amenities" class="form-control" id="amenities"></textarea>
                    </div>

                    <!-- Restrictions -->
                    <div class="form-group">
                        <label class="h6" for="restrictions">Restrictions</label>
                        <textarea type="text" name="restrictions" class="form-control" id="restrictions"></textarea>
                    </div>

                    <!-- Description textarea -->
                    <div class="form-group">
                        <label class="h6" for="description">Description</label>
                        <textarea type="text" name="description" class="form-control" id="description"></textarea>
                    </div>

                    <!-- Venue main photo -->
                    <div class="row">
                        <div class="col">
                            <div class="mb-2">
                                <label class="h6" for="main-photo">Main Photo (Required)</label>
                                    <div class="custom-file">
                                        <input type="file" name="main-photo" class="custom-file-input" id="main-photo" required>
                                        <label class="custom-file-label" for="main-photo">Choose Main Photo</label>
                                    </div>
                                <div id="preview-container-1" class="preview-container"></div>
                            </div>
                        </div>

                        <!-- Venue photo 1 -->
                        <div class="col">
                            <div class="mb-2">
                                <label class="h6" for="photo-1">Photo 1</label>
                                    <div class="custom-file">
                                        <input type="file" name="photo-1" class="custom-file-input" id="photo-1">
                                        <label class="custom-file-label" for="photo-1">Choose Photo 1</label>
                                    </div>
                                <div id="preview-container-2" class="preview-container"></div>
                            </div>
                        </div>
                    </div>

                    <!-- Venue photo 2 -->
                    <div class="row">
                        <div class="col">
                            <div class="mb-2">
                                <label class="h6" for="photo-2">Photo 2</label>
                                    <div class="custom-file">
                                        <input type="file" name="photo-2" class="custom-file-input" id="photo-2">
                                        <label class="custom-file-label" for="photo-2">Choose Photo 2</label>
                                    </div>
                                <div id="preview-container-3" class="preview-container"></div>
                            </div>
                        </div>

                        <!-- Venue photo 3 -->
                        <div class="col">
                            <div class="mb-2">
                                <label class="h6" for="photo-3">Photo 3</label>
                                    <div class="custom-file">
                                        <input type="file" name="photo-3" class="custom-file-input" id="photo-3">
                                        <label class="custom-file-label" for="photo-3">Choose Photo 3</label>
                                    </div>
                                <div id="preview-container-4" class="preview-container"></div>
                            </div>
                        </div>
                    </div>
                </form>            
            </div>
            
            <div class="modal-footer">
                <!-- Close button -->
                <button class="btn btn-default btn-sm" data-dismiss="modal">Close</button>
                <!-- Create button -->
                <button name="addVenue" class="btn btn-primary btn-sm" form="venue_create">Create</button>
            </div>
        </div>
    </div>
</div>