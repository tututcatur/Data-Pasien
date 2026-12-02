<?php

namespace App\Http\Controllers;

use App\Http\Requests\PatientRequest;
use App\Rules\ValidNik;
use App\Models\Patient;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PatientController extends Controller
{
    // Menampilkan seluruh data pasien
    public function index()
    {
        $patients = Patient::latest()->get();

        return view('patients.index', compact('patients'));
    }

    // Menampilkan form tambah pasien
    public function create()
    {
        return view('patients.create');
    }

    // Menyimpan data pasien baru
    public function store(Request $request)
    {
    $validated = $request->validate([
        'nik' => ['required', 'unique:patients,nik', new ValidNik],
        'name' => 'required|string|max:255',
        'address' => 'required|string',
        'date_of_birth' => 'required|date|before_or_equal:today',
        'gender' => 'required|in:L,P',
        'phone_number' => 'required|string|max:20',
    ], [
        'nik.required' => 'NIK wajib diisi.',
        'nik.unique' => 'NIK sudah terdaftar.',
        'name.required' => 'Nama pasien wajib diisi.',
        'address.required' => 'Alamat wajib diisi.',
        'date_of_birth.required' => 'Tanggal lahir wajib diisi.',
        'date_of_birth.before_or_equal' => 'Tanggal lahir tidak boleh melebihi hari ini.',
        'gender.required' => 'Jenis kelamin wajib dipilih.',
        'gender.in' => 'Jenis kelamin harus L atau P.',
        'phone_number.required' => 'Nomor telepon wajib diisi.',
    ]);

    Patient::create($validated);

    return redirect()->route('patients.index')
        ->with('success', 'Data pasien berhasil ditambahkan.');
    }

    // Menampilkan detail pasien
    public function show(string $id)
    {
        $patient = Patient::findOrFail($id);

        return view('patients.show', compact('patient'));
    }

    // Menampilkan form edit pasien
    public function edit(string $id)
    {
        $patient = Patient::findOrFail($id);

        return view('patients.edit', compact('patient'));
    }

    // Memperbarui data pasien
    public function update(PatientRequest $request, string $id)
    {
    $patient = Patient::findOrFail($id);

    $patient->update($request->validated());

    return redirect()->route('patients.index')
        ->with('success', 'Data pasien berhasil diperbarui.');
    }

    // Menghapus data pasien
    public function destroy(string $id)
    {
        $patient = Patient::findOrFail($id);
        $patient->delete();

        return redirect()->route('patients.index')
            ->with('success', 'Data pasien berhasil dihapus.');
    }
}