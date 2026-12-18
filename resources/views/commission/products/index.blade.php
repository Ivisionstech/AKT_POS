@extends('layouts.app')
@section('title', 'Commission Products')

@section('content')
<section class="content-header">
    <h1 class="tw-text-xl md:tw-text-3xl tw-font-bold tw-text-black">
        Commission Products
        <small class="tw-text-sm md:tw-text-base tw-text-gray-700 tw-font-semibold">
            Manage commission products, images, videos, and details
        </small>
    </h1>
</section>

<section class="content no-print">
    <div class="row">
        <div class="col-md-12">

            {{-- ───────── TOOLBAR ───────── --}}
            <div class="cp-toolbar">
                <div class="cp-toolbar-left">
                    <div class="cp-search-wrap">
                        <i class="fa fa-search cp-search-icon"></i>
                        <input type="text" id="cp_search" class="form-control cp-search-input" placeholder="Search products...">
                    </div>
                    <button type="button" id="cp_search_btn" class="cp-btn cp-btn-blue">Search</button>
                </div>

                <div class="cp-toolbar-right">
                    <div class="cp-view-toggle">
                        <button type="button" id="view_row_btn" class="cp-toggle-btn active" title="Row View">
                            <i class="fa fa-table"></i>
                        </button>
                        <button type="button" id="view_grid_btn" class="cp-toggle-btn" title="Grid View">
                            <i class="fa fa-th-large"></i>
                        </button>
                    </div>

                    <select id="cp_per_page" class="cp-select">
                        <option value="10">10 per page</option>
                        <option value="25" selected>25 per page</option>
                        <option value="50">50 per page</option>
                        <option value="100">100 per page</option>
                    </select>

                    <button type="button" id="cp_filters_btn" class="cp-btn cp-btn-outline">
                        <i class="fa fa-filter"></i> Filters
                        <i class="fa fa-chevron-down" style="margin-left:6px;font-size:11px;"></i>
                    </button>

                    @can('commission.create')
                        <a href="{{ action([\App\Http\Controllers\CommissionProductController::class, 'create']) }}"
                           class="cp-btn cp-btn-blue">
                            <i class="fa fa-plus"></i> Add Product
                        </a>
                    @endcan
                </div>
            </div>

            {{-- ───────── FILTER PANEL ───────── --}}
            <div id="cp_filter_panel" class="cp-filter-panel" style="display:none;">
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Status</label>
                            <select id="filter_status" class="form-control">
                                <option value="">All</option>
                                <option value="1">Active</option>
                                <option value="0">Inactive</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-8" style="padding-top: 24px;">
                        <button type="button" id="cp_apply_filters" class="cp-btn cp-btn-blue">Apply Filters</button>
                        <button type="button" id="cp_reset_filters" class="cp-btn cp-btn-outline">Reset</button>
                    </div>
                </div>
            </div>

            {{-- ───────── ROW VIEW (DataTable) ───────── --}}
            <div id="cp_row_view" style="margin-top: 20px;">
                @component('components.widget', ['class' => 'box-primary'])
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped" id="commission_products_table" style="width:100%;">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Product</th>
                                    <th>Price</th>
                                    <th>Commission %</th>
                                    <th>Status</th>
                                    <th>Videos</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                        </table>
                    </div>
                @endcomponent
            </div>

            {{-- ───────── GRID VIEW (Cards) ───────── --}}
            <div id="cp_grid_view" style="display:none; margin-top: 20px;">
                <div id="cp_grid_container" class="cp-grid"></div>
                <div id="cp_grid_empty" class="cp-empty" style="display:none;">
                    <i class="fa fa-box-open" style="font-size:32px;color:#c3d4ea;"></i>
                    <p>No commission products found.</p>
                </div>
            </div>

        </div>
    </div>
</section>
@endsection

@section('css')
<style>
    /* Toolbar */
    .cp-toolbar {
        display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center;
        gap: 12px; background: #ffffff; border: 1px solid #c7d9f0;
        border-radius: 12px; padding: 12px 16px;
        box-shadow: 0 2px 6px rgba(15, 45, 95, .05);
    }
    .cp-toolbar-left, .cp-toolbar-right { display: flex; flex-wrap: wrap; align-items: center; gap: 10px; }
    .cp-search-wrap { position: relative; display: flex; align-items: center; }
    .cp-search-icon { position: absolute; left: 12px; color: #64748b; font-size: 14px; }
    .cp-search-input {
        padding-left: 34px !important; min-width: 260px;
        border-radius: 10px !important; border: 1px solid #c7d9f0 !important; height: 40px;
    }
    .cp-btn {
        display: inline-flex; align-items: center; gap: 6px; border: none;
        border-radius: 10px; height: 40px; padding: 0 18px;
        font-weight: 600; font-size: 13px; cursor: pointer; text-decoration: none;
        transition: all .15s;
    }
    .cp-btn-blue { background: #1e3a6e; color: #ffffff !important; }
    .cp-btn-blue:hover { background: #142a52; }
    .cp-btn-outline { background: #ffffff; color: #1e3a6e; border: 1px solid #c7d9f0; }
    .cp-btn-outline:hover { background: #eef4fb; }

    .cp-view-toggle {
        display: inline-flex; border: 1px solid #c7d9f0; border-radius: 10px;
        overflow: hidden; height: 40px;
    }
    .cp-toggle-btn {
        background: #ffffff; border: none; padding: 0 14px;
        color: #64748b; cursor: pointer; font-size: 15px;
    }
    .cp-toggle-btn.active { background: #1e3a6e; color: #ffffff; }
    .cp-select {
        height: 40px; border-radius: 10px; border: 1px solid #c7d9f0;
        padding: 0 12px; font-size: 13px; color: #0f2a4d; background: #ffffff;
    }
    .cp-filter-panel {
        background: #eef4fb; border: 1px solid #c7d9f0; border-radius: 12px;
        padding: 16px 18px 6px; margin-top: 14px;
    }

    /* DataTables Buttons (fix cut-off) */
    .dt-buttons {
        display: flex !important; flex-wrap: wrap !important;
        gap: 6px; margin-bottom: 10px;
    }
    .dt-buttons .dt-button {
        background: #ffffff !important; border: 1px solid #c7d9f0 !important;
        color: #1e3a6e !important; border-radius: 8px !important;
        padding: 6px 12px !important; font-size: 12.5px !important;
        font-weight: 500 !important; white-space: nowrap !important;
        height: auto !important; line-height: 1.2 !important;
        box-shadow: 0 1px 2px rgba(15,45,95,.05);
    }
    .dt-buttons .dt-button:hover {
        background: #eef4fb !important;
        border-color: #94b4dc !important;
    }
    .dt-buttons .dt-button i,
    .dt-buttons .dt-button span {
        display: inline !important; overflow: visible !important;
        text-overflow: initial !important; white-space: nowrap !important;
    }

    .dataTables_wrapper .dataTables_length,
    .dataTables_wrapper .dataTables_filter { margin-bottom: 10px; }

    /* Grid View */
    .cp-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
        gap: 18px;
    }
    .cp-card {
        background: #ffffff; border: 1px solid #c7d9f0; border-radius: 14px;
        overflow: hidden; box-shadow: 0 4px 12px rgba(15,45,95,.06);
        display: flex; flex-direction: column;
        transition: transform .15s, box-shadow .15s;
    }
    .cp-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(15,45,95,.10);
    }
    .cp-card-thumb {
        width: 100%; height: 160px;
        background: linear-gradient(135deg, #eef4fb 0%, #dce8f7 100%);
        display: flex; align-items: center; justify-content: center;
        color: #64748b; font-size: 36px; overflow: hidden;
    }
    .cp-card-thumb img { width: 100%; height: 100%; object-fit: cover; }
    .cp-card-body { padding: 14px 16px 12px; flex: 1; }
    .cp-card-title {
        font-size: 15px; font-weight: 700; color: #0f2a4d;
        margin-bottom: 4px; white-space: nowrap;
        overflow: hidden; text-overflow: ellipsis;
    }
    .cp-card-row {
        display: flex; justify-content: space-between; font-size: 12.5px;
        padding: 4px 0; color: #1a3a63; border-bottom: 1px dashed #dce8f7;
    }
    .cp-card-row:last-child { border-bottom: none; }
    .cp-badge {
        display: inline-block; padding: 2px 10px; border-radius: 20px;
        font-size: 11.5px; font-weight: 600;
    }
    .cp-badge-active { background: #dbeafe; color: #1e3a6e; }
    .cp-badge-inactive { background: #fee2e2; color: #991b1b; }
    .cp-card-actions {
        display: flex; border-top: 1px solid #edf3fb; background: #f8fbff;
    }
    .cp-card-actions a, .cp-card-actions button {
        flex: 1; border: none; background: transparent; padding: 9px 0;
        font-size: 13px; cursor: pointer; text-align: center;
        color: #1e3a6e; text-decoration: none; transition: background .15s;
    }
    .cp-card-actions a:hover, .cp-card-actions button:hover { background: #dce8f7; }
    .cp-card-actions .cp-act-danger:hover { background: #fee2e2; color: #b91c1c; }
    .cp-empty { text-align: center; padding: 40px 0; color: #7a96b5; }
</style>
@endsection

@section('javascript')
<script>
$(document).ready(function () {

    var currentView = 'row';
    var productDataTable = null;

    // ── ROW VIEW ──
    function initRowView() {
        if (productDataTable) return;
        productDataTable = $('#commission_products_table').DataTable({
            processing: true,
            serverSide: true,
            dom: '<"row"<"col-md-6"lB><"col-md-6"f>>rt<"row"<"col-md-6"i><"col-md-6"p>>',
            buttons: [
                { extend: 'csv',    text: '<i class="fa fa-file-csv"></i> Export CSV',       className: 'btn btn-default' },
                { extend: 'excel',  text: '<i class="fa fa-file-excel"></i> Export Excel',   className: 'btn btn-default' },
                { extend: 'print',  text: '<i class="fa fa-print"></i> Print',               className: 'btn btn-default' },
                { extend: 'colvis', text: '<i class="fa fa-columns"></i> Column visibility', className: 'btn btn-default' },
                { extend: 'pdf',    text: '<i class="fa fa-file-pdf"></i> Export PDF',       className: 'btn btn-default' }
            ],
            ajax: {
                url: '{{ action([\App\Http\Controllers\CommissionProductController::class, 'index']) }}',
                data: function (d) {
                    d.search_term = $('#cp_search').val();
                    d.filter_status = $('#filter_status').val();
                }
            },
            columns: [
                { data: 'id', name: 'id' },
                { data: 'product_name', name: 'products.name' },
                { data: 'price', name: 'commission_products.price' },
                { data: 'commission_percent', name: 'commission_percent' },
                { data: 'is_active', name: 'is_active' },
                { data: 'videos_count', name: 'videos_count' },
                { data: 'action', name: 'action', orderable: false, searchable: false }
            ]
        });
    }

    // ── GRID VIEW ──
    function loadGridView() {
        var perPage = parseInt($('#cp_per_page').val()) || 25;
        $.ajax({
            url: '{{ action([\App\Http\Controllers\CommissionProductController::class, 'index']) }}',
            data: {
                grid: 1,
                per_page: perPage,
                search_term: $('#cp_search').val(),
                filter_status: $('#filter_status').val()
            },
            success: function (res) {
                var items = res.data || [];
                var $box = $('#cp_grid_container');
                $box.empty();
                if (items.length === 0) {
                    $('#cp_grid_empty').show();
                    return;
                }
                $('#cp_grid_empty').hide();

                items.forEach(function (item) {
                    var img = item.thumb_url || '';
                    var thumb = img ? '<img src="' + img + '" alt="">' : '<i class="fa fa-box"></i>';
                    var badge = item.is_active
                        ? '<span class="cp-badge cp-badge-active">Active</span>'
                        : '<span class="cp-badge cp-badge-inactive">Inactive</span>';

                    var card = '' +
                        '<div class="cp-card">' +
                            '<div class="cp-card-thumb">' + thumb + '</div>' +
                            '<div class="cp-card-body">' +
                                '<div class="cp-card-title" title="' + (item.product_name || '') + '">' + (item.product_name || '—') + '</div>' +
                                '<div class="cp-card-row"><span>Price</span><span><b>' + (item.price ? Number(item.price).toLocaleString() : '—') + '</b></span></div>' +
                                '<div class="cp-card-row"><span>Commission</span><span><b>' + (item.commission_percent || 0) + '%</b></span></div>' +
                                '<div class="cp-card-row"><span>Videos</span><span>' + (item.videos_count || 0) + '</span></div>' +
                                '<div class="cp-card-row"><span>Status</span><span>' + badge + '</span></div>' +
                            '</div>' +
                            '<div class="cp-card-actions">' +
                                '<a href="' + item.view_url + '" title="View"><i class="fa fa-eye"></i></a>' +
                                '<a href="' + item.videos_url + '" title="Videos"><i class="fa fa-video"></i></a>' +
                                '<a href="' + item.edit_url + '" title="Edit"><i class="fa fa-edit"></i></a>' +
                                '<button type="button" class="cp-act-danger delete_product" data-href="' + item.delete_url + '" title="Delete"><i class="fa fa-trash"></i></button>' +
                            '</div>' +
                        '</div>';
                    $box.append(card);
                });
            }
        });
    }

    // ── Switch view ──
    function setView(view) {
        currentView = view;
        if (view === 'row') {
            $('#cp_row_view').show();
            $('#cp_grid_view').hide();
            $('#view_row_btn').addClass('active');
            $('#view_grid_btn').removeClass('active');
            initRowView();
        } else {
            $('#cp_grid_view').show();
            $('#cp_row_view').hide();
            $('#view_grid_btn').addClass('active');
            $('#view_row_btn').removeClass('active');
            loadGridView();
        }
    }

    $('#view_grid_btn').on('click', function () { setView('grid'); });
    $('#view_row_btn').on('click', function () { setView('row'); });

    // ── Filters ──
    $('#cp_filters_btn').on('click', function () {
        $('#cp_filter_panel').slideToggle(150);
    });

    function reload() {
        if (currentView === 'row') {
            if (productDataTable) productDataTable.ajax.reload();
        } else {
            loadGridView();
        }
    }

    $('#cp_search_btn').on('click', reload);
    $('#cp_search').on('keypress', function (e) {
        if (e.which === 13) reload();
    });
    $('#cp_per_page').on('change', function () {
        if (productDataTable) productDataTable.page.len(parseInt($(this).val()) || 25).draw();
        if (currentView === 'grid') loadGridView();
    });
    $('#cp_apply_filters').on('click', function () {
        reload();
        $('#cp_filter_panel').slideUp(150);
    });
    $('#cp_reset_filters').on('click', function () {
        $('#filter_status').val('');
        $('#cp_search').val('');
        reload();
    });

    // ── Delete ──
    $(document).on('click', '.delete_product', function () {
        var href = $(this).data('href');
        if (!confirm('Delete this commission product?')) return;
        $.ajax({
            url: href,
            method: 'DELETE',
            data: { _token: '{{ csrf_token() }}' },
            success: function (res) {
                toastr.success(res.msg || 'Deleted');
                reload();
            },
            error: function () {
                toastr.error('Failed to delete');
            }
        });
    });

    setView('row');
});
</script>
@endsection