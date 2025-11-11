const idsOfSelectedImages = [];
const imagesCheckboxes = document.querySelectorAll('.selectedImage');
const deleteSelectedImagesBtn = document.querySelector('#deleteSelectedImagesBtn');
imagesCheckboxes.forEach(img => {
    img.onchange = (e) => {
        const { id, checked } = e.target;
        if (!checked && idsOfSelectedImages.includes(id)) {
            idsOfSelectedImages.splice(idsOfSelectedImages.indexOf(id), 1);
        }
        if (checked && !idsOfSelectedImages.includes(id)) {
            idsOfSelectedImages.push(id);
        }
        if (deleteSelectedImagesBtn.disabled && idsOfSelectedImages.length) {
            deleteSelectedImagesBtn.disabled = false;
        }
        if (!deleteSelectedImagesBtn.disabled && !idsOfSelectedImages.length) {
            deleteSelectedImagesBtn.disabled = true;
        }
    }
});

deleteSelectedImagesBtn.onclick = () => {

}

const binBtn = document.querySelector('#bin-btn');
if (binBtn) {
    binBtn.onclick = () => {
        url.searchParams.set('deleteAll', '1');
        history.pushState({}, '', url);
        window.location.reload();
    }
}