<div class="modal fade" tabindex="-1" id="cancel_report" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Cancel all reports ?</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="bg-light-dark mb-2 p-2 text-black">
                    <div class="d-flex align-items-center mb-2 gap-2">
                        <img
                            style="width: 120px; height: 68px"
                            :src="reportable.poster"
                            :alt="`${reportable.title} poster`"
                        />
                        <div>
                            <small x-text="reportable.title"></small>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer d-flex justify-content-between">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <form method="POST" :action="reportable.route">
                    @csrf
                    <button type="submit" class="btn btn-secondary">
                        <i class="fa-solid fa-xmark"></i> &nbsp; Cancel all reports
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
