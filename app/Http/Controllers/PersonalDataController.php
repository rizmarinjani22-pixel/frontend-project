<?php

namespace App\Http\Controllers;

use App\Models\PersonalData;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PersonalDataController extends Controller
{
    public function index()
    {
        // Ambil data dari database
        $personalData = PersonalData::first();

        // Jika database masih kosong → isi default data kamu
        if (!$personalData) {
            $personalData = PersonalData::create([
                'name' => 'Rizma Rinjani',
                'title' => 'Mahasiswa Automation Engineering',
                'email' => 'rizmarinjani22@gmail.com',
                'phone' => '082120833362',
                'address' => 'Jl. Bukanagara No.19',
                'birth_date' => '22 Januari 2006',
                'nationality' => 'Indonesia',
                'linkedin' => 'linkedin.com/in/rizmarinjani',
                'github' => 'github.com/rizmarinjani',
                'summary' => 'Mahasiswa Automation Engineering di Polman Bandung yang tertarik pada desain digital, UI/UX, dan pengembangan teknologi manufaktur. Mampu bekerja dalam tim, memiliki kreativitas dalam desain, serta aktif mempelajari teknologi baru untuk mendukung dunia industri dan rekayasa sistem.',
            ]);
        }

        // DATA TAMBAHAN (ARRAY)
        $skills = [
            'Figma',
            'Canva',
            'UI/UX Design (Dasar)',
            'Basic Office Tools'
        ];

        $experience = [
            [
                'position' => 'Peserta Proyek Akademik',
                'company' => 'Polman Bandung',
                'period' => '2024 - Sekarang',
                'description' => 'Terlibat dalam proyek akademik terkait desain sistem dan pembuatan dokumen UI dengan Figma.'
            ]
        ];

        $education = [
            [
                'degree' => 'Automation Engineering',
                'institution' => 'Politeknik Manufaktur Bandung',
                'period' => '2024 - 2028',
                'description' => 'Fokus pada otomasi, sistem kontrol, embedded system, dan teknologi manufaktur.'
            ]
        ];

        // Gabungkan database object ke array
        $data = $personalData->toArray();
        $data['skills'] = $skills;
        $data['experience'] = $experience;
        $data['education'] = $education;

        return view('personal-data.index', ['personalData' => $data]);
    }

    // FORM EDIT PROFILE
    public function edit()
    {
        $personalData = PersonalData::first();
        return view('edit', compact('personalData'));
    }

    // UPDATE PROFILE
    public function update(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $data = PersonalData::first() ?? new PersonalData();

        // Upload Foto Baru
        if ($request->hasFile('photo')) {
            if ($data->photo_path && Storage::exists('public/' . $data->photo_path)) {
                Storage::delete('public/' . $data->photo_path);
            }

            $path = $request->file('photo')->store('photos', 'public');
            $data->photo_path = $path;
        }

        // Update Data
        $data->name = $request->name;
        $data->title = $request->title;
        $data->email = $request->email;
        $data->summary = $request->summary;
        $data->phone = $request->phone;
        $data->address = $request->address;
        $data->birth_date = $request->birth_date;
        $data->nationality = $request->nationality;
        $data->linkedin = $request->linkedin;
        $data->github = $request->github;

        $data->save();

        return redirect()->route('home')->with('success', 'Data berhasil diupdate!');
    }
}
