document.addEventListener('DOMContentLoaded', () => {
    // Cari wrapper profil di halaman
    const profileWrapper = document.querySelector('.user-profile-wrapper');

    // Jika tidak ada wrapper (misal di halaman guest), hentikan script
    if (!profileWrapper) {
        return;
    }

    const profileButton = profileWrapper.querySelector('.user-profile-button');
    const profileDropdown = profileWrapper.querySelector('.profile-dropdown');

    if (profileButton && profileDropdown) {
        // Tampilkan/sembunyikan dropdown saat tombol diklik
        profileButton.addEventListener('click', (event) => {
            // Menghentikan event agar tidak langsung ditangkap oleh window
            event.stopPropagation(); 
            
            // Toggle class 'active' pada dropdown dan tombol (untuk animasi panah)
            profileDropdown.classList.toggle('active');
            profileButton.classList.toggle('active');
        });

        // Sembunyikan dropdown saat pengguna mengklik di luar area dropdown
        window.addEventListener('click', (event) => {
            // Cek apakah dropdown sedang aktif dan klik terjadi di luar wrapper
            if (profileDropdown.classList.contains('active') && !profileWrapper.contains(event.target)) {
                profileDropdown.classList.remove('active');
                profileButton.classList.remove('active');
            }
        });
    }
});
