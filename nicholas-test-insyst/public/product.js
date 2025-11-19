$(document).ready(function () {
    // Init DataTables
    $('#productTable').DataTable();

    // Handle Dummy Save
    $('#saveProduct').click(function () {
        const name = $('#productName').val();
        const price = $('#productPrice').val();
        const stock = $('#productStock').val();

        if (!name || !price || !stock) {
            alert("Semua field wajib diisi!");
            return;
        }

        alert("Produk berhasil ditambahkan (dummy only)");

        // reset form
        $('#productForm')[0].reset();

        // close modal
        const modal = bootstrap.Modal.getInstance(document.getElementById('addProductModal'));
        modal.hide();
    });
});
