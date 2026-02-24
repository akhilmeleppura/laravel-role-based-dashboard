<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Entry;
use App\Models\User;
use Illuminate\Http\Request;

class EntryController extends Controller
{
    public function index()
    {
        $entries = Entry::all();
        return view('admin.entries.index', compact('entries'));
    }

    public function create()
    {
        $staffMembers = User::where('role', 'staff')->get();
        return view('admin.entries.create', compact('staffMembers'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email',
            'amount' => 'required|numeric',
            'staff_id' => 'required|exists:users,id'
        ]);

        Entry::create($request->all());
        return redirect()->route('admin.entries.index');
    }
}