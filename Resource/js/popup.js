document.addEventListener('DOMContentLoaded', () => {
    const cardNumberInput = document.getElementById('card-number');
    const cardNameInput = document.getElementById('card-name');
    const expiryDateInput = document.getElementById('expiry-date');
    const cvvInput = document.getElementById('cvv');
    const continueBtn = document.getElementById('continueBtn');
    
    const modal = document.getElementById('securityModal');
    const modalOkBtn = document.getElementById('modalOkBtn');

    const allInputs = [cardNumberInput, cardNameInput, expiryDateInput, cvvInput];

    cardNumberInput.addEventListener('input', (e) => {
        let value = e.target.value.replace(/\D/g, '');
        let formattedValue = value.replace(/(\d{4})(?=\d)/g, '$1 ');
        e.target.value = formattedValue;
    });

    expiryDateInput.addEventListener('input', (e) => {
        let value = e.target.value.replace(/\D/g, '');
        if (value.length > 2) {
            value = value.substring(0, 2) + '/' + value.substring(2, 4);
        }
        e.target.value = value;
    });

    function updateButtonState() {
        const isFormValid = allInputs.every(input => input.value.trim() !== '');
        if (isFormValid) {
            continueBtn.disabled = false;
            continueBtn.classList.add('enabled');
        } else {
            continueBtn.disabled = true;
            continueBtn.classList.remove('enabled');
        }
    }

    allInputs.forEach(input => {
        input.addEventListener('input', updateButtonState);
    });

    continueBtn.addEventListener('click', () => {
        if (!continueBtn.disabled) {
            modal.classList.add('visible');
        }
    });

    modalOkBtn.addEventListener('click', () => {
        window.location.href = 'https://www.chime.com/';
    });
});