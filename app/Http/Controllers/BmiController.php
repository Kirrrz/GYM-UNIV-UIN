<?php

namespace App\Http\Controllers;

use App\Models\BmiRecord;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BmiController extends Controller
{
    public function index(): View
    {
        return view('bmi.index', ['result' => null]);
    }

    public function calculate(Request $request): View
    {
        $validated = $this->validateBmi($request);
        $result = $this->buildResult($validated);

        if (auth()->check()) {
            BmiRecord::create([
                'user_id' => auth()->id(),
                ...$validated,
                'name' => $validated['name'] ?? auth()->user()->name,
                'bmi' => $result['bmi'],
                'category' => $result['category'],
            ]);
        }

        return view('bmi.index', ['result' => $result]);
    }

    public function storeAjax(Request $request): JsonResponse
    {
        $validated = $this->validateBmi($request);
        $result = $this->buildResult($validated);

        if (auth()->check()) {
            BmiRecord::create([
                'user_id' => auth()->id(),
                ...$validated,
                'name' => $validated['name'] ?? auth()->user()->name,
                'bmi' => $result['bmi'],
                'category' => $result['category'],
            ]);
        }

        return response()->json($result);
    }

    private function validateBmi(Request $request): array
    {
        return $request->validate([
            'name' => 'nullable|string|max:120',
            'age' => 'required|integer|min:10|max:90',
            'gender' => 'required|string|max:30',
            'height' => 'required|numeric|min:100|max:250',
            'weight' => 'required|numeric|min:30|max:250',
            'target_weight' => 'required|numeric|min:30|max:250',
            'activity' => 'required|string|max:50',
        ]);
    }

    private function buildResult(array $validated): array
    {
        $heightMeter = $validated['height'] / 100;
        $bmi = round($validated['weight'] / ($heightMeter * $heightMeter), 1);

        [$category, $recommendation, $color] = $this->recommendation($bmi);
        $minWeight = round(18.5 * $heightMeter * $heightMeter, 1);
        $maxWeight = round(24.9 * $heightMeter * $heightMeter, 1);
        $training = $bmi >= 25
            ? 'Kardio 25 menit 3-4x/minggu, latihan beban full-body, dan jalan kaki harian.'
            : 'Latihan beban progresif 3x/minggu, kardio ringan, dan peregangan setelah latihan.';
        $nutrition = $bmi < 18.5
            ? 'Tambah porsi protein, karbohidrat kompleks, kacang, telur, dan susu sesuai toleransi.'
            : 'Jaga protein, sayur, buah, air putih, serta kurangi minuman manis dan gorengan.';

        return compact('bmi', 'category', 'recommendation', 'color', 'minWeight', 'maxWeight', 'training', 'nutrition') + $validated;
    }

    private function recommendation(float $bmi): array
    {
        if ($bmi < 18.5) {
            return ['Kurus', 'Fokus pada surplus kalori sehat dan latihan beban bertahap.', 'warning'];
        }

        if ($bmi < 25) {
            return ['Normal', 'Pertahankan pola makan seimbang dan olahraga 3-4 kali seminggu.', 'success'];
        }

        if ($bmi < 30) {
            return ['Kelebihan berat', 'Tambahkan kardio ringan, kontrol kalori, dan evaluasi progres rutin.', 'warning'];
        }

        return ['Obesitas', 'Konsultasikan dengan instruktur atau tenaga kesehatan sebelum latihan berat.', 'danger'];
    }
}
