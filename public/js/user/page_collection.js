// Collection Detail — Accessible Zoom Modal
document.addEventListener('DOMContentLoaded', function() {
    const mainImage = document.getElementById('mainImage');
    const zoomButton = document.querySelector('.zoom-button');
    const zoomModal = document.getElementById('zoomModal');
    const zoomedImg = document.getElementById('zoomedImg');
    const closeZoom = document.getElementById('closeZoom');

    if (!mainImage || !zoomButton || !zoomModal || !zoomedImg || !closeZoom) return;

    function openZoom() {
        zoomedImg.src = mainImage.src;
        zoomModal.style.display = 'flex';
        document.body.style.overflow = 'hidden';
        closeZoom.focus();
    }

    function hideZoom() {
        zoomModal.style.display = 'none';
        zoomedImg.removeAttribute('src');
        document.body.style.overflow = '';
        zoomButton.focus();
    }

    zoomButton.addEventListener('click', openZoom);
    closeZoom.addEventListener('click', hideZoom);

    zoomModal.addEventListener('click', function(e) {
        if (e.target === zoomModal) {
            hideZoom();
        }
    });

    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && zoomModal.style.display === 'flex') {
            hideZoom();
        }
    });
});
