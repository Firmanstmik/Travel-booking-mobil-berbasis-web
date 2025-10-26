<?php

namespace App\Http\Controllers\back;

use App\Http\Controllers\Controller;
use App\Models\Faq;
use Illuminate\Http\Request;

class FaqController extends Controller
{

    public function index()
    {
        $faqs = Faq::all(); // Mendapatkan semua data FAQ
        return view('back.faqs.index', compact('faqs'));
    }
    public function create()
    {
        return view('back.faqs.create');
    }

    // Menyimpan FAQ baru
    public function store(Request $request)
    {
        $request->validate([
            'question' => 'required|string|max:255',
            'answer' => 'required|string',
        ]);

        Faq::create([
            'question' => $request->question,
            'answer' => $request->answer,
        ]);

        return redirect()->route('faqs.index')->with('success', 'FAQ created successfully!');
    }

    // Menampilkan halaman edit
    public function edit(Faq $faq)
    {
        return view('back.faqs.edit', compact('faq'));
    }

    // Memperbarui data FAQ
    public function update(Request $request, Faq $faq)
    {
        $request->validate([
            'question' => 'required|string|max:255',
            'answer' => 'required|string',
        ]);

        $faq->update([
            'question' => $request->question,
            'answer' => $request->answer,
        ]);

        return redirect()->route('faqs.index')->with('success', 'FAQ updated successfully!');
    }

    // Menghapus FAQ
    public function destroy(Faq $faq)
    {
        $faq->delete();

        return redirect()->route('faqs.index')->with('success', 'FAQ deleted successfully!');
    }
}

