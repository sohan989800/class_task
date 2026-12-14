<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;

class CustomerController extends Controller
{

    public function index() {
        $customers = Customer::all();
        return view('bank.customer.index', compact('customers'));
    }

    public function create() {
        return view('bank.customer.create');
    }

    public function save(Request $request) {
        $validated = $request->validate([
            'customer_name' => ['required', 'string', 'max:100' ],
            'number' => ['required', 'string', 'max:20'],
            'address' => ['required','string', 'max:100' ],
        ]);
        Customer::create($request->all());
        return redirect('/customers');
    }

    public function delete($id) {
        
        Customer::where('id', $id)->delete();
        
        // $customer = Customer::find($id);
        // $customer->delete();

        return redirect('/customers');
    }

    public function edit(Request $request, $id) {
        $customer = Customer::find($id);
        return view('bank.customer.edit', ['customer' => $customer]); 
    }

    public function update(Request $request, $id) {
        $validated = $request->validate([
            'customer_name' => ['required', 'string', 'max:100' ],
            'number' => ['required', 'string', 'max:20'],
            'address' => ['required','string', 'max:100' ],
        ]);
        Customer::where('id', $id)->update($request->except('_token', '_method'));
        return redirect('/customers');
    }
}
