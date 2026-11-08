const lightbox = document.getElementById('lightbox');
const lightboxImage = document.getElementById('lightbox-img');

document.querySelectorAll('[data-lightbox-trigger]').forEach((image) => {
    image.addEventListener('click', () => {
        lightboxImage.src = image.src;
        lightbox.classList.add('active');
    });
});

lightbox?.addEventListener('click', (event) => {
    if (event.target === lightbox) {
        lightbox.classList.remove('active');
        lightboxImage.removeAttribute('src');
    }
});

document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape' && lightbox) {
        lightbox.classList.remove('active');
        lightboxImage.removeAttribute('src');
    }
});
