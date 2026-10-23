<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: signin.php");
    exit;
}

// Fetch user email for display
require 'db_connection.php';
$stmt = $conn->prepare("SELECT email, full_name FROM users WHERE id = ?");
$stmt->bind_param("i", $_SESSION['user_id']);
$stmt->execute();
$res = $stmt->get_result();
$user = $res->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Account Settings | Bell Mount Chocolates</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="styles.css">

</head>
<body>
    <?php include 'components/header.php'; ?>

    <main class="py-5" style="min-height: 80vh; padding-top: 100px !important;">
        <div class="container">
            <h1 class="font-heading text-gold text-center mb-5" style="font-size: 3rem;">Account Settings</h1>

            <div class="row gy-5 gx-lg-5">
                <!-- Profile Info -->
                <div class="col-lg-4">
                    <div class="card-glass h-100 text-center p-5 position-relative overflow-hidden">
                        <div class="position-absolute top-50 start-50 translate-middle" style="width: 200px; height: 200px; background: radial-gradient(circle, rgba(212, 175, 55, 0.15) 0%, transparent 70%); filter: blur(30px);"></div>
                        <div class="mb-4 position-relative">
                            <i class="bi bi-person-circle display-1 text-gold" style="filter: drop-shadow(0 0 15px rgba(212, 175, 55, 0.3));"></i>
                        </div>
                        <h3 class="text-white mb-2"><?php echo htmlspecialchars((string)($user['full_name'] ?? ''), ENT_QUOTES, 'UTF-8'); ?></h3>
                        <p class="text-white-50 mb-4"><?php echo htmlspecialchars((string)($user['email'] ?? ''), ENT_QUOTES, 'UTF-8'); ?></p>
                        <div class="border-top border-secondary border-opacity-25 pt-4">
                            <p class="small text-gold text-uppercase letter-spacing-2 mb-0">Valued Member</p>
                        </div>
                    </div>
                </div>

                <!-- Settings Forms -->
                <div class="col-lg-8">
                    
                    <!-- Change Password -->
                    <div class="card-glass p-4 p-md-5 mb-5">
                        <h4 class="text-white mb-4 border-bottom border-warning border-opacity-25 pb-3"><i class="bi bi-shield-lock me-2 text-gold"></i>Security</h4>
                        <div id="pass-alert"></div>
                        
                        <div class="mb-4">
                            <label class="text-gold small text-uppercase letter-spacing-2 mb-2">1. Verify Identity</label>
                            <div class="d-flex gap-3 align-items-center">
                                <input type="text" class="form-control input-premium text-center" value="<?php echo htmlspecialchars((string)($user['email'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>" disabled style="border: none; background: rgba(255,255,255,0.05); border-radius: 5px;">
                                <button class="btn btn-outline-warning text-nowrap px-4" id="sendOtpPassBtn" onclick="sendOtp('pass')">Send OTP</button>
                            </div>
                            <small class="text-white-50 mt-2 d-block">We will send a 6-digit code to your registered email.</small>
                        </div>

                        <form id="passForm" style="display: none;" onsubmit="updatePassword(event)">
                            <div class="mb-4">
                                <label class="text-gold small text-uppercase letter-spacing-2 mb-2">2. Enter OTP Code</label>
                                <input type="text" name="otp" class="form-control input-premium" placeholder="Enter 6-digit code" required maxlength="6">
                            </div>
                            <div class="mb-4">
                                <label class="text-gold small text-uppercase letter-spacing-2 mb-2">3. New Password</label>
                                <input type="password" name="new_password" class="form-control input-premium" placeholder="Min 6 characters" required minlength="6">
                            </div>
                            <button type="submit" class="btn btn-custom btn--glow w-100 mt-2">Update Password</button>
                        </form>
                    </div>

                    <!-- Address Section -->
                    <div class="card-glass p-4 p-md-5 mb-5">
                        <div class="d-flex justify-content-between align-items-center mb-4 border-bottom border-warning border-opacity-25 pb-3">
                            <h4 class="text-white mb-0"><i class="bi bi-geo-alt me-2 text-gold"></i>My Addresses</h4>
                            <button class="btn btn-sm btn-outline-warning rounded-pill px-3" onclick="openAddressModal('add')"><i class="bi bi-plus-lg me-1"></i> Add New</button>
                        </div>
                        
                        <div class="row g-3" id="addressList">
                            <?php
                            $addr_stmt = $conn->prepare("SELECT * FROM user_addresses WHERE user_id = ? ORDER BY is_default DESC, created_at DESC");
                            $addr_stmt->bind_param("i", $_SESSION['user_id']);
                            $addr_stmt->execute();
                            $addrs = $addr_stmt->get_result();
                            
                            if ($addrs->num_rows > 0) {
                                while($addr = $addrs->fetch_assoc()) {
                                    $is_def = $addr['is_default'];
                                    $bg_class = $is_def ? 'background: rgba(212, 175, 55, 0.05); border-color: rgba(212, 175, 55, 0.4);' : 'background: rgba(255,255,255,0.02);';
                                    $badge = $is_def ? '<span class="badge bg-warning text-dark mb-3">Default</span>' : '';
                                    
                                    echo "
                                    <div class='col-md-6'>
                                        <div class='p-4 rounded h-100 position-relative border border-secondary border-opacity-25 d-flex flex-column' style='{$bg_class} transition: all 0.3s ease;'>
                                            {$badge}
                                            <div class='mb-3'>
                                                <h5 class='text-white mb-1'>{$addr['recipient_name']}</h5>
                                                <span class='badge border border-secondary text-white-50 fw-normal'>{$addr['type']}</span>
                                            </div>
                                            <p class='text-gold mb-2 font-monospace'>{$addr['phone']}</p>
                                            <p class='text-white-50 small mb-4 flex-grow-1'>
                                                {$addr['address_line1']}<br>
                                                " . ($addr['address_line2'] ? $addr['address_line2'] . '<br>' : '') . "
                                                {$addr['city']}, {$addr['state']} - {$addr['zip_code']}
                                            </p>
                                            <div class='d-flex gap-2 pt-3 border-top border-secondary border-opacity-25'>
                                                <button class='btn btn-sm btn-link text-gold text-decoration-none p-0 me-3' onclick='editAddress({$addr['id']})'>Edit</button>
                                                <button class='btn btn-sm btn-link text-danger text-decoration-none p-0 me-3' onclick='deleteAddress({$addr['id']})'>Delete</button>
                                                " . (!$is_def ? "<button class='btn btn-sm btn-link text-white-50 text-decoration-none p-0 ms-auto' onclick='setDefault({$addr['id']})'>Set Default</button>" : "") . "
                                            </div>
                                        </div>
                                    </div>
                                    ";
                                }
                            } else {
                                echo "<div class='col-12 text-center text-white-50 py-5 border border-dashed border-secondary rounded'>No addresses found. Add one to speed up checkout!</div>";
                            }
                            ?>
                        </div>
                    </div>

                    <!-- Delete Account -->
                    <div class="card-glass p-4 p-md-5 border-danger border-opacity-25">
                        <h4 class="text-danger mb-4"><i class="bi bi-exclamation-triangle me-2"></i>Danger Zone</h4>
                        <p class="text-white-50 mb-4">Once you deactivate your account, you will be logged out immediately. You can contact support to reactivate it within 30 days.</p>
                        
                        <div id="del-alert"></div>

                        <div class="mb-3">
                             <button class="btn btn-outline-danger w-100 py-3" type="button" data-bs-toggle="collapse" data-bs-target="#deleteCollapse">Deactivate My Account</button>
                        </div>

                        <div class="collapse" id="deleteCollapse">
                            <div class="card card-body bg-transparent border-0 p-0 mt-4">
                                <div class="mb-4">
                                    <label class="text-danger small text-uppercase letter-spacing-2 mb-2">Verify Identity</label>
                                    <div class="d-flex gap-3">
                                        <input type="text" class="form-control bg-transparent text-white border-danger border-opacity-50" value="<?php echo htmlspecialchars((string)($user['email'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>" disabled>
                                        <button class="btn btn-danger px-4" id="sendOtpDelBtn" onclick="sendOtp('del')">Send OTP</button>
                                    </div>
                                </div>
                                
                                <form id="delForm" style="display: none;" onsubmit="deactivateAccount(event)">
                                    <div class="mb-4">
                                        <label class="text-danger small text-uppercase letter-spacing-2 mb-2">Enter OTP Code</label>
                                        <input type="text" name="otp" class="form-control bg-transparent text-white border-danger" placeholder="Enter 6-digit code" required maxlength="6">
                                    </div>
                                    <button type="submit" class="btn btn-danger w-100 py-3">Confirm Deactivation</button>
                                </form>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </main>

    <!-- Address Modal -->
    <div class="modal fade" id="addressModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="background: #1a0f0d; border: 1px solid rgba(212, 175, 55, 0.3); color: #fff;">
                <div class="modal-header border-bottom border-secondary border-opacity-25">
                    <h5 class="modal-title font-heading text-gold" id="addrModalTitle">Add New Address</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="addressForm" onsubmit="saveAddress(event)">
                        <input type="hidden" name="action" id="addrAction" value="add">
                        <input type="hidden" name="address_id" id="addrId">
                        
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="block text-sm text-white-50 mb-1">Full Name</label>
                                <input type="text" name="recipient_name" id="recName" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label class="block text-sm text-white-50 mb-1">Phone Number</label>
                                <input type="text" name="phone" id="recPhone" class="form-control" placeholder="10-digit mobile" required pattern="[0-9]{10,15}">
                            </div>
                            <div class="col-12">
                                <label class="block text-sm text-white-50 mb-1">Address Line 1</label>
                                <input type="text" name="address_line1" id="line1" class="form-control" placeholder="House/Flat No, Building, Street" required>
                            </div>
                            <div class="col-12">
                                <label class="block text-sm text-white-50 mb-1">Address Line 2 (Optional)</label>
                                <input type="text" name="address_line2" id="line2" class="form-control" placeholder="Landmark, Area">
                            </div>
                            <div class="col-md-6">
                                <label class="block text-sm text-white-50 mb-1">City</label>
                                <input type="text" name="city" id="city" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label class="block text-sm text-white-50 mb-1">State</label>
                                <input type="text" name="state" id="state" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label class="block text-sm text-white-50 mb-1">ZIP Code</label>
                                <input type="text" name="zip_code" id="zip" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label class="block text-sm text-white-50 mb-1">Address Type</label>
                                <select name="type" id="type" class="form-select bg-dark text-white border-secondary">
                                    <option value="Home">Home</option>
                                    <option value="Work">Work</option>
                                    <option value="Other">Other</option>
                                </select>
                            </div>
                            <div class="col-12">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="is_default" id="isDefault">
                                    <label class="form-check-label text-white" for="isDefault">
                                        Set as Default Address
                                    </label>
                                </div>
                            </div>
                        </div>
                        <div class="mt-4">
                            <button type="submit" class="btn btn-custom btn--glow w-100 py-2 rounded-pill fw-bold">Save Address</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <?php include 'components/footer.php'; ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        const userEmail = "<?php echo $user['email']; ?>";

        function sendOtp(type) {
            const btn = document.getElementById(type === 'pass' ? 'sendOtpPassBtn' : 'sendOtpDelBtn');
            const alertDiv = document.getElementById(type === 'pass' ? 'pass-alert' : 'del-alert');
            
            btn.disabled = true;
            btn.innerHTML = 'Sending...';

            const formData = new FormData();
            formData.append('email', userEmail);
            formData.append('type', 'verify');

            fetch('send_otp.php', {
                method: 'POST',
                body: formData
            })
            .then(res => res.json())
            .then(data => {
                if (data.status === 'success') {
                    alertDiv.innerHTML = `<div class="alert alert-success py-2">OTP Sent! Check your email.</div>`;
                    document.getElementById(type + 'Form').style.display = 'block';
                    btn.innerHTML = 'Resend';
                    setTimeout(() => btn.disabled = false, 60000);
                } else {
                    alertDiv.innerHTML = `<div class="alert alert-danger py-2">${data.message}</div>`;
                    btn.disabled = false;
                    btn.innerHTML = 'Send OTP';
                }
            })
            .catch(err => {
                console.error(err);
                btn.disabled = false;
                btn.innerHTML = 'Send OTP';
            });
        }

        const addrModal = new bootstrap.Modal(document.getElementById('addressModal'));

        function openAddressModal(mode) {
            document.getElementById('addressForm').reset();
            document.getElementById('addrAction').value = 'add';
            document.getElementById('addrModalTitle').innerText = 'Add New Address';
            document.getElementById('addrId').value = '';
            addrModal.show();
        }

        function saveAddress(e) {
            e.preventDefault();
            const form = e.target;
            const formData = new FormData(form);

            fetch('address_action.php', { method: 'POST', body: formData })
            .then(res => res.json())
            .then(data => {
                if(data.status === 'success') {
                    // Quick reload to show changes simplified
                    location.reload(); 
                } else {
                    alert(data.message);
                }
            });
        }

        function editAddress(id) {
            fetch(`address_action.php?action=get_address&id=${id}`)
            .then(res => res.json())
            .then(data => {
                if(data.status === 'success') {
                    const d = data.data;
                    document.getElementById('addrAction').value = 'edit';
                    document.getElementById('addrId').value = d.id;
                    document.getElementById('recName').value = d.recipient_name;
                    document.getElementById('recPhone').value = d.phone;
                    document.getElementById('line1').value = d.address_line1;
                    document.getElementById('line2').value = d.address_line2;
                    document.getElementById('city').value = d.city;
                    document.getElementById('state').value = d.state;
                    document.getElementById('zip').value = d.zip_code;
                    document.getElementById('type').value = d.type;
                    document.getElementById('isDefault').checked = d.is_default == 1;
                    
                    document.getElementById('addrModalTitle').innerText = 'Edit Address';
                    addrModal.show();
                }
            });
        }

        function deleteAddress(id) {
            if(!confirm('Delete this address?')) return;
            const formData = new FormData();
            formData.append('action', 'delete');
            formData.append('address_id', id);
            
            fetch('address_action.php', { method: 'POST', body: formData })
            .then(res => res.json())
            .then(data => {
                if(data.status === 'success') location.reload();
                else alert(data.message);
            });
        }

        function setDefault(id) {
            const formData = new FormData();
            formData.append('action', 'set_default');
            formData.append('address_id', id);
            
            fetch('address_action.php', { method: 'POST', body: formData })
            .then(res => res.json())
            .then(data => {
                if(data.status === 'success') location.reload();
                else alert(data.message);
            });
        }

        function updatePassword(e) {
            e.preventDefault();
            const form = e.target;
            const formData = new FormData(form);
            formData.append('action', 'change_password');

            fetch('settings_action.php', { method: 'POST', body: formData })
            .then(res => res.json())
            .then(data => {
                const alertDiv = document.getElementById('pass-alert');
                if (data.status === 'success') {
                    alertDiv.innerHTML = `<div class="alert alert-success">${data.message}</div>`;
                    form.reset();
                    form.style.display = 'none';
                } else {
                    alertDiv.innerHTML = `<div class="alert alert-danger">${data.message}</div>`;
                }
            });
        }

        function deactivateAccount(e) {
            e.preventDefault();
            if(!confirm('Are you strictly sure you want to deactivate your account?')) return;
            
            const form = e.target;
            const formData = new FormData(form);
            formData.append('action', 'deactivate_account');

            fetch('settings_action.php', { method: 'POST', body: formData })
            .then(res => res.json())
            .then(data => {
                const alertDiv = document.getElementById('del-alert');
                if (data.status === 'success') {
                    alertDiv.innerHTML = `<div class="alert alert-success">${data.message}</div>`;
                    setTimeout(() => window.location.href = data.redirect, 2000);
                } else {
                    alertDiv.innerHTML = `<div class="alert alert-danger">${data.message}</div>`;
                }
            });
        }
    </script>
</body>
</html>
