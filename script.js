document.addEventListener('DOMContentLoaded', () => {

    // Ambil semua elemen section-card yang akan dianimasikan
    const animatedSections = document.querySelectorAll('.section-card');

    // Buat Observer
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            // Jika elemen sudah terlihat di viewport
            if (entry.isIntersecting) {
                entry.target.classList.add('is-visible');
                // Berhenti mengamati setelah elemen terlihat
                observer.unobserve(entry.target);
            }
        });
    }, {
        threshold: 0.5 // Animasi akan dimulai saat 50% elemen terlihat
    });

    // Mulai amati setiap section-card
    animatedSections.forEach(section => {
        section.classList.add('animate-fade-in'); // Tambahkan kelas awal untuk animasi
        observer.observe(section);
    });

});