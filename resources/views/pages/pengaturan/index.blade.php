@extends('layouts.app')

@section('title', 'Pengaturan')

@section('content')
    <section class="pengaturan-card">
        @if (session('tersimpan'))
            <p class="auth-alert auth-alert-success" role="status">{{ session('tersimpan') }}</p>
        @endif
        @if ($errors->any())
            <p class="auth-alert auth-alert-error" role="alert">{{ $errors->first() }}</p>
        @endif

        <form action="{{ route('pengaturan.update') }}" method="post" enctype="multipart/form-data">
            @csrf
            <div class="pengaturan-logo">
                <img src="{{ \App\Models\Pengaturan::logoUrl() }}" alt="Logo saat ini">
                <label class="inventory-field">
                    <span>Logo sekolah</span>
                    <input type="file" name="logo" accept="image/png,image/jpeg">
                    <small>PNG atau JPG, paling besar 1 MB. Kosongkan bila tidak diganti.</small>
                </label>
            </div>
            <label class="inventory-field">
                <span>Awalan kode inventaris</span>
                <input type="text" name="awalan_kode" value="{{ old('awalan_kode', $awalanKode) }}" maxlength="14" required>
                <small>Contoh hasil: {{ $awalanKode }}0001. Hanya untuk barang baru; kode lama tidak berubah.</small>
            </label>
            @can('pengaturan.update')
                <button type="submit" class="inventory-button-primary">Simpan</button>
            @endcan
        </form>
    </section>
@endsection
