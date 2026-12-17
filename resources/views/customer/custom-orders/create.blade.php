@extends('layouts.customer')

@section('title', 'Ajukan Pesanan Custom')
@section('breadcrumb', 'Ajukan Pesanan Custom')
@section('page_title', 'Ajukan Pesanan Custom Baru')
@section('page_subtitle', 'Lengkapi spesifikasi konveksi/sablon/bordir dan unggah berkas desain untuk ditinjau serta diberikan penawaran harga resmi oleh Admin.')

@section('content')
    @if ($errors->any())
        <div class="rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-xs font-medium text-rose-800 space-y-1">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form
        method="POST"
        action="{{ route('customer.custom-orders.store') }}"
        enctype="multipart/form-data"
        class="rounded-2xl bg-white border border-border-subtle p-6 sm:p-8 space-y-6 shadow-2xs"
    >
        @csrf

        @include('customer.custom-orders._form-fields', [
            'productTypes' => $productTypes,
            'printingTypes' => $printingTypes,
            'standardSizes' => $standardSizes,
        ])

        <div class="pt-4 border-t border-border-subtle flex flex-wrap items-center justify-between gap-4">
            <a href="{{ route('customer.custom-orders.index') }}" class="text-xs font-semibold text-brand-500 hover:text-brand-900">
                &larr; Kembali ke Daftar Pesanan Custom
            </a>
            <button
                type="submit"
                class="inline-flex items-center justify-center min-h-[46px] px-7 rounded-[10px] bg-primary-600 text-white text-sm font-semibold shadow-[0_8px_14px_rgba(36,87,214,0.3)] hover:bg-primary-700 transition"
            >
                Kirim Pengajuan Custom Order &rarr;
            </button>
        </div>
    </form>
@endsection
