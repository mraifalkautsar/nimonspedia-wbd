<?php require_once __DIR__ . "/../layouts/_header.php"; ?>



<div class="auth-page">
  <div class="auth-container">
    <div class="auth-card">
      <div class="auth-header">
        <h2>Profil Saya</h2>
      </div>

      <form method="POST" action="/profile/update" id="profileForm" class="auth-form">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(
            $csrf,
        ) ?>">
        <div class="form-group">
          <label for="name">Nama</label>
          <input type="text" id="name" name="name" value="<?= htmlspecialchars(
              $user["name"] ?? "",
          ) ?>" required>
        </div>
        <div class="form-group">
          <label for="email">Email (tidak dapat diubah)</label>
          <input type="email" id="email" name="email" value="<?= htmlspecialchars(
              $user["email"] ?? "",
          ) ?>" readonly>
        </div>
        <div class="form-group">
          <label for="address">Alamat</label>
          <input type="text" id="address" name="address" value="<?= htmlspecialchars(
              $user["address"] ?? "",
          ) ?>" placeholder="<?= htmlspecialchars(
    $user["address"] ?? "Alamat Anda",
) ?>" required>
        </div>

        <button type="button" id="profileSave" class="btn btn-primary">Simpan Perubahan</button>
        <span id="profileSaving" style="display:none">Menyimpan…</span>
      </form>
      <hr>

      <div class="auth-form">
          <h3>Pengaturan Notifikasi</h3>
          <div id="push-unsupported" style="display: none; color: red; margin-bottom: 15px;">
              Browser Anda tidak mendukung Push Notification.
          </div>
          <div id="push-controls">
              <div class="form-group-row">
                  <label for="notif-enabled" class="push-toggle-label">Enable Push Notifications</label>
                  <label class="switch">
                      <input type="checkbox" id="notif-enabled">
                      <span class="slider round"></span>
                  </label>
              </div>
              <div id="notif-prefs" class="notif-prefs-disabled">
                  <div class="form-group-checkbox">
                      <input type="checkbox" id="chat-notif" name="chat_enabled" <?= !empty(
                          $push_preferences["chat_enabled"]
                      )
                          ? "checked"
                          : "" ?>>
                      <label for="chat-notif">Notifikasi Chat</label>
                  </div>
                  <div class="form-group-checkbox">
                      <input type="checkbox" id="auction-notif" name="auction_enabled" <?= !empty(
                          $push_preferences["auction_enabled"]
                      )
                          ? "checked"
                          : "" ?>>
                      <label for="auction-notif">Notifikasi Lelang</label>
                  </div>
                  <div class="form-group-checkbox">
                      <input type="checkbox" id="order-notif" name="order_enabled" <?= !empty(
                          $push_preferences["order_enabled"]
                      )
                          ? "checked"
                          : "" ?>>
                      <label for="order-notif">Notifikasi Pesanan</label>
                  </div>
              </div>
          </div>
      </div>

    </div>
  </div>
</div>

<script src="/public/sw.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const enableNotifToggle = document.getElementById('notif-enabled');
        const prefsDiv = document.getElementById('notif-prefs');

        let swRegistration = null;
        let isSubscribed = false;

        function urlB64ToUint8Array(base64String) {
            const padding = '='.repeat((4 - base64String.length % 4) % 4);
            const base64 = (base64String + padding).replace(/\-/g, '+').replace(/_/g, '/');
            const rawData = window.atob(base64);
            const outputArray = new Uint8Array(rawData.length);
            for (let i = 0; i < rawData.length; ++i) {
                outputArray[i] = rawData.charCodeAt(i);
            }
            return outputArray;
        }

        async function getVapidKey() {
            try {
                const response = await fetch('node/api/push/vapidPublicKey');
                if (!response.ok) {
                    throw new Error('Failed to get VAPID key');
                }
                return await response.text();
            } catch (error) {
                console.error('Error fetching VAPID public key:', error);
                return null;
            }
        }

        async function subscribeUser() {
            const applicationServerKey = await getVapidKey();
            if (!applicationServerKey) {
                alert('Tidak bisa subscribe, konfigurasi server bermasalah.');
                return;
            }
            try {
                const subscription = await swRegistration.pushManager.subscribe({
                    userVisibleOnly: true,
                    applicationServerKey: urlB64ToUint8Array(applicationServerKey),
                });
                console.log('User is subscribed.');
                await sendSubscriptionToServer(subscription);
                isSubscribed = true;
                updateUI();
            } catch (err) {
                console.log('Failed to subscribe the user: ', err);
                isSubscribed = false;
                updateUI();
            }
        }

        async function unsubscribeUser() {
            const subscription = await swRegistration.pushManager.getSubscription();
            if (subscription) {
                try {
                    await subscription.unsubscribe();
                    console.log('User is unsubscribed.');
                    // TODO: Also remove subscription from server
                    isSubscribed = false;
                    updateUI();
                } catch (error) {
                    console.log('Error unsubscribing', error);
                }
            }
        }

        async function sendSubscriptionToServer(subscription) {
            try {
                const response = await fetch('node/api/push/subscribe', {
                    method: 'POST',
                    body: JSON.stringify(subscription),
                    headers: {
                        'Content-Type': 'application/json',
                    }
                });
                if (!response.ok) {
                    throw new Error('Failed to send subscription to server.');
                }
                console.log('Subscription sent to server.');
            } catch (error) {
                console.error(error);
            }
        }

        function updateUI() {
            enableNotifToggle.checked = isSubscribed;
            prefsDiv.classList.toggle('notif-prefs-disabled', !isSubscribed);
        }

        if ('serviceWorker' in navigator && 'PushManager' in window) {
            console.log('Service Worker and Push is supported');
            navigator.serviceWorker.register('/sw.js')
                .then(function (swReg) {
                    console.log('Service Worker is registered', swReg);
                    swRegistration = swReg;
                    // Check initial subscription status
                    swRegistration.pushManager.getSubscription().then(function (subscription) {
                        isSubscribed = !(subscription === null);
                        updateUI();
                    });
                })
                .catch(function (error) {
                    console.error('Service Worker Error', error);
                });
        } else {
            console.warn('Push messaging is not supported');
            document.getElementById('push-unsupported').style.display = 'block';
            document.getElementById('push-controls').style.display = 'none';
        }

        enableNotifToggle.addEventListener('change', function () {
            if (this.checked) {
                subscribeUser();
            } else {
                unsubscribeUser();
            }
        });

        // Handle preferences checkboxes
        const prefCheckboxes = document.querySelectorAll('#notif-prefs input[type="checkbox"]');
        prefCheckboxes.forEach(checkbox => {
            checkbox.addEventListener('change', async function() {
                const preference = {
                    [this.name]: this.checked
                };
                try {
                    const response = await fetch('/api/profile/push-prefs', {
                        method: 'POST',
                        body: JSON.stringify(preference),
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '<?= htmlspecialchars($csrf) ?>'
                        }
                    });
                    if (!response.ok) throw new Error('Failed to update preferences.');
                    const result = await response.json();
                    if(result.success) {
                        console.log('Preferences updated');
                    }
                } catch (error) {
                    console.error('Error updating preferences:', error);
                    // Revert checkbox state on error
                    this.checked = !this.checked;
                }
            });
        });
    });
</script>

<?php require_once __DIR__ . "/../layouts/_footer.php"; ?>

<?php if (!empty($flash)): ?>
<script>
  document.addEventListener('DOMContentLoaded', function() {
    if (typeof showFlashPopup === 'function') {
      showFlashPopup(<?= json_encode($flash["message"]) ?>, <?= json_encode(
    $flash["success"] ? "success" : "error",
) ?>);
    }
  });
</script>
<?php endif; ?>

<script>
document.getElementById('profileSave').addEventListener('click', function(){
  EcommerceUtils.showConfirmationModal(
    'Simpan perubahan profil?',
    () => {
      const submitBtn = this;
      const saving = document.getElementById('profileSaving');
      submitBtn.disabled = true;
      saving.style.display = 'inline';
      document.getElementById('profileForm').submit();
    }
  );
});

document.getElementById('changePwdBtn').addEventListener('click', function(){
  const oldp = document.getElementById('old_password').value;
  const newp = document.getElementById('new_password').value;
  const conf = document.getElementById('confirm_password').value;
  if (!oldp || !newp || !conf){ alert('Semua field wajib diisi.'); return; }
  if (newp !== conf){ alert('Password baru dan konfirmasi tidak cocok.'); return; }
  function validatePassword(p){
    if (p.length < 8) return 'Password harus minimal 8 karakter.';
    if (!/[A-Z]/.test(p)) return 'Password harus mengandung huruf besar.';
    if (!/[a-z]/.test(p)) return 'Password harus mengandung huruf kecil.';
    if (!/[0-9]/.test(p)) return 'Password harus mengandung angka.';
    if (!/[^A-Za-z0-9]/.test(p)) return 'Password harus mengandung simbol.';
    return null;
  }
  const err = validatePassword(newp);
  if (err){ alert(err); return; }

  EcommerceUtils.showConfirmationModal(
    'Yakin ingin mengubah password?',
    () => {
      const btn = this;
      const loading = document.getElementById('changePwdLoading');
      btn.disabled = true;
      loading.style.display = 'inline';
      document.getElementById('changePwdForm').submit();
    }
  );
});

document.addEventListener('click', function(e){
  if (e.target.matches('.toggle-password')){
    const target = document.getElementById(e.target.dataset.target);
    if (!target) return;
    target.type = target.type === 'password' ? 'text' : 'password';
  }
});
</script>

<?php require_once __DIR__ . "/../layouts/_footer.php"; ?>
