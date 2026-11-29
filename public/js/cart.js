const cartForm = document.getElementById("cart-form");
const checkAll = document.getElementById("check-all");
const clearCartForm = document.getElementById("clear-cart-form");

function submitCartSelection() {
    if (cartForm) {
        cartForm.requestSubmit();
    }
}

function handleSelectAllChange() {
    document.querySelectorAll(".item-check").forEach((checkbox) => {
        checkbox.checked = checkAll.checked;
    });
    submitCartSelection();
}

function confirmItemRemoval(event) {
    if (!window.confirm("Yakin ingin menghapus produk ini?")) {
        event.preventDefault();
    }
}

function confirmCartClear(event) {
    if (!window.confirm("Kosongkan seluruh keranjang?")) {
        event.preventDefault();
    }
}

document.querySelectorAll(".item-check").forEach((checkbox) => {
    checkbox.addEventListener("change", submitCartSelection);
});

document.querySelectorAll(".btn-delete").forEach((button) => {
    button.addEventListener("click", confirmItemRemoval);
});

if (checkAll) {
    checkAll.addEventListener("change", handleSelectAllChange);
}

if (clearCartForm) {
    clearCartForm.addEventListener("submit", confirmCartClear);
}