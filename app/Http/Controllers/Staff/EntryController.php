<?php
namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Entry;
use Illuminate\Http\Request;

class EntryController extends Controller
{
    public function index()
    {
        $entries = Entry::where('staff_id', auth()->id())->get();
        return view('staff.entries.index', compact('entries'));
    }

    public function edit($id)
    {
        $entry = Entry::where('staff_id', auth()->id())->findOrFail($id);
        return view('staff.entries.edit', compact('entry'));
    }

    public function update(Request $request, $id)
    {
        $request->validate(['image' => 'required|image|max:2048']);
        $entry = Entry::where('staff_id', auth()->id())->findOrFail($id);
        
        // Windows compatible file storage
        $path = $request->file('image')->store('entries', 'public');
        
        $entry->update(['image_path' => $path]);
        return redirect()->route('staff.entries.index');
    }
}