<body>
    <h2>Tambah Data Buku</h2>

    <form action="simpan_buku" method="POST">
        @csrf

        <div>
            <label for="judul_buku">Judul Buku</label>
            <input type="text" name="judul_buku" id="judul_buku" maxlength="200" minlength="2" required>
        </div>
        
        <div>
            <label for="penulis">Penulis</label>
            <input type="text" name="penulis" id="penulis" maxlength="200" minlength="1" required>
        </div>

        <div>
            <label for="penerbit">Penerbit</label>
            <input type="text" name="penerbit" id="penerbit" maxlength="200" minlength="1" required>
        </div>

        <div>
            <label for="tahun">Tahun</label>
            <input type="date" name="tahun" id="tahun" min="1900" max="{{ date('Y') }}" required>
        </div>

        <div>
            <label for="stok_buku">Stok Buku</label>
            <input type="number" name="stok_buku" id="stok_buku" min="0" required>
        </div>

        <div>
            <button type="submit">Simpan</button>
             <button type="submit">Hapus</button>
        </div>
    </form>
</body>
