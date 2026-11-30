<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Promocode;
use Illuminate\Http\Request;

class PromocodeController extends Controller
{
    public function index()
    {
        return view('admin.promocodes.index', ['promocodes' => Promocode::latest()->get()]);
    }

    public function create()
    {
        return view('admin.promocodes.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'code' => 'required|string|unique:promocodes,code',
            'discount_type' => 'required|in:percent,fixed',
            'discount_value' => 'required|numeric|min:0',
            'expires_at' => 'nullable|date|after:now',
            'usage_limit' => 'nullable|integer|min:1',
            'is_active' => 'boolean',
        ]);

        $data = $request->only(['code', 'discount_type', 'discount_value', 'expires_at', 'usage_limit']);
        $data['code'] = strtoupper($data['code']);
        $data['is_active'] = $request->has('is_active');
        $data['used_count'] = 0;

        Promocode::create($data);
        return redirect()->route('admin.promocodes.index')->with('success', 'Промокод создан');
    }

    public function edit(Promocode $promocode)
    {
        return view('admin.promocodes.edit', compact('promocode'));
    }

    public function update(Request $request, Promocode $promocode)
    {
        $request->validate([
            'code' => 'required|string|unique:promocodes,code,' . $promocode->id,
            'discount_type' => 'required|in:percent,fixed',
            'discount_value' => 'required|numeric|min:0',
            'expires_at' => 'nullable|date',
            'usage_limit' => 'nullable|integer|min:1',
            'is_active' => 'boolean',
        ]);

        $data = $request->only(['code', 'discount_type', 'discount_value', 'expires_at', 'usage_limit']);
        $data['code'] = strtoupper($data['code']);
        $data['is_active'] = $request->has('is_active');

        $promocode->update($data);
        return redirect()->route('admin.promocodes.index')->with('success', 'Промокод обновлён');
    }

    public function destroy(Promocode $promocode)
    {
        $promocode->delete();
        return back()->with('success', 'Промокод удалён');
    }
}
