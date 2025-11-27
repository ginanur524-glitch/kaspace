<!-- INTERNAL CSS (boleh taruh di 1x saja di layout, atau di sini) -->
<style>
    /* Header Modal warna merah pastel */
    .modal-header.custom-delete-header {
        background-color: #F08787 !important;
        color: white !important;
    }

    /* Tombol Hapus warna merah pastel */
    .btn-delete-custom {
        background-color: #F08787 !important;
        border-color: #F08787 !important;
        color: white !important;
    }

    .btn-delete-custom:hover {
        background-color: #d66f6f !important;
        border-color: #d66f6f !important;
    }
</style>

<!-- Modal Delete Pemasukan -->
<div class="modal fade" id="modalDelete{{ $item->id }}" tabindex="-1" role="dialog" aria-labelledby="modalLabel{{ $item->id }}" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">

      <!-- Header -->
      <div class="modal-header custom-delete-header">
        <h5 class="modal-title" id="modalLabel{{ $item->id }}">Hapus Data Pemasukan</h5>
        <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>

      <!-- Body -->
      <div class="modal-body">
        <p>Apakah kamu yakin ingin menghapus data berikut?</p>
        <ul>
          <li><strong>Nama Siswa:</strong> {{ $item->nama_siswa }}</li>
          <li><strong>Jumlah:</strong> Rp {{ number_format($item->jumlah, 0, ',', '.') }}</li>
          <li><strong>Metode Pembayaran:</strong> {{ $item->metode_pembayaran }}</li>
          <li><strong>Tanggal:</strong> {{ $item->tanggal }}</li>
        </ul>
      </div>

      <!-- Footer -->
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>

        <form action="{{ route('pemasukan.destroy', $item->id) }}" method="POST">
          @csrf
          @method('DELETE')
          <button type="submit" class="btn btn-delete-custom">Hapus</button>
        </form>
      </div>

    </div>
  </div>
</div>
