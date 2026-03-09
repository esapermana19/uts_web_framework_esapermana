<h2>Halaman Edit Customer</h2>
<form action="{{ route('customers.update', $customer->id) }}" method="POST">
    @csrf
    @method('PUT')
    <div>
        <label for="customer_code">Customer Code:</label>
        <input type="text" id="customer_code" name="customer_code" value="{{ $customer->customer_code }}" required>
    </div>
    <div>
        <label for="customer_name">Customer Name:</label>
        <input type="text" id="customer_name" name="customer_name" value="{{ $customer->customer_name }}" required>
    </div>
    <div>
        <label for="email">Email:</label>
        <input type="email" id="email" name="email" value="{{ $customer->email }}" required>
    </div>
    <div>
        <label for="phone">Phone:</label>
        <input type="text" id="phone" name="phone" value="{{ $customer->phone }}" required>
    </div>
    <div>
        <label for="address">Address:</label>
        <textarea id="address" name="address" required>{{ $customer->address }}</textarea>
    </div>
    <div>
        <label for="city">City:</label>
        <input type="text" id="city" name="city" value="{{ $customer->city }}" required>
    </div>
    <div>
        <label for="province">Province:</label>
        <input type="text" id="province" name="province" value="{{ $customer->province }}" required>
    </div>
    <div>
        <label for="postal_code">Postal Code:</label>
        <input type="text" id="postal_code" name="postal_code" value="{{ $customer->postal_code }}" required>
    </div>
    <div>
        <label for="status">Status:</label>
        <select id="status" name="status">
            <option value="1" {{ $customer->status == 1 ? 'selected' : '' }}>Active</option>
            <option value="0" {{ $customer->status == 0 ? 'selected' : '' }}>Inactive</option>
        </select>
    </div>
    <button type="submit">Simpan</button>
