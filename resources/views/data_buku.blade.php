    <a href="input_buku">Tambah Data Buku</a>
    <br>
    <table border='1'>
        <tr>
            <td>id buku</td>
            <td>judul_buku</td>
            <td>penulis</td>
            <td>penerbit</td>
            <td>tahun</td>
            <td>stok_buku</td>
            <td>Aksi</td>
        </tr>

         @foreach($buku as $data)
            <tr>
            <td>{{ $data->id_buku }}</td>
            <td>{{ $data->judul_buku}}</td>
            <td>{{ $data->penulis }}</td>
            <td>{{ $data->penerbit }}</td>
            <td>{{ $data->tahun }}</td>
            <td>{{ $data->stok_buku }}</td>
            <td> 
               <form action="{{ route('buku.destroy', $data->id_buku) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" onclick="return confirm('Yakin ingin menghapus?')">Hapus</button>
                </form>

            </td>
    
</tr>

 @endforeach
</table>