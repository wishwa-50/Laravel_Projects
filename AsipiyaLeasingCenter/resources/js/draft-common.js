/**
 * Customer Draft Common JS
 * Handles NIC lookups, form population, and SweetAlert2 integration
 */

window.DraftManager = {
    /**
     * Fetch draft by NIC and show confirmation prompt
     * @param {string} nic 
     * @param {function} onConfirm Callback when user confirms loading
     */
    lookupByNic: function(nic, onConfirm) {
        if (!nic || nic.length < 10) return;

        fetch(`/customer-drafts/by-nic/${nic}`)
            .then(response => response.json())
            .then(data => {
                if (data.success && data.draft) {
                    Swal.fire({
                        title: 'Draft Found!',
                        text: `A draft was found for NIC: ${nic}. Would you like to load the details?`,
                        icon: 'info',
                        showCancelButton: true,
                        confirmButtonColor: '#4f46e5',
                        cancelButtonColor: '#6b7280',
                        confirmButtonText: 'Yes, load it!',
                        cancelButtonText: 'No, keep current'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            onConfirm(data.draft);
                            Swal.fire({
                                title: 'Loaded!',
                                text: 'Draft details have been populated.',
                                icon: 'success',
                                timer: 1500,
                                showConfirmButton: false
                            });
                        }
                    });
                }
            })
            .catch(error => {
                console.error('Error fetching draft:', error);
            });
    },

    /**
     * Show delete confirmation for a draft
     * @param {string} formId The ID of the form to submit
     */
    confirmDelete: function(formId) {
        Swal.fire({
            title: 'Are you sure?',
            text: "You won't be able to revert this!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#ef4444',
            cancelButtonColor: '#6b7280',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById(formId).submit();
            }
        });
    }
};

/**
 * Specifically for CustomerDraft.blade.php 
 */
window.editDraft = function(draft) {
    const form = document.getElementById('draft-form');
    const methodField = document.getElementById('method-field');
    const submitBtn = document.getElementById('submit-btn');
    const resetBtn = document.getElementById('reset-btn');
    
    // Set form action and method
    form.action = `/customer-drafts/${draft.id}`;
    methodField.innerHTML = '<input type="hidden" name="_method" value="PUT">';
    
    // Populate fields
    document.getElementById('draft_id').value = draft.id;
    document.getElementById('name').value = draft.name;
    document.getElementById('nic').value = draft.nic || '';
    document.getElementById('contact_no').value = draft.contact_no || '';
    document.getElementById('longitude').value = draft.longitude || '';
    document.getElementById('latitude').value = draft.latitude || '';
    document.getElementById('address').value = draft.address || '';
    
    // Update UI
    submitBtn.innerHTML = '<i class="bi bi-check-lg me-2"></i> Update Draft';
    resetBtn.style.display = 'block';
    
    // Scroll to form
    window.scrollTo({ top: 0, behavior: 'smooth' });
};

window.resetDraftForm = function() {
    const form = document.getElementById('draft-form');
    const methodField = document.getElementById('method-field');
    const submitBtn = document.getElementById('submit-btn');
    const resetBtn = document.getElementById('reset-btn');
    
    form.reset();
    form.action = "/customer-drafts";
    methodField.innerHTML = '';
    submitBtn.innerHTML = '<i class="bi bi-save me-2"></i> Save Draft';
    resetBtn.style.display = 'none';
};
