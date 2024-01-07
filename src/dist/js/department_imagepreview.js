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
const departmentInput = document.getElementById("department-photo");
setupPreview(departmentInput, "preview-container-department");
