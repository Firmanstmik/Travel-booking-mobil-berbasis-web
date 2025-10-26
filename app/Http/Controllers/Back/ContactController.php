<?php

namespace App\Http\Controllers\Back;

use App\Http\Controllers\Controller;
use App\Models\Contact;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function index()
    {
        // Mendapatkan semua data kontak dari database
        $contacts = Contact::all();

        // Mengirim data kontak ke view
        return view('back.contacts.index', compact('contacts'));
    }
    public function destroy($id)
    {
        // Mencari kontak berdasarkan ID
        $contact = Contact::findOrFail($id);

        // Menghapus kontak
        $contact->delete();

        // Mengarahkan kembali dengan pesan sukses
        return redirect()->route('contacts.index')->with('success', 'Contact deleted successfully.');
    }
}
