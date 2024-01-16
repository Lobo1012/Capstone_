<div class="modal fade" id="termsAndConditionsModal">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title"><b>Terms and Conditions</b></h4>
            </div>

            <div class="modal-body">
                <p>Please read the following terms and conditions carefully before booking a venue at EVSU Ormoc. By proceeding with the booking, you agree to abide by these terms and conditions.</p>
                <hr>
                    <p>1. <?= htmlspecialchars($terms['term_1']) ?></p>
                    <p>2. <?= htmlspecialchars($terms['term_2']) ?></p>
                    <p>3. <?= htmlspecialchars($terms['term_3']) ?></p>
                    <p>4. <?= htmlspecialchars($terms['term_4']) ?></p>
                    <p>5. <?= htmlspecialchars($terms['term_5']) ?></p>
                    <p>6. <?= htmlspecialchars($terms['term_6']) ?></p>
            </div>

            <div class="modal-footer">
                <button class="btn btn-default btn-sm pull-left" data-dismiss="modal">Close</button>
                <button class="btn btn-primary btn-sm" id="agreeToTerms" data-dismiss="modal">I Agree</button>
            </div>
        </div>
    </div>
</div>
