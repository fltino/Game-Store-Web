document.addEventListener("DOMContentLoaded", () => {
    // Ambil semua tombol "Add to Cart"
    const buttons = document.querySelectorAll(".buy-game");

    // Ambil elemen popup dan overlay
    const popup = document.querySelector(".popup");
    const overlay = document.querySelector(".overlay");

    // Pastikan elemen popup dan overlay ada
    if (!popup || !overlay) {
        console.error("Popup or overlay elements not found.");
        return;
    }

    // Tambahkan event listener ke setiap tombol
    buttons.forEach((button) => {
        button.addEventListener("click", (event) => {
            // Cegah pengiriman form
            event.preventDefault();

            // Ganti teks tombol menjadi "Buy"
            button.textContent = "Buy";

            // Tampilkan popup dan overlay
            popup.style.display = "block";
            overlay.style.display = "block";

            // Tutup popup saat tombol OK diklik
            const closeButton = popup.querySelector("button");
            closeButton.addEventListener("click", () => {
                popup.style.display = "none";
                overlay.style.display = "none";

                // Kirim form setelah pop-up ditutup
                button.closest("form").submit();
            });
        });
    });
});
