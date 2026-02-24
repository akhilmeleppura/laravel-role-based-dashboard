<?php
namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Entry;

class EntryController extends Controller
{
    public function index()
    {
        $entries = Entry::all();
        return view('client.entries.index', compact('entries'));
    }
}