<?php

namespace App\Http\Controllers;

use App\Models\Court;
use Illuminate\Http\Request;

class CourtController extends Controller
{
    public function updatePrice(Request $request, Court $court)
    {
        $validated = $request->validate([
            'price_per_hour' => ['required', 'integer', 'min:1000', 'max:100000000'],
        ], [
            'price_per_hour.required' => 'Harga per jam wajib diisi.',
            'price_per_hour.integer' => 'Harga per jam harus berupa angka bulat.',
            'price_per_hour.min' => 'Harga per jam minimal Rp 1.000.',
            'price_per_hour.max' => 'Harga per jam maksimal Rp 100.000.000.',
        ]);

        $court->update([
            'price_per_hour' => (int) $validated['price_per_hour'],
        ]);

        return back()->with(
            'success',
            "Harga {$court->name} berhasil diperbarui menjadi Rp ".number_format($court->price_per_hour, 0, ',', '.').' / jam.'
        );
    }
}
