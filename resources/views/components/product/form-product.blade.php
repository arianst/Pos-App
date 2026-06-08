<div>
    <button type="button" class="{{ $id ? 'btn btn-warning' : 'btn btn-primary' }}" data-toggle="modal"
        data-target="#FormProduct{{ $id ?? '' }}">
        @if ($id)
            <i class="fas fa-edit"></i>
        @else
            Product baru
        @endif
    </button>
    <div class="modal fade" id="FormProduct{{ $id ?? '' }}">
        <form action="{{ route('master-data.produk.store') }}" method="POST">
            @csrf
            <input type="hidden" name="id" value="{{ $id ?? '' }}">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title">{{ $id ? 'Edit Product' : 'Form Product Baru' }}</h4>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="form-group my-1">
                            <label for="nama_produk">Nama Product</label>
                            <input type="text" name="nama_produk" id="nama_produk" class="form-control"
                                value="{{ $id ? $nama_produk : old('nama_produk') }}">
                        </div>
                        <div class="form-group my-1">
                            <label for="">Kategori Produk</label>
                            <select name="kategori_id" id="kategori_id" class="form-control">
                                <option value="">Pilih Kategori</option>
                                @foreach ($kategori as $item)
                                    <option value="{{ $item->id }}"
                                        {{ old('kategori_id', $kategori_id) == $item->id ? 'selected' : '' }}>
                                        {{ $item->nama_kategori }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group my-1">
                            <label for="">Harga Jual</label>
                            <input type="number" name="harga_jual" id="harga_jual" class="form-control"
                                value="{{ $id ? $harga_jual : old('harga_jual') }}">
                        </div>
                        <div class="form-group my-1">
                            <label for="">Harga Beli Pokok</label>
                            <input type="number" name="harga_beli_pokok" id="harga_beli_pokok" class="form-control"
                                value="{{ $id ? $harga_beli_pokok : old('harga_beli_pokok') }}">
                        </div>
                        <div class="form-group my-1">
                            <label for="">Stok persediaan</label>
                            <input type="number" name="stok" id="stok" class="form-control"
                                value="{{ $id ? $stok : old('stok') }}">
                        </div>
                        <div class="form-group my-1">
                            <label for="">Stok Minimal</label>
                            <input type="number" name="stok_minimal" id="stok_minimal" class="form-control"
                                value="{{ $id ? $stok_minimal : old('stok_minimal') }}">
                        </div>
                        <div class="form-group my-1 d-flex flex-column">
                            <div class="align-items-center d-flex">
                                <label for="" class="mr-2">Produk Aktif ?</label>
                                <input type="checkbox" name="is_active" id="is_active"
                                    {{ old('is_active', $id ? $is_active : false) ? 'checked' : '' }}>
                            </div>
                            <small>Jika aktif maka produk akan ditampilkan di halaman utama</small>
                        </div>
                    </div>
                    <div class="modal-footer justify-content-between">
                        <button type="button" class="btn btn-default" data-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Simpan</button>
                    </div>
                </div>
                <!-- /.modal-content -->
            </div>
            <!-- /.modal-dialog -->
        </form>
    </div>
    <!-- /.modal -->
</div>
