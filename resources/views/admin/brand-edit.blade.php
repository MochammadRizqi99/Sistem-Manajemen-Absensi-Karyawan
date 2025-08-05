@extends('layouts.app') {{-- sesuaikan dengan layout Anda --}}
@section('content')
<div class="container">
    <h3>Edit Brand</h3>
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    <form action="{{ route('admin.brand-update') }}" method="POST">
        @csrf
        <div class="form-group">
            <label>Nama Brand:</label>
            <input type="text" name="brand_name" value="{{ $brand->brand_name ?? '' }}" class="form-control">
        </div>
        <button type="submit" class="btn btn-primary mt-3">Simpan</button>
    </form>
</div>
@endsection
