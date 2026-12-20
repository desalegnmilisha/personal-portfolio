const projectForm = document.querySelector(".project-form");
const imageInput = document.getElementById("image");
const previewContainer = document.getElementById("image-preview-container");
const previewImage = document.getElementById("image-preview");
const previewName = document.getElementById("image-preview-name");
const clearFormButton = document.getElementById("clear-project-form");

let previewObjectUrl = null;

imageInput.addEventListener("change", () => {
    const file = imageInput.files[0];

    if (previewObjectUrl) {
        URL.revokeObjectURL(previewObjectUrl);
        previewObjectUrl = null;
    }

    if (!file) {
        previewContainer.hidden = true;
        previewImage.removeAttribute("src");
        previewName.textContent = "";
        return;
    }

    previewObjectUrl = URL.createObjectURL(file);
    previewImage.src = previewObjectUrl;
    previewName.textContent = file.name + (file.size > 5 * 1024 * 1024
        ? " — over the 5 MB limit"
        : "");
    previewContainer.hidden = false;
});

clearFormButton.addEventListener("click", () => {
    projectForm.querySelectorAll("input:not([type='hidden']), textarea").forEach((field) => {
        field.value = "";
    });

    document.querySelectorAll(".form-message--error").forEach((message) => {
        message.remove();
    });

    if (previewObjectUrl) {
        URL.revokeObjectURL(previewObjectUrl);
        previewObjectUrl = null;
    }

    previewContainer.hidden = true;
    previewImage.removeAttribute("src");
    previewName.textContent = "";
});
