<?php

namespace App\Http\Controllers;

use App\Models\Withdraw;
use Illuminate\Http\Request;

class WithdrawController extends Controller
{

    public function index() {
        $withdraws = Withdraw::all();
        return view('bank.withdraw.index', compact('withdraws'));
    }

    public function withdraw () {
        return view('bank.withdraw.withdraw');
    }

    public function save(Request $request) {
        $validated = $request->validate([
            'account_number' => ['required', 'numeric' ],
            'withdrawal_amount' => ['required', 'numeric'],
        ]);
        Withdraw::create($request->all());
        return redirect('/withdraw');
    }

    public function delete($id) {
        $withdraw = Withdraw::find($id);
        $withdraw->delete();
        return redirect('/withdraw');
    }
    
    public function edit($id) {
        $withdraw = Withdraw::find($id);
        return view('bank.withdraw.edit', ['withdraw' => $withdraw]);
    }

    public function update(Request $request, $id) {
        $validated = $request->validate([
            'account_number' => ['required', 'numeric' ],
            'withdrawal_amount' => ['required', 'numeric'],
        ]);
        Withdraw::where('id', $id)->update($request->except('_token', '_method'));
        return redirect('/withdraw');
    }
    
}
