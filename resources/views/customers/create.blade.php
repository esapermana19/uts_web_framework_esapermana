<h2>Halaman Tambah Customer</h2>
<form action="{{ route('customers.store') }}" method="POST">
    @csrf

    <label for="customer_code">Kode Customer</label>
    <input type="text" id="customer_code" name="customer_code" placeholder="CS-001">
    @error('customer_code')
        <span style="color: red">{{ $message }}</span>
    @enderror
    <br>

    <label for="customer_name">Nama Customer</label>
    <input type="text" id="customer_name" name="customer_name" placeholder="Nama Customer">
    @error('customer_name')
        <span style="color: red">{{ $message }}</span>
    @enderror
    <br>

    <label for="email">Email Customer</label>
    <input type="email" id="email" name="email" placeholder="Email Customer">
    @error('email')
        <span style="color: red">{{ $message }}</span>
    @enderror
    <br>

    <label for="phone">No. Telepon</label>
    <input type="text" id="phone" name="phone" placeholder="No. Telepon">
    @error('phone')
        <span style="color: red">{{ $message }}</span>
    @enderror
    <br>

    <label for="address">Alamat</label>
    <textarea id="address" name="address" placeholder="Alamat Customer"></textarea>
    @error('address')
        <span style="color: red">{{ $message }}</span>
    @enderror
    <br>

    <label for="city">Kota</label>
    <input type="text" id="city" name="city" placeholder="Kota">
    @error('city')
        <span style="color: red">{{ $message }}</span>
    @enderror
    <br>

    <label for="province">Provinsi</label>
    <input type="text" id="province" name="province" placeholder="Provinsi">
    @error('province')
        <span style="color: red">{{ $message }}</span>
    @enderror
    <br>

    <label for="postal_code">Kode Pos</label>
    <input type="text" id="postal_code" name="postal_code" placeholder="Kode Pos">
    @error('postal_code')
        <span style="color: red">{{ $message }}</span>
    @enderror
    <br>

    <label for="status">Status</label>
    <select name="status" id="status">
        <option value="1">Aktif</option>
        <option value="0">Tidak Aktif</option>
    </select>
    <br>

    <button type="submit">Simpan</button>
</form>
