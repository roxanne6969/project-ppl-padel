<?php

namespace App\Http\Controllers;

use App\Models\Promo;
use Illuminate\Http\Request;

class PromoController extends Controller
{
    public function store(Request $request)
    {
        $request->merge([
            'code' => strtoupper(trim((string) $request->input('code'))),
        ]);

        $validated = $request->validate([
            'code'                => ['required', 'string', 'max:255', 'unique:promos,code'],
            'discount_percentage' => ['required', 'integer', 'min:1', 'max:100'],
            'is_active'           => ['nullable'],
        ], [
            'code.required' => 'Kode promo wajib diisi.',
            'code.unique' => 'Kode promo sudah terdaftar.',
            'discount_percentage.required' => 'Persentase diskon wajib diisi.',
            'discount_percentage.min' => 'Diskon minimal 1%.',
            'discount_percentage.max' => 'Diskon maksimal 100%.',
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        Promo::create($validated);

        return back()->with('success', 'Kode promo berhasil ditambahkan.');
    }

    public function update(Request $request, Promo $promo)
    {
        $request->merge([
            'code' => strtoupper(trim((string) $request->input('code'))),
        ]);

        $validated = $request->validate([
            'code'                => ['required', 'string', 'max:255', 'unique:promos,code,' . $promo->id],
            'discount_percentage' => ['required', 'integer', 'min:1', 'max:100'],
            'is_active'           => ['nullable'],
        ], [
            'code.required' => 'Kode promo wajib diisi.',
            'code.unique' => 'Kode promo sudah terdaftar.',
            'discount_percentage.required' => 'Persentase diskon wajib diisi.',
            'discount_percentage.min' => 'Diskon minimal 1%.',
            'discount_percentage.max' => 'Diskon maksimal 100%.',
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        $promo->update($validated);

        return back()->with('success', 'Kode promo berhasil diperbarui.');
    }

    public function destroy(Promo $promo)
    {
        $promo->delete();
        return back()->with('success', 'Kode promo berhasil dihapus.');
    }

    public function check(Request $request)
    {
        $code = $request->query('code');

        if (!$code) {
            return response()->json(['valid' => false, 'message' => 'Kode promo tidak diberikan.']);
        }

        $promo = Promo::where('code', strtoupper($code))->where('is_active', true)->first();

        if ($promo) {
            return response()->json([
                'valid'               => true,
                'discount_percentage' => $promo->discount_percentage,
            ]);
        }

        return response()->json(['valid' => false, 'message' => 'Kode promo tidak valid atau sudah tidak aktif.']);
    }
}
