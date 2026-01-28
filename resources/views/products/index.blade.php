<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Product CRUD - AJAX</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body 
        {
            background: #f4f6f9;
        }
        .card 
        {
            border-radius: 12px;
        }
        table img 
        {
            border-radius: 6px;
            transition: 0.2s;
        }
        table img:hover 
        {
            transform: scale(1.15);
        }
        .dataTables_wrapper .dataTables_filter input 
        {
            border-radius: 6px;
        }
    </style>
</head>
<body>

<div class="container py-5">

    <h3 class="text-center mb-4 fw-bold">
        <i class="bi bi-cart-check"></i> Product Management
    </h3>

    <div class="card shadow-sm mb-4">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">
                <i class="bi bi-box-seam"></i> Add / Edit Product
            </h5>
        </div>

        <div class="card-body">
            <form id="productForm" enctype="multipart/form-data">
                @csrf
                <input type="hidden" id="product_id">

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Product Name</label>
                        <input type="text" name="product_name" class="form-control" placeholder="Enter product name" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Product Price</label>
                        <input type="number" name="product_price" class="form-control" placeholder="Enter price" required>
                    </div>

                    <div class="col-12">
                        <label class="form-label fw-semibold">Description</label>
                        <textarea name="product_description" class="form-control" rows="3"
                                  placeholder="Product description"></textarea>
                    </div>

                    <div class="col-12">
                        <label class="form-label fw-semibold">Product Images</label>
                        <input type="file" name="product_image[]" class="form-control" multiple>
                        <small class="text-muted">You can upload multiple images</small>
                    </div>
                </div>

                <div class="mt-4">
                    <button class="btn btn-success px-4">
                        <i class="bi bi-save"></i> Save Product
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- TABLE CARD -->
    <div class="card shadow-sm">
        <div class="card-header bg-dark text-white">
            <h5 class="mb-0">
                <i class="bi bi-table"></i> Product List
            </h5>
        </div>

        <div class="card-body">
            <table class="table table-bordered table-hover align-middle text-center" id="productTable">
                <thead class="table-light">
                <tr>
                    <th>Name</th>
                    <th>Price</th>
                    <th>Discription</th>
                    <th>Images</th>
                    <th width="140">Action</th>
                </tr>
                </thead>
            </table>
        </div>
    </div>

</div>

<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>

<script>
$(document).ready(function () 
{

    let table = $('#productTable').DataTable({
        ajax: '/products/fetch',
        columns: [
            { data: 'product_name' },
            { data: 'product_price' },
               {
        data: 'product_description',
        render: function (data) {
            if (!data) return '-';
            return data.length > 50
                ? data.substr(0, 50) + '...'
                : data;
        }
    },
            {
                data: 'product_image',
                render: function (data) {
                    let img = '';
                    if (data) {
                        data.forEach(i => {
                            img += `<img src="/uploads/${i}" width="45" class="me-1 mb-1">`;
                        });
                    }
                    return img;
                }
            },
            {
                data: 'id',
                render: function (id) {
                    return `
                        <button class="btn btn-sm btn-warning me-1" onclick="editProduct(${id})">
                            <i class="bi bi-pencil"></i>
                        </button>
                        <button class="btn btn-sm btn-danger" onclick="deleteProduct(${id})">
                            <i class="bi bi-trash"></i>
                        </button>
                    `;
                }
            }
        ]
    });

    $('#productForm').submit(function (e) 
    {
        e.preventDefault();

        let id = $('#product_id').val();
        let url = id ? `/products/update/${id}` : `/products/store`;

        $.ajax({
            url: url,
            type: 'POST',
            data: new FormData(this),
            processData: false,
            contentType: false,
            success: function () {
                $('#productForm')[0].reset();
                $('#product_id').val('');
                table.ajax.reload();
            }
        });
    });

});

function editProduct(id) {
    $.get('/products/edit/' + id, function (data) {
        $('#product_id').val(data.id);
        $('[name=product_name]').val(data.product_name);
        $('[name=product_price]').val(data.product_price);
        $('[name=product_description]').val(data.product_description);
        window.scrollTo({ top: 0, behavior: 'smooth' });
    });
}

function deleteProduct(id) {
    if (confirm('Are you sure you want to delete this product?')) {
        $.ajax({
            url: '/products/delete/' + id,
            type: 'DELETE',
            data: { _token: '{{ csrf_token() }}' },
            success: function () {
                $('#productTable').DataTable().ajax.reload();
            }
        });
    }
}
</script>

</body>
</html>