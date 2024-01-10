<div class="modal fade" id="termsAndConditionsModal" tabindex="-1" role="dialog" aria-labelledby="termsAndConditions" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="termsAndConditions"><b>Terms and Conditions</b></h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
                </button>
            </div>
            
            <div class="modal-body">
                <p>Please read the following terms and conditions carefully before booking a venue at EVSU Ormoc campus. By proceeding with the booking, you agree to abide by these terms and conditions.</p>
                <hr>
                <p>1. <?= htmlspecialchars($terms['term_1']) ?></p>
                <p>2. <?= htmlspecialchars($terms['term_2']) ?></p>
                <p>3. <?= htmlspecialchars($terms['term_3']) ?></p>
                <p>4. <?= htmlspecialchars($terms['term_4']) ?></p>
                <p>5. <?= htmlspecialchars($terms['term_5']) ?></p>
                <p>6. <?= htmlspecialchars($terms['term_6']) ?></p>
                <hr>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary" id="agreeToTerms">I Agree</button>
            </div>
        </div>
    </div>
</div>
