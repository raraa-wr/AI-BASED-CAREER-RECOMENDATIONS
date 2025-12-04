<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CareerInput;

class CareerController extends Controller
{
    // Menampilkan form
    public function index()
    {
        return view('career.form');
    }

    // Menyimpan data user
    public function store(Request $request)
    {
        $request->validate([
            'age' => 'required|numeric',
            'interest' => 'required',
            'skills' => 'required',
            'favorite_subject' => 'required'
        ]);

        CareerInput::create([
            'age' => $request->age,
            'interest' => $request->interest,
            'skills' => $request->skills,
            'favorite_subject' => $request->favorite_subject,
        ]);

        return redirect()->back()->with('success', 'Data berhasil disimpan!');
    }

    // Rekomendasi karir
    public function recommend(Request $request)
    {
        $interest = array_sum($request->interest) / count($request->interest);
        $personality = array_sum($request->personality) / count($request->personality);
        $skill = array_sum($request->skill) / count($request->skill);

        // load dataset
        $careers = include(app_path('data/careers.php'));

        // hitung score
        foreach ($careers as &$career) {
            $career['score'] =
                (0.4 * $interest * $career['interest'] / 100) +
                (0.3 * $personality * $career['personality'] / 100) +
                (0.3 * $skill * $career['skill'] / 100);
        }

        // sort
        usort($careers, fn($a, $b) => $b['score'] <=> $a['score']);

        return view('career.result', compact('careers'));
    }
}
