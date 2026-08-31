<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\LinkEcom;
use Illuminate\Http\Request;

class LinkEcomController extends Controller
{
    public function index()
    {
        $linkEcoms = LinkEcom::latest()->paginate(10);
        return view('backend.dashboard.link_ecom.index', compact('linkEcoms'));
    }

    public function create()
    {
        return view('backend.dashboard.link_ecom.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama'              => 'required|string|max:255',
            'link'              => 'required|url|max:255',
            'deskripsi_singkat' => 'nullable|string|max:500',
        ]);

        LinkEcom::create($validated);

        return redirect()->route('dashboard.link-ecom.index')
                         ->with('success', 'Link E-commerce berhasil ditambahkan.');
    }

    public function edit(LinkEcom $linkEcom)
    {
        return view('backend.dashboard.link_ecom.edit', compact('linkEcom'));
    }

    public function update(Request $request, LinkEcom $linkEcom)
    {
        $validated = $request->validate([
            'nama'              => 'required|string|max:255',
            'link'              => 'required|url|max:255',
            'deskripsi_singkat' => 'nullable|string|max:500',
        ]);

        $linkEcom->update($validated);

        return redirect()->route('dashboard.link-ecom.index')
                         ->with('success', 'Link E-commerce berhasil diperbarui.');
    }

    public function destroy(LinkEcom $linkEcom)
    {
        $linkEcom->delete();

        return redirect()->route('dashboard.link-ecom.index')
                         ->with('success', 'Link E-commerce berhasil dihapus.');
    }
}