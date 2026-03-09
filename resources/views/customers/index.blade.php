<h2>Halaman Customers</h2>
<a href="{{route('customers.create')}}">Tambah Customer</a>
<form action="{{route('customers.index')}}" method="GET">
    <input type="text" name="customer_name" placeholder="Nama Customer" value="{{Request('customer_name')}}">
    <button>Cari Data</button>
</form>
<table border="1">
    <thead>
        <tr>
            <th>ID</th>
            <th>Customer Code</th>
            <th>Customer Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Address</th>
            <th>City</th>
            <th>Province</th>
            <th>Postal Code</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach($customers as $customer)
        <tr>
            <td>{{ $customer->id }}</td>
            <td>{{ $customer->customer_code }}</td>
            <td>{{ $customer->customer_name }}</td>
            <td>{{ $customer->email }}</td>
            <td>{{ $customer->phone }}</td>
            <td>{{ $customer->address }}</td>
            <td>{{ $customer->city }}</td>
            <td>{{ $customer->province }}</td>
            <td>{{ $customer->postal_code }}</td>
            <td>{{ $customer->status == 1 ? 'Aktif' : 'Non Aktif' }}</td>
            <td>
                <a href="{{ route('customers.edit', $customer->id) }}" class="btn btn-sm btn-warning">Edit</a>
                <form action="{{ route('customers.destroy', $customer->id) }}" method="POST" style="display: inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus customer ini?')">Delete</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
