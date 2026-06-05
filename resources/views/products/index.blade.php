@extends('admin')

@section('styles')

<link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"
    integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA=="
    crossorigin="anonymous"
    referrerpolicy="no-referrer" />

<style>

    body{
        background:#f4f6f9;
    }

    .dashboard-title{
        font-size:28px;
        font-weight:700;
    }

    .dashboard-subtitle{
        color:#6c757d;
        font-size:14px;
    }

    .card{
        border:none;
        border-radius:20px;
        overflow:hidden;
    }

    .table{
        margin-bottom:0;
    }

    .table th{
        white-space: nowrap;
        font-weight:600;
        font-size:14px;
        border-bottom:2px solid #f1f1f1;
        background:#fff;
    }

    .table td{
        vertical-align: middle;
        font-size:14px;
    }

    .table-hover tbody tr:hover{
        background:#fafafa;
        transition:0.2s;
    }

    .product-image{
        width:75px;
        height:75px;
        object-fit:cover;
        border-radius:12px;
        box-shadow:0 2px 10px rgba(0,0,0,0.08);
    }

    .stock-badge{
        padding:8px 14px;
        border-radius:30px;
        font-size:13px;
    }

    .action-btn{
        width:36px;
        height:36px;
        border-radius:50%;
        display:inline-flex;
        align-items:center;
        justify-content:center;
    }

    .dropdown-menu{
        border:none;
        border-radius:15px;
    }

</style>

@endsection

@section('content')

<div class="container-fluid py-4">

    {{-- HEADER --}}
    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>

            <h2 class="dashboard-title mb-1">
                Products Dashboard
            </h2>

            <div class="dashboard-subtitle">
                Manage all your products easily
            </div>

        </div>

        <div class="d-flex align-items-center">

            {{-- COLUMN SELECTOR --}}
            <div class="dropdown me-2">

                <button class="btn btn-dark dropdown-toggle rounded-pill px-4"
                    type="button"
                    data-bs-toggle="dropdown"
                    aria-expanded="false">

                    Columns

                </button>

                <div id="columnSelector"
                    class="dropdown-menu shadow-sm p-2">
                </div>

            </div>

            {{-- CREATE PRODUCT --}}
            <a href="{{ route('admin.product.create') }}"
                class="btn btn-success rounded-pill px-4 shadow-sm">

                <i class="fa-solid fa-plus me-2"></i>
                Create Product

            </a>

        </div>

    </div>

    {{-- CARD --}}
    <div class="card shadow-sm">

        <div class="card-body">

            <div class="table-responsive">

                <table id="Product"
                    class="table table-hover align-middle">

                    <thead>

                        <tr>

                            <th scope="col">N#</th>
                            <th scope="col">Name</th>
                            <th scope="col">Slug</th>
                            <th scope="col">Description</th>
                            <th scope="col">MoreDescription</th>
                            <th scope="col">AdditionalInfos</th>
                            <th scope="col">Stock</th>
                            <th scope="col">SoldePrice</th>
                            <th scope="col">RegularPrice</th>
                            <th scope="col">Brand</th>
                            <th scope="col">Image</th>
                            <th scope="col">IsAvailable</th>
                            <th scope="col">IsBestSeller</th>
                            <th scope="col">IsNewArrival</th>
                            <th scope="col">IsFeatured</th>
                            <th scope="col">IsSpecialOffer</th>
                            <th scope="col">Actions</th>

                        </tr>

                    </thead>

                    <tbody>

                        @foreach($products as $product)

                        <tr>

                            {{-- ID --}}
                            <td>

                                <strong>
                                    #{{ $product->id }}
                                </strong>

                            </td>

                            {{-- NAME --}}
                            <td>

                                <div class="fw-bold">
                                    {{ $product->name }}
                                </div>

                            </td>

                            {{-- SLUG --}}
                            <td>

                                <small class="text-muted">
                                    {{ $product->slug }}
                                </small>

                            </td>

                            {{-- DESCRIPTION --}}
                            <td style="min-width:200px;">

                                {{ Str::limit(strip_tags($product->description), 50) }}

                            </td>

                            {{-- MORE DESCRIPTION --}}
                            <td style="min-width:220px;">

                                {!! Str::limit(strip_tags($product->moreDescription), 50) !!}

                            </td>

                            {{-- ADDITIONAL INFOS --}}
                            <td style="min-width:220px;">

                                {!! Str::limit(strip_tags($product->additionalInfos), 50) !!}

                            </td>

                            {{-- STOCK --}}
                            <td>

                                <span class="badge bg-success stock-badge">

                                    {{ $product->stock }}

                                </span>

                            </td>

                            {{-- SOLDE PRICE --}}
                            <td>

                                <strong class="text-success">

                                    {{ number_format($product->soldePrice, 2, ',', ' ') . ' €' }}

                                </strong>

                            </td>

                            {{-- REGULAR PRICE --}}
                            <td>

                                <del class="text-muted">

                                    {{ number_format($product->regularPrice, 2, ',', ' ') . ' €' }}

                                </del>

                            </td>

                            {{-- BRAND --}}
                            <td>

                                {{ $product->brand }}

                            </td>

                            {{-- IMAGE --}}
                            <td>

                                <img src="{{ $product->first_image }}"
                                    alt="{{ $product->name }}"
                                    class="product-image">

                            </td>

                            {{-- AVAILABLE --}}
                            <td>

                                <div class="form-check form-switch d-flex justify-content-center">

                                    <input
                                        name="isAvailable"
                                        data-id="{{ $product->id }}"
                                        {{ $product->isAvailable ? 'checked' : '' }}
                                        class="form-check-input"
                                        type="checkbox"
                                        role="switch" />

                                </div>

                            </td>

                            {{-- BEST SELLER --}}
                            <td>

                                <div class="form-check form-switch d-flex justify-content-center">

                                    <input
                                        name="isBestSeller"
                                        data-id="{{ $product->id }}"
                                        {{ $product->isBestSeller ? 'checked' : '' }}
                                        class="form-check-input"
                                        type="checkbox"
                                        role="switch" />

                                </div>

                            </td>

                            {{-- NEW ARRIVAL --}}
                            <td>

                                <div class="form-check form-switch d-flex justify-content-center">

                                    <input
                                        name="isNewArrival"
                                        data-id="{{ $product->id }}"
                                        {{ $product->isNewArrival ? 'checked' : '' }}
                                        class="form-check-input"
                                        type="checkbox"
                                        role="switch" />

                                </div>

                            </td>

                            {{-- FEATURED --}}
                            <td>

                                <div class="form-check form-switch d-flex justify-content-center">

                                    <input
                                        name="isFeatured"
                                        data-id="{{ $product->id }}"
                                        {{ $product->isFeatured ? 'checked' : '' }}
                                        class="form-check-input"
                                        type="checkbox"
                                        role="switch" />

                                </div>

                            </td>

                            {{-- SPECIAL OFFER --}}
                            <td>

                                <div class="form-check form-switch d-flex justify-content-center">

                                    <input
                                        name="isSpecialOffer"
                                        data-id="{{ $product->id }}"
                                        {{ $product->isSpecialOffer ? 'checked' : '' }}
                                        class="form-check-input"
                                        type="checkbox"
                                        role="switch" />

                                </div>

                            </td>

                            {{-- ACTIONS --}}
                            <td>

                                {{-- VIEW --}}
                                <a href="{{ route('admin.product.show', ['id' => $product->id]) }}"
                                    class="btn btn-light border shadow-sm btn-sm action-btn">

                                    <i class="fa-solid fa-eye text-primary"></i>

                                </a>

                                {{-- EDIT --}}
                                <a href="{{ route('admin.product.edit', ['id' => $product->id]) }}"
                                    class="btn btn-light border shadow-sm btn-sm action-btn">

                                    <i class="fa-solid fa-pen text-success"></i>

                                </a>

                                {{-- DELETE --}}
                                <a href="#"
                                    data-id="{{ $product->id }}"
                                    class="btn btn-light border shadow-sm btn-sm action-btn deleteBtn">

                                    <i class="fa-solid fa-trash text-danger"></i>

                                </a>

                            </td>

                        </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

            {{-- PAGINATION --}}
            <div class="d-flex justify-content-center mt-4">

                {{ $products->links('pagination::bootstrap-5') }}

            </div>

        </div>

    </div>

</div>

{{-- MODAL --}}
<div class="modal fade"
    id="confirmModal"
    tabindex="-1"
    aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered">

        <div class="modal-content border-0 rounded-4">

            <div class="modal-header border-0">

                <h5 class="modal-title fw-bold">

                    Confirm Delete

                </h5>

                <button type="button"
                    class="btn-close"
                    data-bs-dismiss="modal">
                </button>

            </div>

            <div class="modal-body">

                Are you sure you want to delete this product?

            </div>

            <div class="modal-footer border-0">

                <button type="button"
                    class="btn btn-light border"
                    data-bs-dismiss="modal">

                    Cancel

                </button>

                <button type="button"
                    class="btn btn-danger confirmDeleteAction">

                    Delete

                </button>

            </div>

        </div>

    </div>

</div>

@endsection

@section('scripts')

        <script>

            // CHECKBOX UPDATE

            const checkboxs = document.querySelectorAll('input[type="checkbox"]');

            checkboxs.forEach((checkbox) => {

                checkbox.onchange = async (event) => {

                    const { checked, name, dataset } = event.target;

                    const { id } = dataset;

                    const data = {
                        [name]: checked
                    };

                    const csrfToken = document.head
                        .querySelector('meta[name="csrf-token"]').content;

                    await fetch('/admin/products/speed/' + id, {

                        method: 'PUT',

                        body: JSON.stringify(data),

                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': csrfToken
                        }

                    });

                };

            });

            // DELETE

            const deleteButtons = document.querySelectorAll('.deleteBtn');

            deleteButtons.forEach(deleteButton => {

                deleteButton.addEventListener('click', (event) => {

                    event.preventDefault();

                    const { id } = deleteButton.dataset;

                    const modal = new bootstrap.Modal(
                        document.querySelector('#confirmModal')
                    );

                    modal.show();

                    const confirmDeleteBtn = document.querySelector('.confirmDeleteAction');

                    confirmDeleteBtn.onclick = async () => {

                        const csrfToken = document.head
                            .querySelector('meta[name="csrf-token"]').content;

                        const response = await fetch('/admin/products/delete/' + id, {

                            method: 'DELETE',

                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': csrfToken
                            }

                        });

                        const result = await response.json();

                        if (result && result.isSuccess) {

                            window.location.reload();

                        }

                        modal.hide();

                    };

                });

            });

        </script>

        {{-- COLUMN SELECTOR SCRIPT --}}
        <script>

        document.addEventListener('DOMContentLoaded', function () {

            const tableHeaders = document.querySelectorAll('#Product th');

            const columnSelector = document.getElementById('columnSelector');

            // CREATE DROPDOWN ITEMS
            tableHeaders.forEach(function(header, index) {

                const li = document.createElement('li');

                const div = document.createElement('div');

                div.className =
                    'dropdown-item d-flex justify-content-between align-items-center';

                // LABEL
                const label = document.createElement('label');

                label.textContent = header.textContent;

                label.style.marginRight = '10px';

                // SWITCH
                const switchWrapper = document.createElement('div');

                switchWrapper.className = 'form-check form-switch';

                const checkbox = document.createElement('input');

                checkbox.type = 'checkbox';

                checkbox.checked = true;

                checkbox.className = 'form-check-input columnSelector';

                checkbox.dataset.column = index;

                // EVENT
                checkbox.addEventListener('change', function () {

                    toggleColumn(index, checkbox.checked);

                    saveSelection();

                });

                // STRUCTURE
                switchWrapper.appendChild(checkbox);

                div.appendChild(label);

                div.appendChild(switchWrapper);

                li.appendChild(div);

                columnSelector.appendChild(li);

            });

            // LOAD SAVED
            loadSavedSelection();

        });


        // TOGGLE COLUMN
        function toggleColumn(columnIndex, show) {

            const table = document.getElementById('Product');

            const cells = table.querySelectorAll(
                `tr td:nth-child(${columnIndex + 1}),
                tr th:nth-child(${columnIndex + 1})`
            );

            cells.forEach(cell => {

                cell.style.display = show ? '' : 'none';

            });

        }


        // SAVE
        function saveSelection() {

            const selectedColumns = Array.from(
                document.querySelectorAll('.columnSelector')
            )
            .filter(c => c.checked)
            .map(c => c.dataset.column);

            localStorage.setItem(
                'selectedColumns#Product',
                JSON.stringify(selectedColumns)
            );

        }


        // LOAD
        function loadSavedSelection() {

            const savedSelection = localStorage.getItem(
                'selectedColumns#Product'
            );

            if (!savedSelection) return;

            const selectedColumns = JSON.parse(savedSelection);

            document.querySelectorAll('.columnSelector')
                .forEach(checkbox => {

                    const checked = selectedColumns.includes(
                        checkbox.dataset.column
                    );

                    checkbox.checked = checked;

                    toggleColumn(
                        parseInt(checkbox.dataset.column),
                        checked
                    );

                });

        }

        </script>

@endsection
