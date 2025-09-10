<script>
    function confirm_modal(delete_url) {
        console.log('Delete URL:', delete_url);
        // Use Bootstrap 5 modal API
        var modalElement = document.getElementById('confirm-delete');
        var modal = new bootstrap.Modal(modalElement);
        modal.show();
        
        // Set the delete link href
        var deleteLink = document.getElementById('delete_link');
        deleteLink.setAttribute('href', delete_url);
        
        // Add click event listener to delete button
        deleteLink.onclick = function(e) {
            e.preventDefault();
            console.log('Delete button clicked, sending AJAX request to:', delete_url);
            
            // AJAX request to delete
            fetch(delete_url, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                console.log('Delete response:', data);
                if (data.success) {
                    // Close modal
                    var modal = bootstrap.Modal.getInstance(document.getElementById('confirm-delete'));
                    modal.hide();
                    
                    // Reload page or remove row
                    location.reload();
                } else {
                    alert('Error: ' + (data.message || 'Failed to delete'));
                }
            })
            .catch(error => {
                console.error('Delete error:', error);
                alert('Error deleting service');
            });
        };
        
        console.log('Modal shown, delete link set to:', delete_url);
    }
</script>

<div class="modal fade admin-query" id="confirm-delete">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">{{ __('common.Delete Confirmation') }}</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal">
                    <i class="ti-close "></i>
                </button>
            </div>
            <div class="modal-body">
                <h3 class="text-center">{{__('common.Are you sure to delete ?')}}</h3>

                <div class="col-lg-12 text-center">
                    <div class="mt-40 d-flex justify-content-between">
                        <button type="button" class="primary-btn tr-bg"
                                data-bs-dismiss="modal">{{__('common.Cancel')}}</button>
                        <a id="delete_link" class="primary-btn semi_large2 fix-gr-bg" href="#">{{__('common.Delete')}}</a>

                        <a id="deletingButton" class="primary-btn semi_large2 fix-gr-bg d-none">
                            {{ __('common.Updating') }} ....
                            <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                            <span class="sr-only"></span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
