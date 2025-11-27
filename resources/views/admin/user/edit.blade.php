@extends('layouts/app')

@section('content')
 <h1 class="h3 mb-4 text-gray-800">
    <i class="fas fa-edit mr-2"></i>
    {{ $title }}
</h1>



<div class="card">
    <div class="card-header">
        <a href="{{ route('user') }}" class="btn btn-sm btn-success">
            <i class="fas fa-arrow-left mr-2"></i>
        Kembali</a>
    </div>

    <form action="{{ route('userUpdate', $user->id) }}" method="post">
        @csrf
    <div class="card-body">
        <div class="col-xl-12 mb-1">
            <label class="form-label">
                <span class="text-danger">*</span>
                No Absen :
            </label>
            <input type="number" name="id" class="form-control @error('id') is-invalid
            @enderror" value="{{ $user->id }}">
            @error('id')
            <small class="text_danger">
                {{ $message }}
            </small>
            @enderror
        </div>
       <div class="row mb-4">
        <div class="col-xl-6">
            <label class="form-label">
                <span class="text-danger">*</span>
                Nama :
            </label>
            <input type="text" name="nama" class="form-control @error('nama') is-invalid
            @enderror" value="{{ $user->nama }}">
            @error('nama')
            <small class="text_danger">
                {{ $message }}
            </small>
            @enderror
        </div>
        <div class="col-xl-6 mb-1">
            <label class="form-label">
                <span class="text-danger">*</span>
                Email :
            </label>
            <input type="email" name="email" class="form-control @error('email') is-invalid
            @enderror" value="{{ $user->email }}">
            @error('email')
            <small class="text_danger">
                {{ $message }}
            </small>
            @enderror
        </div>
       </div>
       <div class="row mb-4">
        <div class="col-12">
            <label class="form-label">
                <span class="text-danger">*</span>
                Jabatan :
            </label>
            <select name="jabatan" class="form-control @error('jabatan') is-invalid @enderror">
    <option disabled>Pilih Jabatan Kamu Di Kelas</option>
    <option value="Admin" {{ $user->jabatan == 'Admin' ? 'selected' : '' }}>Admin (Bendaha/Wakil/Kalas/Walas)</option>
    <option value="Siswa" {{ $user->jabatan == 'Siswa' ? 'selected' : '' }}>Siswa</option>
</select>

            @error('jabatan')
            <small class="text_danger">
                {{ $message }}
            </small>
            @enderror
        </div>
       </div>
       <div class="row mb-4">
        <div class="col-xl-6">
            <label class="form-label">
                <span class="text-danger">*</span>
                Password :
            </label>
            <input type="password" name="password" class="form-control @error('password') is-invalid
            @enderror" value="{{ old('password') }}">
            @error('password')
            <small class="text_danger">
                {{ $message }}
            </small>
            @enderror
        </div>
        <div class="col-xl-6">
            <label class="form-label">
                <span class="text-danger">*</span>
                Password Konfirmasi :
            </label>
            <input type="password" name="password_confirmation" class="form-control @error('password') is-invalid
            @enderror"value="{{ old('password') }}">
        </div>
       </div>
       <div class="row mb-4">
  <label class="form-label">
                <span class="text-danger">*</span>
                Tunggakan :
            </label>
            <select name="is_tunggakan" class="form-control @error('is_tunggakan') is-invalid @enderror">
    <option disabled selected>Apakah Siswa Ini Memiliki Tunggakan?</option>
    <option value="1" {{ old('is_tunggakan', $user->is_tunggakan ?? '') == '1' ? 'selected' : '' }}>Ada Tunggakan</option>
    <option value="0" {{ old('is_tunggakan', $user->is_tunggakan ?? '') == '0' ? 'selected' : '' }}>Tidak Ada Tunggakan</option>
</select>
@error('is_tunggakan')
    <small class="text_danger">{{ $message }}</small>
@enderror
            </div>
            <div class="col-xl-12 mb-3" id="jumlahTunggakanBox" style="display: none;">
    <label class="form-label">Jumlah Tunggakan :</label>
    <input type="text" name="jumlah_tunggakan" class="form-control" 
           value="{{ old('jumlah_tunggakan', $user->jumlah_tunggakan ?? '') }}">
</div>

<script>
document.addEventListener("DOMContentLoaded", function () {
    let selectTunggakan = document.querySelector("[name='is_tunggakan']");
    let jumlahBox = document.getElementById("jumlahTunggakanBox");

    function toggleJumlahBox() {
        if (selectTunggakan.value == "1") { // 1 = ada tunggakan
            jumlahBox.style.display = "block";
        } else {
            jumlahBox.style.display = "none";
        }
    }

    // jalankan saat halaman load
    toggleJumlahBox();

    // jalankan saat select berubah
    selectTunggakan.addEventListener("change", toggleJumlahBox);
});
</script>
        <button type="submit" class="btn btn-sm btn-primary">
            <i class="fas fa-edit mr-2"></i>
            Edit
        </button>
     </div>
</form>
    </div>
</div>

@endsection
