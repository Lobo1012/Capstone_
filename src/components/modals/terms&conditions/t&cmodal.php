<!-- Terms and Conditions Modal -->
<div class="modal fade" id="termsAndConditionsModal">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title"><b>Terms and Conditions</b></h4>
            </div>

            <div class="modal-body">
                <?php
                    if (empty($terms_data)) {
                        echo '<p>No terms and conditions available at the moment.</p>';
                    } else {
                        echo '<p>Please read the following terms and conditions carefully before booking a venue at EVSU Ormoc. By proceeding with the booking, you agree to abide by these terms and conditions.</p>';
                        echo '<hr>';

                        foreach ($terms_data as $term) {
                            echo '<p><b>'. htmlspecialchars($term['title']) .'</b></p>';
                            echo '<p style="text-indent: 20px;">'. htmlspecialchars($term['description']) .'</p>';
                        }
                    }
                ?>
            </div>

            <div class="modal-footer">
                <button class="btn btn-default btn-sm pull-left" data-dismiss="modal">Close</button>
                <button class="btn btn-primary btn-sm" id="agreeToTerms" data-dismiss="modal">I Agree</button>
            </div>
        </div>
    </div>
</div>