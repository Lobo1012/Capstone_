const input1 = document.getElementById('main-photo');
const input2 = document.getElementById('photo-1');
const input3 = document.getElementById('photo-2');
const input4 = document.getElementById('photo-3');
const editInput1 = document.getElementById('edit-main-photo');
const editInput2 = document.getElementById('edit-photo-1');
const editInput3= document.getElementById('edit-photo-2');
const editInput4 = document.getElementById('edit-photo-3');

function setupPreview(input, previewContainerId) {
    const previewContainer = document.getElementById(previewContainerId);

    input.addEventListener('change', () => {
        previewContainer.innerHTML = '';

        for (const file of input.files) {
            const reader = new FileReader();
            reader.onload = (e) => {
                const image = new Image();
                image.src = e.target.result;
                image.classList.add('preview-image');
                previewContainer.appendChild(image);
            };
            reader.readAsDataURL(file);
        }
    });
}

setupPreview(input1, 'preview-container-1');
setupPreview(input2, 'preview-container-2');
setupPreview(input3, 'preview-container-3');
setupPreview(input4, 'preview-container-4');
setupPreview(editInput1, 'edit-preview-container-1');
setupPreview(editInput2, 'edit-preview-container-2');
setupPreview(editInput3, 'edit-preview-container-3');
setupPreview(editInput4, 'edit-preview-container-4');
