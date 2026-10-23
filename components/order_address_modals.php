<!-- Select Address Modal -->
<div class="modal fade" id="selectAddressModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="background: #1a0f0d; border: 1px solid rgba(212, 175, 55, 0.3); color: #fff;">
            <div class="modal-header border-bottom border-secondary border-opacity-25">
                <h5 class="modal-title font-heading text-gold">Select Delivery Address</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div id="addressListContainer" class="d-flex flex-column gap-3">
                    <!-- Loaded via AJAX -->
                </div>
                <button class="btn btn-outline-warning w-100 mt-3 border-opacity-25" onclick="openQuickAddAddress()">
                    <i class="bi bi-plus-lg me-2"></i>Add New Address
                </button>
            </div>
            <div class="modal-footer border-top border-secondary border-opacity-25">
                <button type="button" class="btn btn-custom btn--glow rounded-pill px-4 w-100" onclick="confirmAddressSelection()">
                    Proceed to WhatsApp <i class="bi bi-whatsapp ms-2"></i>
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Quick Add Address Modal -->
<div class="modal fade" id="quickAddAddressModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="background: #1a0f0d; border: 1px solid rgba(212, 175, 55, 0.3); color: #fff;">
            <div class="modal-header border-bottom border-secondary border-opacity-25">
                <h5 class="modal-title font-heading text-gold">Add New Address</h5>
                <button type="button" class="btn-close btn-close-white" onclick="backToSelection()" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="quickAddressForm" onsubmit="saveQuickAddress(event)">
                    <input type="hidden" name="action" value="add">
                    <input type="hidden" name="is_default" value="1"> <!-- Force default for quick add -->
                    
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="block text-sm text-white-50 mb-1">Full Name</label>
                            <input type="text" name="recipient_name" class="form-control bg-dark text-white border-secondary" required>
                        </div>
                        <div class="col-md-6">
                            <label class="block text-sm text-white-50 mb-1">Phone Number</label>
                            <input type="text" name="phone" class="form-control bg-dark text-white border-secondary" required pattern="[0-9]{10,15}">
                        </div>
                        <div class="col-12">
                            <label class="block text-sm text-white-50 mb-1">Address Line 1</label>
                            <input type="text" name="address_line1" class="form-control bg-dark text-white border-secondary" placeholder="House/Flat No, Street" required>
                        </div>
                        <div class="col-12">
                            <label class="block text-sm text-white-50 mb-1">Address Line 2</label>
                            <input type="text" name="address_line2" class="form-control bg-dark text-white border-secondary" placeholder="Landmark">
                        </div>
                        <div class="col-md-6">
                            <label class="block text-sm text-white-50 mb-1">City</label>
                            <input type="text" name="city" class="form-control bg-dark text-white border-secondary" required>
                        </div>
                        <div class="col-md-6">
                            <label class="block text-sm text-white-50 mb-1">State</label>
                            <input type="text" name="state" class="form-control bg-dark text-white border-secondary" required>
                        </div>
                        <div class="col-md-6">
                            <label class="block text-sm text-white-50 mb-1">ZIP Code</label>
                            <input type="text" name="zip_code" class="form-control bg-dark text-white border-secondary" required>
                        </div>
                        <div class="col-md-6">
                            <label class="block text-sm text-white-50 mb-1">Type</label>
                            <select name="type" class="form-select bg-dark text-white border-secondary">
                                <option value="Home">Home</option>
                                <option value="Work">Work</option>
                                <option value="Other">Other</option>
                            </select>
                        </div>
                    </div>
                    <div class="mt-4">
                        <button type="submit" class="btn btn-custom btn--glow w-100 py-2 rounded-pill fw-bold">Save & Continue</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    var orderCallback = null;
    var selectModal = null;
    var addModal = null;

    function getSelectModal() {
        if (!selectModal) {
            var el = document.getElementById('selectAddressModal');
            if (el && window.bootstrap) {
                selectModal = new window.bootstrap.Modal(el);
            }
        }
        return selectModal;
    }

    function getAddModal() {
        if (!addModal) {
            var el = document.getElementById('quickAddAddressModal');
            if (el && window.bootstrap) {
                addModal = new window.bootstrap.Modal(el);
            }
        }
        return addModal;
    }

    function initiateOrderFlow(callback) {
        orderCallback = callback;
        loadAddresses();
    }

    function loadAddresses() {
        var container = document.getElementById('addressListContainer');
        container.innerHTML = '<div class="text-center text-white-50"><span class="spinner-border spinner-border-sm"></span> Loading addresses...</div>';
        
        var params = new URLSearchParams();
        params.append('action', 'list_json');
        
        fetch('address_action.php', { method: 'POST', body: params })
        .then(function(res) { return res.json(); })
        .then(function(data) {
            if(data.status === 'success' && data.addresses.length > 0) {
                renderAddressList(data.addresses);
                if (getSelectModal()) getSelectModal().show();
            } else {
                openQuickAddAddress(true);
            }
        })
        .catch(function(err) {
            console.error(err);
            openQuickAddAddress(true);
        });
    }

    function renderAddressList(addresses) {
        var container = document.getElementById('addressListContainer');
        container.innerHTML = '';
        
        addresses.forEach(function(addr, index) {
            var isChecked = addr.is_default == 1 ? 'checked' : (index === 0 ? 'checked' : '');
            var html = `
                <div class="form-check p-3 border border-secondary border-opacity-25 rounded" style="background: rgba(255,255,255,0.02);">
                    <input class="form-check-input mt-2" type="radio" name="orderAddress" id="addr_${addr.id}" value="${addr.id}" 
                        data-full="Name: ${addr.recipient_name}%0aPhone: ${addr.phone}%0aAddress: ${addr.address_line1}, ${addr.city}, ${addr.zip_code}" 
                        ${isChecked} style="border-color: #D4AF37;">
                    <label class="form-check-label w-100 ms-2" for="addr_${addr.id}">
                        <div class="d-flex justify-content-between">
                            <span class="text-white fw-bold">${addr.recipient_name} <small class="text-white-50">(${addr.type})</small></span>
                            <span class="text-gold small">${addr.phone}</span>
                        </div>
                        <div class="text-white-50 small mt-1">
                            ${addr.address_line1}, ${addr.city}, ${addr.state} - ${addr.zip_code}
                        </div>
                    </label>
                </div>
            `;
            container.innerHTML += html;
        });
    }

    function openQuickAddAddress(force) {
        if(!force && getSelectModal()) getSelectModal().hide();
        if (getAddModal()) getAddModal().show();
    }

    function backToSelection() {
        if (getAddModal()) getAddModal().hide();
        loadAddresses();
    }

    function saveQuickAddress(e) {
        e.preventDefault();
        var form = e.target;
        var formData = new FormData(form);

        fetch('address_action.php', { method: 'POST', body: formData })
        .then(function(res) { return res.json(); })
        .then(function(data) {
            if(data.status === 'success') {
                form.reset();
                if (getAddModal()) getAddModal().hide();
                loadAddresses();
            } else {
                alert(data.message);
            }
        });
    }

    function confirmAddressSelection() {
        var selected = document.querySelector('input[name="orderAddress"]:checked');
        if(!selected) {
            alert("Please select an address");
            return;
        }
        var addressText = selected.getAttribute('data-full');
        if (getSelectModal()) getSelectModal().hide();
        if(orderCallback) orderCallback(addressText);
    }
</script>
