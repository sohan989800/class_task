<?php

namespace App\Http\Controllers;

use App\Models\Deposit;
use Illuminate\Http\Request;

class DepositController extends Controller
{

    public function index() {
        $deposits = Deposit::all();
        return view('bank.deposit.index', compact('deposits'));
    }

    public function deposit() {
        return view('bank.deposit.deposit');
    }

    public function save(Request  $request) {
        Deposit::create($request->all());
        return redirect('/deposit');
    }

    public function delete($id) {
        $deposit = Deposit::find($id);
        $deposit->delete();
        return redirect('/deposit');
    }

    public function edit($id) {
        $deposit = Deposit::find($id);
        return view('bank.deposit.edit', ['deposit' => $deposit]);
    }

    public function update(Request $request, $id) {
        Deposit::where('id', $id)->update($request->except('_token', '_method'));
        return redirect('/deposit');
    }
}
