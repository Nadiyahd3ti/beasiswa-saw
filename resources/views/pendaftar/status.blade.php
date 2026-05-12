@extends('layouts.app')

@section('title', 'Status Pendaftaran')

@section('content')
<style>
    body {
        background-color: #c0d1ea; /* Latar belakang seluruh halaman */
    }

    .bg-blue-dove {
        background-color: #c0d1ea !important;
    }

    .card-custom {
        background-color: #eaedf1;
        color: white;
    }

    .card-custom .badge {
        font-size: 1rem;
        padding: 0.4em 0.8em;
    }

    .card-custom p {
        color: rgb(20, 19, 19);
    }

    .full-center {
        min-height: 80vh;
        display: flex;
        align-items: center;
        justify-content: center;
    }
</style>

<div class="container bg-blue-dove rounded-4 full-center">
    <div class="col-md-8">
        <div class="card border-0 shadow-sm rounded-4 card-custom">
            <div class="card-body p-5">
                <h4 class="mb-4 text-center fw-bolder" style="color: #000;">Status Pendaftaran Beasiswa</h4>

                @if ($status)
                    <div class="mb-4">
                        <p class="mb-2"><strong>Status:</strong> 
                            <span class="badge 
                                @if($status->status === 'Diterima') bg-success 
                                @elseif($status->status === 'Ditolak') bg-danger 
                                @else bg-warning text-dark 
                                @endif">
                                {{ $status->status }}
                            </span>
                        </p>
                        @if($status->catatan)
                            <p class="mb-0"><strong>Catatan:</strong> {{ $status->catatan }}</p>
                        @endif
                    </div>
                @else
                    <p class="text-light text-center">Status Anda belum tersedia. Silakan cek kembali nanti.</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
