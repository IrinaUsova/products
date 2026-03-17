function getProductModal(body){
    const modalContentContainer = document.getElementById('id-product-modal-content-container');
    modalContentContainer.innerHTML = body;
    const buttonClose = modalContentContainer.getElementsByClassName('btn-close')[0];
    modalContentContainer.onclick = (event) => {
        event.stopPropagation();
    };
    buttonClose.onclick = () => {
        modalContentContainer.innerHTML = 'Загрузка....';
    };
    modalContentContainer.parentElement.onclick = () => {
        modalContentContainer.innerHTML = 'Загрузка....';
    };
}
const renderContentProductModal = (productId) => {
    fetch(`/products/${productId}`, {
        method: 'GET',
        credentials: 'same-origin',
    })
        .then(async (response) => {
            const body = await response.text();
            getProductModal(body);
        });
}

const renderNewProductModal = (productId) => {

    fetch(`/products/${productId}/new`, {
        method: 'GET',
        credentials: 'same-origin',
    })
        .then(async (response) => {
            const body = await response.text();
            getProductModal(body);
        });
}
window.renderNewProductModal = renderNewProductModal;
window.renderContentProductModal = renderContentProductModal;
