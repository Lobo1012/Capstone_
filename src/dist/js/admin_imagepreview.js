function setupPreview(e, t) {
    const n = document.getElementById(t);
    e.addEventListener("change", () => {
        n.innerHTML = "";
        for (const t of e.files) {
            const e = new FileReader();
            (e.onload = (e) => {
                const t = new Image();
                (t.src = e.target.result), t.classList.add("preview-image"), n.appendChild(t);
            }),
                e.readAsDataURL(t);
        }
    });
}
const adminInput = document.getElementById("admin-photo"),
    input1 = document.getElementById("main-photo"),
    input2 = document.getElementById("photo-1"),
    input3 = document.getElementById("photo-2"),
    input4 = document.getElementById("photo-3"),
    editInput1 = document.getElementById("edit-main-photo"),
    editInput2 = document.getElementById("edit-photo-1"),
    editInput3 = document.getElementById("edit-photo-2"),
    editInput4 = document.getElementById("edit-photo-3");
setupPreview(adminInput, "preview-container-admin"),
    setupPreview(input1, "preview-container-1"),
    setupPreview(input2, "preview-container-2"),
    setupPreview(input3, "preview-container-3"),
    setupPreview(input4, "preview-container-4"),
    setupPreview(editInput1, "edit-preview-container-1"),
    setupPreview(editInput2, "edit-preview-container-2"),
    setupPreview(editInput3, "edit-preview-container-3"),
    setupPreview(editInput4, "edit-preview-container-4");
