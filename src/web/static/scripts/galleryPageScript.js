const saveSelectedBtn = document.querySelector('#save-selected-btn');
if (saveSelectedBtn) {
    saveSelectedBtn.onclick = () => {
        const images = document.querySelectorAll('.selectedImage');
        const selectedImages = Array.from(images).filter(img => img.checked);
        const ids = [];
        selectedImages.forEach(img => {
            ids.push(img.id.trim());
        })
        if (ids.length) {
            url.searchParams.set('selectedImages', ids.join('|'));
            history.pushState({}, '', url);
            window.location.reload();
        }
    }
}