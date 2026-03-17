const selectCategory = () => {
    const elemCategoryName = document.getElementById("id_categories_name");
    const elemCategoryId = document.getElementById("categories_id");
    const categoryId = parseInt(elemCategoryName.value);
    const arrCategories = JSON.parse(elemCategoryId.value);
    if (!arrCategories.includes(categoryId)){
        arrCategories.unshift(categoryId);
        elemCategoryId.value = JSON.stringify(arrCategories);
        const newDiv = document.createElement('div');
        newDiv.innerHTML = elemCategoryName.options[elemCategoryName.selectedIndex].text;
        newDiv.classList.add("category-product");
        newDiv.onclick = () => {window.deleteCategory(categoryId)};
        newDiv.id = "category-product-" + categoryId;
        document.getElementById("container-category-product").appendChild(newDiv);
    }
}

const deleteCategory = (categoryId) => {
    const elemCategoryId = document.getElementById("categories_id");
    let arrCategories = JSON.parse(elemCategoryId.value);
    arrCategories = arrCategories.filter((n) => {return n != categoryId});
    document.getElementById("categories_id").value = JSON.stringify(arrCategories);
    document.getElementById("category-product-" + categoryId).remove();
}
const selectCategoryInNewProduct = () => {
    let arrCategories = [];
    const elemCategoryName = document.getElementById("id_categories_name");
    const elemCategoryId = document.getElementById("categories_id");
    const categoryId = parseInt(elemCategoryName.value);
    const valueElemCategories = elemCategoryId.value;
    if(valueElemCategories){
        arrCategories = JSON.parse(elemCategoryId.value);
    }
    if (!arrCategories.includes(categoryId)){
        arrCategories.unshift(categoryId);
        elemCategoryId.value = JSON.stringify(arrCategories);
        const newDiv = document.createElement('div');
        newDiv.innerHTML = elemCategoryName.options[elemCategoryName.selectedIndex].text;
        newDiv.classList.add("category-product");
        newDiv.onclick = () => {window.deleteCategory(categoryId)};
        newDiv.id = "category-product-" + categoryId;
        document.getElementById("container-category-product").appendChild(newDiv);
    }
}

window.selectCategory = selectCategory;
window.deleteCategory = deleteCategory;
window.selectCategoryInNewProduct = selectCategoryInNewProduct;
