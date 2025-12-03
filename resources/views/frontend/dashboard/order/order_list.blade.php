@extends('frontend.dashboard.dashboard')
@section('user')

@php
    $id = Auth::user()->id;
    $profileData = App\Models\User::find($id);
@endphp

<style>
    /* CSS untuk responsivitas */
    .order-list-table {
        font-size: 14px;
    }

    .order-card {
        border: 1px solid #e0e0e0;
        border-radius: 8px;
        margin-bottom: 15px;
        background: #fff;
        box-shadow: 0 1px 3px rgba(0,0,0,0.1);
    }

    .order-card-header {
        background: #f8f9fa;
        padding: 12px 15px;
        border-bottom: 1px solid #e0e0e0;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px;
    }

    .order-card-body {
        padding: 15px;
    }

    .order-info-row {
        display: flex;
        justify-content: space-between;
        margin-bottom: 8px;
        flex-wrap: wrap;
    }

    .order-info-label {
        font-weight: 600;
        color: #555;
        min-width: 100px;
    }

    .order-info-value {
        flex: 1;
        text-align: right;
    }

    .order-actions {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
        margin-top: 15px;
    }

    .order-actions .btn {
        flex: 1;
        min-width: 120px;
        font-size: 13px;
    }

    .dropdown-menu {
        min-width: 200px;
    }

    /* Media queries untuk responsivitas */
    @media (max-width: 768px) {
        .table-responsive {
            border: 0;
        }

        .table thead {
            display: none;
        }

        .table, .table tbody, .table tr, .table td {
            display: block;
            width: 100%;
        }

        .table tr {
            margin-bottom: 15px;
            border: 1px solid #e0e0e0;
            border-radius: 8px;
            padding: 0;
            background: #fff;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        }

        .table td {
            text-align: right;
            padding: 12px 15px;
            position: relative;
            border: none;
            border-bottom: 1px solid #f0f0f0;
        }

        .table td:last-child {
            border-bottom: 0;
        }

        .table td::before {
            content: attr(data-label);
            position: absolute;
            left: 15px;
            width: 45%;
            padding-right: 15px;
            font-weight: 600;
            color: #555;
            text-align: left;
        }

        .order-actions {
            justify-content: center;
        }

        .order-actions .btn {
            flex: 0 1 auto;
        }
    }

    @media (max-width: 576px) {
        .osahan-account-page-right {
            padding: 15px !important;
        }

        .gold-members {
            padding: 15px !important;
        }

        h4.font-weight-bold {
            font-size: 1.25rem;
        }

        .order-card-header {
            flex-direction: column;
            align-items: flex-start;
            gap: 8px;
        }

        .order-info-row {
            flex-direction: column;
            gap: 5px;
        }

        .order-info-value {
            text-align: left;
        }

        .order-actions {
            flex-direction: column;
        }

        .order-actions .btn {
            min-width: 100%;
        }

        .dropdown-menu {
            min-width: 180px;
            font-size: 14px;
        }
    }

    @media (max-width: 400px) {
        .order-list-table {
            font-size: 12px;
        }

        .badge {
            font-size: 11px;
            padding: 4px 8px;
        }

        .btn-sm {
            padding: 4px 8px;
            font-size: 12px;
        }
    }

    /* Loading state untuk tombol */
    .btn-loading {
        position: relative;
        color: transparent !important;
    }

    .btn-loading:after {
        content: '';
        position: absolute;
        width: 16px;
        height: 16px;
        top: 50%;
        left: 50%;
        margin-left: -8px;
        margin-top: -8px;
        border: 2px solid #ffffff;
        border-radius: 50%;
        border-right-color: transparent;
        animation: spin 1s linear infinite;
    }

    @keyframes spin {
        from { transform: rotate(0deg); }
        to { transform: rotate(360deg); }
    }

    /* Empty state styling */
    .empty-state {
        text-align: center;
        padding: 40px 20px;
        color: #6c757d;
    }

    .empty-state i {
        font-size: 4rem;
        margin-bottom: 20px;
        opacity: 0.5;
    }

    /* Status badge improvements */
    .badge {
        font-size: 12px;
        padding: 6px 10px;
    }
</style>

<section class="section pt-4 pb-4 osahan-account-page">
    <div class="container">
        <div class="row">
            @include('frontend.dashboard.sidebar')

            <div class="col-md-9">
                <div class="osahan-account-page-right rounded shadow-sm bg-white p-4 h-100">
                    <div class="tab-content" id="myTabContent">
                        <div class="tab-pane fade show active" id="orders" role="tabpanel" aria-labelledby="orders-tab">
                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <h4 class="font-weight-bold mt-0 mb-0">Daftar Pesanan</h4>
                                <div class="d-none d-md-block">
                                    <span class="badge bg-light text-dark">{{ count($allUserOrder) }} Pesanan</span>
                                </div>
                            </div>

                            @if(session('success'))
                                <div class="alert alert-success alert-dismissible fade show d-flex align-items-center" role="alert">
                                    <i class="fas fa-check-circle me-2"></i>
                                    <div class="flex-grow-1">{{ session('success') }}</div>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                            @endif

                            @if(session('error'))
                                <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center" role="alert">
                                    <i class="fas fa-exclamation-circle me-2"></i>
                                    <div class="flex-grow-1">{{ session('error') }}</div>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                            @endif

                            <!-- Desktop Table View -->
                            <div class="d-none d-md-block">
                                <div class="bg-white card mb-4 order-list shadow-sm">
                                    <div class="gold-members p-4">
                                        <div class="table-responsive">
                                            <table class="table table-hover w-100 order-list-table">
                                                <thead class="table-light">
                                                    <tr>
                                                        <th>No</th>
                                                        <th>Tanggal</th>
                                                        <th>Invoice</th>
                                                        <th>Harga</th>
                                                        <th>Pembayaran</th>
                                                        <th>Status</th>
                                                        <th class="text-center">Aksi</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @forelse ($allUserOrder as $key => $item)
                                                    <tr>
                                                        <td>{{ $key+1 }}</td>
                                                        <td>{{ \Carbon\Carbon::parse($item->order_date)->format('d/m/Y') }}</td>
                                                        <td><strong>{{ $item->invoice_no }}</strong></td>
                                                        <td><strong>Rp {{ number_format($item->amount, 0, ',', '.') }}</strong></td>
                                                        <td>
                                                            @if($item->payment_method == 'stripe')
                                                                <span class="badge bg-primary">Stripe</span>
                                                            @elseif($item->payment_method == 'cash')
                                                                <span class="badge bg-success">Cash</span>
                                                            @else
                                                                <span class="badge bg-secondary">{{ $item->payment_method }}</span>
                                                            @endif
                                                        </td>
                                                        <td>
                                                            @php
                                                                $status = strtolower(trim($item->status));
                                                            @endphp
                                                            @if ($status == 'pending')
                                                                <span class="badge bg-info">Menunggu</span>
                                                            @elseif ($status == 'confirm')
                                                                <span class="badge bg-primary">Dikonfirmasi</span>
                                                            @elseif ($status == 'processing')
                                                                <span class="badge bg-warning text-dark">Diproses</span>
                                                            @elseif ($status == 'delivered')
                                                                <span class="badge bg-success">Terkirim</span>
                                                            @elseif ($status == 'cancelled')
                                                                <span class="badge bg-danger">Dibatalkan</span>
                                                            @else
                                                                <span class="badge bg-secondary">{{ ucfirst($item->status) }}</span>
                                                            @endif
                                                        </td>
                                                        <td class="text-center">
                                                            <div class="dropdown">
                                                                <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" id="dropdownMenuButton-{{ $item->id }}" data-bs-toggle="dropdown" aria-expanded="false">
                                                                    <i class="fas fa-cog"></i>
                                                                </button>
                                                                <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton-{{ $item->id }}">
                                                                    <li>
                                                                        <a class="dropdown-item" href="{{ route('user.order.details',$item->id) }}">
                                                                            <i class="fas fa-eye me-2"></i> Lihat Detail
                                                                        </a>
                                                                    </li>
                                                                    <li>
                                                                        <a class="dropdown-item" href="{{ route('user.invoice.download',$item->id) }}">
                                                                            <i class="fa fa-download me-2"></i> Unduh Invoice
                                                                        </a>
                                                                    </li>
                                                                    @php
                                                                        $status = strtolower(trim($item->status));
                                                                        $canCancel = in_array($status, ['pending']);
                                                                    @endphp
                                                                    @if($canCancel)
                                                                        <li><hr class="dropdown-divider"></li>
                                                                        <li>
                                                                            <form action="{{ route('user.order.cancel', $item->id) }}" method="POST"
                                                                                onsubmit="return confirm('Apakah Anda yakin ingin membatalkan pesanan yang belum diproses ini? Tindakan ini tidak dapat dibatalkan.')">
                                                                                @csrf
                                                                                @method('POST')
                                                                                <button type="submit" class="dropdown-item text-danger">
                                                                                    <i class="fas fa-times-circle me-2"></i> Batalkan Pesanan
                                                                                </button>
                                                                            </form>
                                                                        </li>
                                                                    @endif
                                                                </ul>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                    @empty
                                                    <tr>
                                                        <td colspan="7" class="text-center py-5">
                                                            <div class="empty-state">
                                                                <i class="fas fa-shopping-bag"></i>
                                                                <h5 class="mt-3">Belum ada pesanan</h5>
                                                                <p class="text-muted">Mulai berbelanja dan pesanan Anda akan muncul di sini</p>
                                                                <a href="{{ route('home') }}" class="btn btn-primary mt-3">
                                                                    <i class="fas fa-shopping-cart me-2"></i>Mulai Berbelanja
                                                                </a>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                    @endforelse
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Mobile Card View -->
                            <div class="d-block d-md-none">
                                @forelse ($allUserOrder as $key => $item)
                                <div class="order-card">
                                    <div class="order-card-header">
                                        <div>
                                            <strong>#{{ $item->invoice_no }}</strong>
                                        </div>
                                        <div>
                                            @php
                                                $status = strtolower(trim($item->status));
                                            @endphp
                                            @if ($status == 'pending')
                                                <span class="badge bg-info">Menunggu</span>
                                            @elseif ($status == 'confirm')
                                                <span class="badge bg-primary">Dikonfirmasi</span>
                                            @elseif ($status == 'processing')
                                                <span class="badge bg-warning text-dark">Diproses</span>
                                            @elseif ($status == 'delivered')
                                                <span class="badge bg-success">Terkirim</span>
                                            @elseif ($status == 'cancelled')
                                                <span class="badge bg-danger">Dibatalkan</span>
                                            @else
                                                <span class="badge bg-secondary">{{ ucfirst($item->status) }}</span>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="order-card-body">
                                        <div class="order-info-row">
                                            <span class="order-info-label">Tanggal</span>
                                            <span class="order-info-value">{{ \Carbon\Carbon::parse($item->order_date)->format('d/m/Y') }}</span>
                                        </div>
                                        <div class="order-info-row">
                                            <span class="order-info-label">Total</span>
                                            <span class="order-info-value"><strong>Rp {{ number_format($item->amount, 0, ',', '.') }}</strong></span>
                                        </div>
                                        <div class="order-info-row">
                                            <span class="order-info-label">Pembayaran</span>
                                            <span class="order-info-value">
                                                @if($item->payment_method == 'stripe')
                                                    <span class="badge bg-primary">Stripe</span>
                                                @elseif($item->payment_method == 'cash')
                                                    <span class="badge bg-success">Cash</span>
                                                @else
                                                    <span class="badge bg-secondary">{{ $item->payment_method }}</span>
                                                @endif
                                            </span>
                                        </div>

                                        <div class="order-actions">
                                            <a href="{{ route('user.order.details',$item->id) }}" class="btn btn-outline-primary btn-sm">
                                                <i class="fas fa-eye me-1"></i> Detail
                                            </a>
                                            <a href="{{ route('user.invoice.download',$item->id) }}" class="btn btn-outline-success btn-sm">
                                                <i class="fa fa-download me-1"></i> Invoice
                                            </a>
                                            @php
                                                $status = strtolower(trim($item->status));
                                                $canCancel = in_array($status, ['pending']);
                                            @endphp
                                            @if($canCancel)
                                                <form action="{{ route('user.order.cancel', $item->id) }}" method="POST" class="w-100"
                                                    onsubmit="return confirm('Apakah Anda yakin ingin membatalkan pesanan yang belum diproses ini? Tindakan ini tidak dapat dibatalkan.')">
                                                    @csrf
                                                    @method('POST')
                                                    <button type="submit" class="btn btn-outline-danger btn-sm w-100">
                                                        <i class="fas fa-times-circle me-1"></i> Batalkan
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                @empty
                                <div class="empty-state">
                                    <i class="fas fa-shopping-bag"></i>
                                    <h5 class="mt-3">Belum ada pesanan</h5>
                                    <p class="text-muted">Mulai berbelanja dan pesanan Anda akan muncul di sini</p>
                                    <a href="{{ route('home') }}" class="btn btn-primary mt-3">
                                        <i class="fas fa-shopping-cart me-2"></i>Mulai Berbelanja
                                    </a>
                                </div>
                                @endforelse
                            </div>

                            <!-- Alternative Mobile Table View (Fallback) -->
                            <div class="d-block d-md-none">
                                <div class="table-responsive">
                                    <table class="table">
                                        <tbody>
                                            @forelse ($allUserOrder as $key => $item)
                                            <tr>
                                                <td data-label="Invoice"><strong>{{ $item->invoice_no }}</strong></td>
                                                <td data-label="Tanggal">{{ \Carbon\Carbon::parse($item->order_date)->format('d/m/Y') }}</td>
                                                <td data-label="Total">Rp {{ number_format($item->amount, 0, ',', '.') }}</td>
                                                <td data-label="Status">
                                                    @php
                                                        $status = strtolower(trim($item->status));
                                                    @endphp
                                                    @if ($status == 'pending')
                                                        <span class="badge bg-info">Menunggu</span>
                                                    @elseif ($status == 'confirm')
                                                        <span class="badge bg-primary">Dikonfirmasi</span>
                                                    @elseif ($status == 'processing')
                                                        <span class="badge bg-warning text-dark">Diproses</span>
                                                    @elseif ($status == 'delivered')
                                                        <span class="badge bg-success">Terkirim</span>
                                                    @elseif ($status == 'cancelled')
                                                        <span class="badge bg-danger">Dibatalkan</span>
                                                    @else
                                                        <span class="badge bg-secondary">{{ ucfirst($item->status) }}</span>
                                                    @endif
                                                </td>
                                                <td data-label="Aksi">
                                                    <div class="dropdown">
                                                        <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" id="mobileDropdown-{{ $item->id }}" data-bs-toggle="dropdown" aria-expanded="false">
                                                            <i class="fas fa-ellipsis-v"></i>
                                                        </button>
                                                        <ul class="dropdown-menu" aria-labelledby="mobileDropdown-{{ $item->id }}">
                                                            <li>
                                                                <a class="dropdown-item" href="{{ route('user.order.details',$item->id) }}">
                                                                    <i class="fas fa-eye me-2"></i> Lihat Detail
                                                                </a>
                                                            </li>
                                                            <li>
                                                                <a class="dropdown-item" href="{{ route('user.invoice.download',$item->id) }}">
                                                                    <i class="fa fa-download me-2"></i> Unduh Invoice
                                                                </a>
                                                            </li>
                                                            @php
                                                                $status = strtolower(trim($item->status));
                                                                $canCancel = in_array($status, ['pending']);
                                                            @endphp
                                                            @if($canCancel)
                                                                <li><hr class="dropdown-divider"></li>
                                                                <li>
                                                                    <form action="{{ route('user.order.cancel', $item->id) }}" method="POST"
                                                                        onsubmit="return confirm('Apakah Anda yakin ingin membatalkan pesanan yang belum diproses ini? Tindakan ini tidak dapat dibatalkan.')">
                                                                        @csrf
                                                                        @method('POST')
                                                                        <button type="submit" class="dropdown-item text-danger">
                                                                            <i class="fas fa-times-circle me-2"></i> Batalkan Pesanan
                                                                        </button>
                                                                    </form>
                                                                </li>
                                                            @endif
                                                        </ul>
                                                    </div>
                                                </td>
                                            </tr>
                                            @empty
                                            <tr>
                                                <td colspan="5" class="text-center py-5">
                                                    <div class="empty-state">
                                                        <i class="fas fa-shopping-bag"></i>
                                                        <h5 class="mt-3">Belum ada pesanan</h5>
                                                        <p class="text-muted">Mulai berbelanja dan pesanan Anda akan muncul di sini</p>
                                                    </div>
                                                </td>
                                            </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Sweet Alert untuk konfirmasi --}}
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    // Jika ada session success
    @if(session('success'))
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: '{{ session('success') }}',
            showConfirmButton: false,
            timer: 3000
        });
    @endif

    // Jika ada session error
    @if(session('error'))
        Swal.fire({
            icon: 'error',
            title: 'Gagal!',
            text: '{{ session('error') }}',
            showConfirmButton: true
        });
    @endif

    // Loading state untuk tombol
    document.addEventListener('DOMContentLoaded', function() {
        const cancelButtons = document.querySelectorAll('form[action*="cancel"] button[type="submit"]');
        cancelButtons.forEach(button => {
            button.addEventListener('click', function(e) {
                const form = this.closest('form');
                if (confirm('Apakah Anda yakin ingin membatalkan pesanan yang belum diproses ini? Tindakan ini tidak dapat dibatalkan.')) {
                    this.classList.add('btn-loading');
                    this.disabled = true;
                    form.submit();
                } else {
                    e.preventDefault();
                }
            });
        });
    });

    // Touch improvements untuk dropdown di mobile
    document.addEventListener('touchstart', function(e) {
        if (e.target.classList.contains('dropdown-toggle')) {
            e.preventDefault();
            const dropdown = new bootstrap.Dropdown(e.target);
            dropdown.toggle();
        }
    }, { passive: false });
</script>
@endpush

@endsection
