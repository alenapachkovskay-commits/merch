<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Download;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DownloadController extends Controller
{
    public function index()
    {
        return view('admin.downloads.index', ['downloads' => Download::all()]);
    }

    public function create()
    {
        return view('admin.downloads.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'file' => 'required|file|max:10240',
        ]);

        $path = $request->file('file')->store('downloads', 'public');

        Download::create([
            'title' => $request->title,
            'file_path' => $path,
        ]);

        return redirect()->route('admin.downloads.index')->with('success', 'Файл добавлен');
    }

    public function edit(Download $download)
    {
        return view('admin.downloads.edit', compact('download'));
    }

    public function update(Request $request, Download $download)
    {
        $request->validate(['title' => 'required']);

        if ($request->hasFile('file')) {
            Storage::disk('public')->delete($download->file_path);
            $download->file_path = $request->file('file')->store('downloads', 'public');
        }

        $download->update(['title' => $request->title]);
        return redirect()->route('admin.downloads.index')->with('success', 'Обновлено');
    }

    public function destroy(Download $download)
    {
        Storage::disk('public')->delete($download->file_path);
        $download->delete();
        return back()->with('success', 'Удалено');
    }
}
