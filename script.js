const menuToggle = document.querySelector('.menu-toggle');
const navLink = document.querySelector('.nav-links');

menuToggle.addEventListener('click', () =>{
    navLink.classList.toggle('active');
});
console.log("Script jalan");

// Animasi foto kepala sekolah saat diklik
const fotoKepsek = document.querySelector('.kepsek-foto img');
const kotakKepsek = document.querySelector('.kepsek-foto');

fotoKepsek.addEventListener('click', function () {
    fotoKepsek.classList.toggle('aktif');
    kotakKepsek.classList.toggle('aktif');
});