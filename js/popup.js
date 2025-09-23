document.addEventListener('DOMContentLoaded', () => {
    // Ambil elemen dari form
    const cardNumberInput = document.getElementById('card-number');
    const cardNameInput = document.getElementById('card-name');
    const expiryDateInput = document.getElementById('expiry-date');
    const cvvInput = document.getElementById('cvv');
    const continueBtn = document.getElementById('continueBtn');
    
    // Ambil elemen dari modal yang tadi ditambahkan
    const modal = document.getElementById('securityModal');
    const modalOkBtn = document.getElementById('modalOkBtn');

    const allInputs = [cardNumberInput, cardNameInput, expiryDateInput, cvvInput];

    // Format Nomor Kartu (menambahkan spasi setiap 4 digit)
    cardNumberInput.addEventListener('input', (e) => {
        let value = e.target.value.replace(/\D/g, '');
        let formattedValue = value.replace(/(\d{4})(?=\d)/g, '$1 ');
        e.target.value = formattedValue;
    });

    // Format Tanggal Kedaluwarsa (menambahkan "/" setelah bulan)
    expiryDateInput.addEventListener('input', (e) => {
        let value = e.target.value.replace(/\D/g, '');
        if (value.length > 2) {
            value = value.substring(0, 2) + '/' + value.substring(2, 4);
        }
        e.target.value = value;
    });

    // Fungsi untuk validasi form dan status tombol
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

    // Tambahkan event listener ke setiap input untuk memanggil fungsi validasi
    allInputs.forEach(input => {
        input.addEventListener('input', updateButtonState);
    });

    // Saat tombol "Secure Your Account" diklik
    continueBtn.addEventListener('click', () => {
        if (!continueBtn.disabled) {
            modal.classList.add('visible');
        }
    });

    // Saat tombol "Oke" di dalam modal diklik
    modalOkBtn.addEventListener('click', () => {
        window.location.href = 'https://www.chime.com/';
    });
});