const idsOfSelectedImages = [];
const imagesCheckboxes = document.querySelectorAll('.selectedImage');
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

const deleteSelectedImagesBtn = document.querySelector('#deleteSelectedImagesBtn');
deleteSelectedImagesBtn.onclick = () => {
    url.searchParams.set('imagesToDelete', idsOfSelectedImages.join('|'));
    history.pushState({}, '', url);
    window.location.reload();
}

const binBtn = document.querySelector('#bin-btn');
if (binBtn) {
    binBtn.onclick = () => {
        url.searchParams.set('deleteAll', '1');
        history.pushState({}, '', url);
        window.location.reload();
    }
}

let defaultQuantites = {};
let currentQuantities = {};
const selectedImagesContainer = document.querySelector('#selectedImagesContainer');
const selectedImages = selectedImagesContainer.getElementsByTagName('div');
Array.from(selectedImages).forEach(img => {
    const {id} = img.querySelector('.selectedImage');
    const numberField = img.querySelector('input[type=number]');
    numberField.onchange = (e) => {
        currentQuantities[id] = Number(e.target.value);
    }

    defaultQuantites[id] = Number(numberField.value);
});
currentQuantities = {...defaultQuantites};

const saveChanges = document.querySelector('#saveChanges');
saveChanges.onclick = () => {

    let changes = 0;

    for (const key of Object.keys(currentQuantities)) {
        if (currentQuantities[key] != defaultQuantites[key]) {
            url.searchParams.set(`qc_${key}`, currentQuantities[key]);
            changes++;
        }
    }

    if (changes) {
        history.pushState({}, '', url);
        window.location.reload();
    }
}
