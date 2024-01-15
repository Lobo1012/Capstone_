<!--Edit Venue -->
<div class="modal fade" id="editVenuemodal" tabindex="-1" role="dialog" aria-labelledby="editVenue" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="editVenue"><b>Edit venue</b></h4>
            </div>

            <div class="modal-body">
                <form action="../components/core/admin/venue/venue_edit.php" id="edit-form" method="POST" enctype="multipart/form-data">
                    <!-- Hiddent Id -->
                    <input type="hidden" name="venue_id" class="id">
                    
                    <div class="row">
                        <!-- Venue name -->
                        <div class="col">
                            <div class="mb-2">
                                <label class="h6" for="venueName">Venue</label>
                                <input type="text" name="venue_name" id="venueName" class="form-control">
                            </div>
                        </div>

                        <!-- Location-->
                        <div class="col">
                            <div class="mb-2">
                                <label class="h6" for="venueAddress">Location</label>
                                <input type="text" name="address" class="form-control" id="venueAddress" required>
                            </div>
                        </div>
                    </div>

                    <!-- Phone number-->
                    <div class="row">
                        <div class="col">
                            <div class="mb-2">
                                <label class="h6" for="venuePhone">Contact</label>
                                    <input type="number" name="phone" class="form-control" id="venuePhone" required>
                                </div>
                            </div>

                    <!-- Price/hour -->
                    <div class="col">
                        <div class="mb-2">
                            <label class="h6" for="venuePrice">Price Per Hour</label>
                                <input type="number" name="price" class="form-control" id="venuePrice">
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <!-- Capacity -->
                        <div class="col">
                            <div class="mb-2">
                                <label class="h6" for="capacity">Capacity</label>
                                <input type="text" name="capacity" class="form-control" id="venueCapacity">
                            </div>
                        </div>

                        <!-- Area footage -->
                        <div class="col">
                            <div class="mb-2">
                                <label class="h6" for="area">Area</label>
                                <input type="text" name="area" class="form-control" id="venueArea">
                            </div>
                        </div>
                    </div>

                    <!-- Amenities -->
                    <div class="form-group">
                        <label class="h6" for="amenities">Amenities</label>
                        <textarea type="text" name="amenities" class="form-control" id="venueAmenities"></textarea>
                    </div>

                    <!-- Restrictions -->
                    <div class="form-group">
                        <label class="h6" for="restrictions">Restrictions</label>
                        <textarea type="text" name="restrictions" class="form-control" id="venueRestrictions"></textarea>
                    </div>

                    <!-- Description textarea -->
                    <div class="form-group">
                        <label class="h6" for="venueDescription">Description</label>
                        <textarea type="text" name="description" class="form-control" id="venueDescription"></textarea>
                    </div>

                    <!-- Status radio buttons -->
                    <div class="form-group">
                        <label class="h6">Status</label>
                        <div class="row mb-4">
                            <div class="col">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="status" id="available" value="available">
                                    <label class="form-check-label" for="available">Available</label>
                                </div>
                            </div>
                            <div class="col">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="status" id="not-available" value="not-available">
                                    <label class="form-check-label" for="not-available">Not available</label>
                                </div>
                            </div>
                            <div class="col">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="status" id="under-maintenance" value="under-maintenance">
                                    <label class="form-check-label" for="under-maintenance">Under maintenance</label>
                                <div class="icheck-primary">
                                    <input class="form-check-input" type="radio" name="status" id="edit_available" value="available" <?= ($status === 'available') ? 'checked' : ''; ?>>
                                    <label class="form-check-label" for="edit_available">Available</label>
                                </div>
                            </div>
                            <div class="col">
                                <div class="icheck-primary">
                                    <input class="form-check-input" type="radio" name="status" id="edit_not-available" value="not-available" <?= ($status === 'not-available') ? 'checked' : ''; ?>>
                                    <label class="form-check-label" for="edit_not-available">Not available</label>
                                </div>
                            </div>
                            <div class="col">
                                <div class="icheck-primary">
                                    <input class="form-check-input" type="radio" name="status" id="edit_under-maintenance" value="under-maintenance" <?= ($status === 'under-maintenance') ? 'checked' : ''; ?>>
                                    <label class="form-check-label" for="edit_under-maintenance">Under maintenance</label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Venue main photo -->
                    <div class="row">
                        <div class="col">
                            <div class="mb-2">
                                <label class="h6" for="edit-main-photo">Main Photo (required)</label>
                                    <div class="custom-file">
                                        <input type="file" name="edit-main-photo" class="custom-file-input" id="edit-main-photo">
                                        <label class="custom-file-label" for="edit-main-photo">Choose Main Photo</label>
                                    </div>
                                <div id="edit-preview-container-1" class="preview-container"></div>
                            </div>
                        </div>

                        <!-- Venue photo 1 -->
                        <div class="col">
                            <div class="mb-2">
                                <label class="h6" for="edit-photo-1">Photo 1</label>
                                    <div class="custom-file">
                                        <input type="file" name="edit-photo-1" class="custom-file-input" id="edit-photo-1">
                                        <label class="custom-file-label" for="edit-photo-1">Choose Photo 1</label>
                                    </div>
                                <div id="edit-preview-container-2" class="preview-container"></div>
                            </div>
                        </div>
                    </div>

                    <!-- Venue photo 2 -->
                    <div class="row">
                        <div class="col">
                            <div class="mb-2">
                                <label class="h6" for="edit-photo-2">Photo 2</label>
                                    <div class="custom-file">
                                        <input type="file" name="edit-photo-2" class="custom-file-input" id="edit-photo-2">
                                        <label class="custom-file-label" for="edit-photo-2">Choose Photo 2</label>
                                    </div>
                                <div id="edit-preview-container-3" class="preview-container"></div>
                            </div>
                        </div>

                        <!-- Venue photo 3 -->
                        <div class="col">
                            <div class="mb-2">
                                <label class="h6" for="edit-photo-3">Photo 3</label>
                                    <div class="custom-file">
                                        <input type="file" name="edit-photo-3" class="custom-file-input" id="edit-photo-3">
                                        <label class="custom-file-label" for="edit-photo-3">Choose Photo 3</label>
                                    </div>
                                <div id="edit-preview-container-4" class="preview-container"></div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
                    
            <div class="modal-footer">
                <!-- Close button -->
                <button class="btn btn-default btn-sm" data-dismiss="modal">Close</button>
                <!-- Update button -->
                <button class="btn btn-primary btn-sm" form="edit-form">Update</button>
            </div>
        </div>
    </div>
</div>