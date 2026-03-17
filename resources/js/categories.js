const categoryViewForm = (categoryId, isEdit = true) => {
    const baseContainer = document.getElementById(`id_base_container_${categoryId}`);
    const editContainer = document.getElementById(`id_edit_container_${categoryId}`);

    if (isEdit) {
        baseContainer.style.display = 'none';
        editContainer.style.display = 'flex';
    } else {
        editContainer.style.display = 'none';
        baseContainer.style.display = 'flex';
    }
}

window.categoryViewForm = categoryViewForm;
