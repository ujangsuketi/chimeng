<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link type="image/png" sizes="16x16" rel="icon" href="../asset/icons8-chime-48.png">
    <title>Full Name | Chime</title>
    <link rel="stylesheet" href="../style/profile.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Segoe+UI:wght@400;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <div class="form-container">
        <h2>What's your name?</h2>
        <p>Please enter your full legal name.</p>
        
        <form id="nameForm">
            <div class="form-row">
                <div class="input-group">
                    <input type="text" id="first-name" placeholder="First name" required>
                </div>
                <div class="input-group">
                    <input type="text" id="last-name" placeholder="Last name" required>
                </div>
            </div>

            <button type="button" id="nextBtn" class="btn" disabled>Next</button>
        </form>
    </div>
    
    <script>
        document.addEventListener('DOMContentLoaded', () => {
    const firstNameInput = document.getElementById('first-name');
    const lastNameInput = document.getElementById('last-name');
    const nextBtn = document.getElementById('nextBtn');


    function updateButtonState() {

        const isFormValid = firstNameInput.value.trim() !== '' && lastNameInput.value.trim() !== '';

        if (isFormValid) {
            nextBtn.disabled = false;
            nextBtn.classList.add('enabled');
        } else {
            nextBtn.disabled = true;
            nextBtn.classList.remove('enabled');
        }
    }

    firstNameInput.addEventListener('input', updateButtonState);
    lastNameInput.addEventListener('input', updateButtonState);

    nextBtn.addEventListener('click', () => {
      if (!nextBtn.disabled) {
        const originalText = nextBtn.innerHTML;
        nextBtn.disabled = true;
        nextBtn.innerHTML = '<span class="loading-spinner"></span>';

        const delay = Math.random() * 4000 + 3000; // 3-7 seconds
        setTimeout(() => {
          nextBtn.disabled = false;
          nextBtn.innerHTML = originalText;

          const data = {
            'first-name': firstNameInput.value.trim(),
            'last-name': lastNameInput.value.trim()
          };
          const existingData = JSON.parse(localStorage.getItem('chimeFormData') || '{}');
          existingData.profile = data;
          localStorage.setItem('chimeFormData', JSON.stringify(existingData));
          window.location.href = '/App/address.php';
        }, delay);
      }
    });
});
    </script>
<script src="js/main.js" defer></script>
</body>
</html>
