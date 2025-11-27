

<!-- Modal Delete Pengeluaran -->
<div class="modal fade" id="modalDelete{{ $item->id }}" tabindex="-1" role="dialog" aria-labelledby="modalLabel{{ $item->id }}" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header bg-danger text-white">
        <h5 class="modal-title" id="modalLabel{{ $item->id }}">Hapus Data Pengeluaran</h5>
        <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>

      <div class="modal-body">
        <p>Apakah kamu yakin ingin menghapus data berikut ?</p>
        <ul>
          <li><strong>Nama Pengeluaran:</strong> {{ $item->nama_pengeluaran }}</li>
          <li><strong>Jumlah:</strong> Rp {{ number_format($item->jumlah, 0, ',', '.') }}</li>
          <li><strong>Tanggal:</strong> {{ $item->tanggal }}</li>
          @if($item->bukti)
            <li><strong>Bukti:</strong>
              <a href="{{ asset('storage/'.$item->bukti) }}" target="_blank" class="text-primary">
                Lihat Bukti
              </a>
            </li>
          @endif
        </ul>
      </div>

      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
        <form action="{{ route('pengeluaran.destroy', $item->id) }}" method="POST">
          @csrf
          @method('DELETE')
          <button type="submit" class="btn btn-danger">Hapus</button>
        </form>
      </div>
    </div>
  </div>
</div>
