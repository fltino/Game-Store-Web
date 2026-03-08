document.addEventListener('DOMContentLoaded', function () {
    // Add event listener to all the verify buttons
    const verifyButtons = document.querySelectorAll('.btn-verify');

    verifyButtons.forEach(button => {
        button.addEventListener('click', function (e) {
            e.preventDefault(); // Prevent form submission immediately

            // Show confirmation dialog
            const transactionId = this.getAttribute('data-transaction-id'); // Get transaction id from button data attribute
            const userConfirmed = confirm(`Anda yakin verifikasi ID Transaksi : ${transactionId}?`);

            if (userConfirmed) {
                // If the user confirms, submit the form
                this.closest('form').submit(); // Submit the form associated with the button
            }
        });
    });
});
