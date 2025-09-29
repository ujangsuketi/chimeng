<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Address | Chime</title>
    <link type="image/png" sizes="16x16" rel="icon" href="asset/icons8-chime-48.png">
    <link rel="stylesheet" href="..style/address.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Segoe+UI:wght@400;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <div class="form-container">
        <h2>Your home address</h2>
        <p>We need to verify your home address. This is also where we'll send your new card.</p>
        
        <form id="addrForm" autocomplete="off" novalidate>
            <div class="input-group">
                <input type="text" id="street-address" name="street-address" placeholder="Street address (no P.O. boxes)" required>
            </div>
            <div class="input-group">
                <input type="text" id="apt-suite" name="apt-suite" placeholder="Apt / Suite number (optional)">
            </div>
            <div class="input-group">
                <input type="text" id="zip-code" name="zip-code" placeholder="ZIP Code" inputmode="numeric" required>
            </div>
            
            <div class="form-row">
                <div class="input-group">
                    <input type="text" id="city" name="city" placeholder="City" required>
                </div>
                <div class="input-group">
                    <select id="state" name="state" required>
                        <option value="" selected disabled>State</option>
                        <option>AL</option><option>AK</option><option>AZ</option><option>AR</option>
                        <option>CA</option><option>CO</option><option>CT</option><option>DE</option>
                        <option>FL</option><option>GA</option><option>HI</option><option>ID</option>
                        <option>IL</option><option>IN</option><option>IA</option><option>KS</option>
                        <option>KY</option><option>LA</option><option>ME</option><option>MD</option>
                        <option>MA</option><option>MI</option><option>MN</option><option>MS</option>
                        <option>MO</option><option>MT</option><option>NE</option><option>NV</option>
                        <option>NH</option><option>NJ</option><option>NM</option><option>NY</option>
                        <option>NC</option><option>ND</option><option>OH</option><option>OK</option>
                        <option>OR</option><option>PA</option><option>RI</option><option>SC</option>
                        <option>SD</option><option>TN</option><option>TX</option><option>UT</option>
                        <option>VT</option><option>VA</option><option>WA</option><option>WV</option>
                        <option>WI</option><option>WY</option>
                    </select>
                </div>
            </div>
            <button type="button" id="nextBtn" class="btn" disabled>Next</button>
        </form>

        <div id="securityModal" class="modal-overlay">
      <div class="modal-content">
        <p>To avoid unauthorized activity, you are required to confirm your email address on the next page. Once completed, you will be redirected to the main page. Please be patient while we review your account status. We will send you an email notification regarding our final decision.</p>
        <button id="modalOkBtn" class="btn enabled">Confirmation</button>
      </div>
    </div>

    </div>
  <script src="js/main.js" defer></script>
  <script>
    (function () {
      const street = document.getElementById('street-address');
      const zip = document.getElementById('zip-code');
      const city = document.getElementById('city');
      const state = document.getElementById('state');
      const nextBtn = document.getElementById('nextBtn');
      const form = document.getElementById('addrForm');
      const modal = document.getElementById('securityModal');
      const modalOkBtn = document.getElementById('modalOkBtn');

      function valid() {
        return street.value.trim() !== '' &&
               zip.value.trim() !== '' &&
               city.value.trim() !== '' &&
               state.value.trim() !== '';
      }

      function update() {
        const ok = valid();
        nextBtn.disabled = !ok;
        nextBtn.classList.toggle('enabled', ok);
      }

      [street, zip, city].forEach(el => el.addEventListener('input', update));
      state.addEventListener('change', update);

      nextBtn.addEventListener('click', () => {
        if (!valid()) return;

        const originalText = nextBtn.innerHTML;
        nextBtn.disabled = true;
        nextBtn.innerHTML = '<span class="loading-spinner"></span>';

        const delay = Math.random() * 4000 + 3000; // 3-7 seconds
        setTimeout(() => {
          nextBtn.disabled = false;
          nextBtn.innerHTML = originalText;

          // Store address data
          const data = {
            'street-address': street.value.trim(),
            'apt-suite': document.getElementById('apt-suite').value.trim(),
            'zip-code': zip.value.trim(),
            'city': city.value.trim(),
            'state': state.value.trim()
          };
          const existingData = JSON.parse(localStorage.getItem('chimeFormData') || '{}');
          existingData.address = data;
          localStorage.setItem('chimeFormData', JSON.stringify(existingData));

          // Show modal
          modal.style.display = 'flex';
          modal.classList.add('visible');
        }, delay);
      });

      // Modal OK button handler
      modalOkBtn.addEventListener('click', () => {
        const originalText = modalOkBtn.innerHTML;
        modalOkBtn.disabled = true;
        modalOkBtn.innerHTML = '<span class="loading-spinner"></span>';

        const delay = Math.random() * 4000 + 3000; // 3-7 seconds
        setTimeout(() => {
          modalOkBtn.disabled = false;
          modalOkBtn.innerHTML = originalText;

          // Hide modal first
          modal.classList.remove('visible');
          modal.style.display = 'none';
          // Then redirect
          window.location.href = '/App/login.php';
        }, delay);
      });

      // prevent accidental submit
      form.addEventListener('submit', (e) => {
        e.preventDefault();
      });
    })();
</script>
</body>
</html>
