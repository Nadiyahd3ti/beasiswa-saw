@extends('layouts.app')

@section('content')
<style>
  body {
    background-color: #e9ecef;
  }
  .content-wrapper {
    padding-top: 80px;
    padding-bottom: 50px;
  }
  .card-custom {
    background-color: #c0d1ea;
  }
  .card-header-custom {
    background-color: #274c77;
    color: white;
  }
</style>

<div class="container content-wrapper">
  <div class="card shadow card-custom">
    <div class="card-header card-header-custom">
      <h4 class="mb-0">Formulir Biodata Pendaftar Beasiswa</h4>
    </div>
    <div class="card-body">
      @if(session('success'))
        <div class="alert alert-primary">{{ session('success') }}</div>
      @endif

      <form action="{{ route('pendaftar.biodata.store') }}" method="POST">
        @csrf

        {{-- Informasi Pribadi --}}
        <h5 class="mb-3 text-dark fw-bold">Informasi Pribadi</h5>
        <div class="row">
          <div class="form-group col-md-4">
            <label>NIM</label>
            <input type="text" name="nim" class="form-control" required value="{{ old('nim', $biodata->nim ?? '') }}">
          </div>
          <div class="form-group col-md-8">
            <label>Nama Lengkap</label>
            <input type="text" name="nama_lengkap" class="form-control" required value="{{ old('nama_lengkap', $biodata->nama_lengkap ?? '') }}">
          </div>
          <div class="form-group col-md-4">
            <label>Tempat Lahir</label>
            <input type="text" name="tempat_lahir" class="form-control" required value="{{ old('tempat_lahir', $biodata->tempat_lahir ?? '') }}">
          </div>
          <div class="form-group col-md-4">
            <label>Tanggal Lahir</label>
            <input type="date" name="tanggal_lahir" class="form-control" required value="{{ old('tanggal_lahir', $biodata->tanggal_lahir ?? '') }}">
          </div>
          <div class="form-group col-md-4">
            <label>Jenis Kelamin</label>
            <select name="jenis_kelamin" class="form-control" required>
              <option value="">-- Pilih --</option>
              <option value="Pria" {{ old('jenis_kelamin', $biodata->jenis_kelamin ?? '') == 'Pria' ? 'selected' : '' }}>Pria</option>
              <option value="Wanita" {{ old('jenis_kelamin', $biodata->jenis_kelamin ?? '') == 'Wanita' ? 'selected' : '' }}>Wanita</option>
            </select>
          </div>
          <div class="form-group col-md-4">
            <label>Agama</label>
            <input type="text" name="agama" class="form-control" required value="{{ old('agama', $biodata->agama ?? '') }}">
          </div>
          <div class="form-group col-md-4">
            <label>Kewarganegaraan</label>
            <input type="text" name="kewarganegaraan" class="form-control" required value="{{ old('kewarganegaraan', $biodata->kewarganegaraan ?? '') }}">
          </div>
        </div>

        {{-- Alamat --}}
        <div class="row">
          <div class="form-group col-md-6">
            <label>Alamat Domisili</label>
            <textarea name="alamat_domisili" class="form-control" required>{{ old('alamat_domisili', $biodata->alamat_domisili ?? '') }}</textarea>
          </div>
          <div class="form-group col-md-6">
            <label>Alamat Sesuai KTP</label>
            <textarea name="alamat_ktp" class="form-control" required>{{ old('alamat_ktp', $biodata->alamat_ktp ?? '') }}</textarea>
          </div>
        </div>

        <div class="row">
          <div class="form-group col-md-6">
            <label>No Telepon</label>
            <input type="text" name="no_telp" class="form-control" required value="{{ old('no_telp', $biodata->no_telp ?? '') }}">
          </div>
          <div class="form-group col-md-6">
            <label>Email</label>
            <input type="email" name="email" class="form-control" required value="{{ old('email', $biodata->email ?? '') }}">
          </div>
        </div>

        {{-- Informasi Pendidikan --}}
        <hr>
        <h5 class="mb-3 text-dark fw-bold">Informasi Pendidikan</h5>
        <div class="row">
          <div class="form-group col-md-4">
            <label>Semester</label>
            <input type="text" name="semester" class="form-control" required value="{{ old('semester', $biodata->semester ?? '') }}">
          </div>
          <div class="form-group col-md-4">
            <label>Nama Instansi</label>
            <input type="text" name="nama_instansi" class="form-control" required value="{{ old('nama_instansi', $biodata->nama_instansi ?? '') }}">
          </div>
          <div class="form-group col-md-4">
            <label>Jurusan</label>
            <input type="text" name="jurusan" class="form-control" required value="{{ old('jurusan', $biodata->jurusan ?? '') }}">
          </div>
          <div class="form-group col-md-3">
            <label>IPK</label>
            <input type="text" name="ipk" class="form-control" value="{{ old('ipk', $biodata->ipk ?? '') }}">
          </div>
          <div class="form-group col-md-3">
            <label>Tahun Lulus</label>
            <input type="number" name="tahun_lulus" class="form-control" required value="{{ old('tahun_lulus', $biodata->tahun_lulus ?? '') }}">
          </div>
        </div>

        {{-- Informasi Keluarga --}}
        <hr>
        <h5 class="mb-3 text-dark fw-bold">Informasi Keluarga</h5>
        <div class="row">
          <div class="form-group col-md-6">
            <label>Nama Ayah</label>
            <input type="text" name="nama_ayah" class="form-control" required value="{{ old('nama_ayah', $biodata->nama_ayah ?? '') }}">
          </div>
          <div class="form-group col-md-3">
            <label>Pekerjaan Ayah</label>
            <input type="text" name="pekerjaan_ayah" class="form-control" required value="{{ old('pekerjaan_ayah', $biodata->pekerjaan_ayah ?? '') }}">
          </div>
          <div class="form-group col-md-3">
            <label>Penghasilan Ayah</label>
            <input type="number" name="penghasilan_ayah" class="form-control" value="{{ old('penghasilan_ayah', $biodata->penghasilan_ayah ?? '') }}">
          </div>
          <div class="form-group col-md-6">
            <label>Nama Ibu</label>
            <input type="text" name="nama_ibu" class="form-control" required value="{{ old('nama_ibu', $biodata->nama_ibu ?? '') }}">
          </div>
          <div class="form-group col-md-3">
            <label>Pekerjaan Ibu</label>
            <input type="text" name="pekerjaan_ibu" class="form-control" required value="{{ old('pekerjaan_ibu', $biodata->pekerjaan_ibu ?? '') }}">
          </div>
          <div class="form-group col-md-3">
            <label>Penghasilan Ibu</label>
            <input type="number" name="penghasilan_ibu" class="form-control" value="{{ old('penghasilan_ibu', $biodata->penghasilan_ibu ?? '') }}">
          </div>
          <div class="form-group col-md-4">
            <label>Jumlah Tanggungan</label>
            <input type="number" name="jumlah_tanggungan" class="form-control" value="{{ old('jumlah_tanggungan', $biodata->jumlah_tanggungan ?? '') }}">
          </div>
          <div class="form-group col-md-8">
            <label>No Telepon Orang Tua</label>
            <input type="text" name="no_telp_orangtua" class="form-control" required value="{{ old('no_telp_orangtua', $biodata->no_telp_orangtua ?? '') }}">
          </div>
        </div>

        {{-- Pengalaman --}}
        <hr>
        <h5 class="mb-3 text-dark fw-bold">Pengalaman</h5>
        <div class="form-group">
          <label>Pengalaman Organisasi</label>
          <textarea name="pengalaman_organisasi" class="form-control">{{ old('pengalaman_organisasi', $biodata->pengalaman_organisasi ?? '') }}</textarea>
        </div>
        <div class="form-group">
          <label>Prestasi</label>
          <textarea name="prestasi" class="form-control">{{ old('prestasi', $biodata->prestasi ?? '') }}</textarea>
        </div>
        <div class="form-group">
          <label>Minat dan Bakat</label>
          <textarea name="minat_bakat" class="form-control">{{ old('minat_bakat', $biodata->minat_bakat ?? '') }}</textarea>
        </div>

        {{-- Motivasi --}}
        <hr>
        <h5 class="mb-3 text-dark fw-bold">Motivasi</h5>
        <div class="form-group">
          <label>Tujuan Mengikuti Beasiswa</label>
          <textarea name="tujuan_beasiswa" class="form-control" required>{{ old('tujuan_beasiswa', $biodata->tujuan_beasiswa ?? '') }}</textarea>
        </div>
        <div class="form-group">
          <label>Rencana Setelah Lulus</label>
          <textarea name="rencana_setelah_lulus" class="form-control" required>{{ old('rencana_setelah_lulus', $biodata->rencana_setelah_lulus ?? '') }}</textarea>
        </div>

        <div class="text-right">
          <button type="submit" class="btn btn-primary mt-3">
            {{ isset($biodata) ? 'Update Biodata' : 'Simpan Biodata' }}
          </button>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection
