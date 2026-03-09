<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function index()
    {
        $search = request('customer_name');
        $customers = Customer::when($search, function ($query, $search) {
            return $query->where('customer_name', 'LIKE', "%$search%");
        })->get();
        return view('customers.index', compact('customers'));
    }

    public function create()
    {
        return view('customers.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'customer_code' => 'required|max:6',
            'customer_name' => 'required',
            'email' => 'required|email',
            'phone' => 'required',
            'address' => 'required',
            'city' => 'required',
            'province' => 'required',
            'postal_code' => 'required',
        ],[
            'customer_code.required' => 'Kode Customer Wajib Diiisi',
            'customer_code.max' => 'kode customer maksimal 6 karakter',
            'customer_name.required' => 'Nama Customer Wajib Diiisi',
            'email.required' => 'Email Wajib Diiisi',
            'email.email' => 'Email harus berupa alamat email yang valid',
            'phone.required' => 'Nomor Telepon Wajib Diiisi',
            'address.required' => 'Alamat Wajib Diiisi',
            'city.required' => 'Kota Wajib Diiisi',
            'province.required' => 'Province Wajib Diiisi',
            'postal_code.required' => 'Kode Pos Wajib Diiisi',
        ]);
        $store = Customer::create($request->all());
        if ($store) {
            return redirect()->route('customers.index')->with('success', 'Data berhasil disimpan');
        } else {
            echo "data gagal disimpan";
        }
    }


    public function edit($id)
    {
        $customer = Customer::find($id);
        return view('customers.edit', compact('customer'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'customer_code' => 'required|max:6',
            'customer_name' => 'required',
            'email' => 'required|email',
            'phone' => 'required',
            'address' => 'required',
            'city' => 'required',
            'province' => 'required',
            'postal_code' => 'required',
        ],[
            'customer_code.required' => 'Kode Customer Wajib Diiisi',
            'customer_code.max' => 'kode customer maksimal 6 karakter',
            'customer_name.required' => 'Nama Customer Wajib Diiisi',
            'email.required' => 'Email Wajib Diiisi',
            'email.email' => 'Email harus berupa alamat email yang valid',
            'phone.required' => 'Nomor Telepon Wajib Diiisi',
            'address.required' => 'Alamat Wajib Diiisi',
            'city.required' => 'Kota Wajib Diiisi',
            'province.required' => 'Province Wajib Diiisi',
            'postal_code.required' => 'Kode Pos Wajib Diiisi',
        ]);
        $customer = Customer::find($id);
        $update = $customer->update($request->all());
        if ($update) {
            return redirect()->route('customers.index')->with('success', 'Data berhasil diupdate');
        } else {
            echo "data gagal diupdate";
        }
    }

    public function destroy($id)
    {
        $customer = Customer::find($id);
        $delete = $customer->delete();
        if ($delete) {
            return redirect()->route('customers.index')->with('success', 'Data berhasil dihapus');
        } else {
            echo "data gagal dihapus";
        }
    }
}
