@extends('template.index')

@section('title')
    Gapala | {{ $title ?? 'Cetak SBG' }}
@endsection

@section('main')
    <div class="page-content">
        <div class="container-fluid">
            <div class="row justify-content-center">
                <div class="col-xl-6 col-lg-8">
                    <div class="card">
                        <div class="card-body">
                            <h4 class="mb-2">{{ $title ?? 'Terjadi Kesalahan' }}</h4>
                            <p class="text-muted mb-4">{{ $message ?? 'Silakan coba lagi.' }}</p>
                            @if (!empty($backUrl))
                                <a class="btn btn-primary" href="{{ $backUrl }}">Kembali</a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

