<?php

namespace App\Livewire;

use App\Models\DetailUser;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Livewire\Component;
use Livewire\WithFileUploads;

class RegisterForm extends Component
{
    use WithFileUploads;
    // Data Akun (Model User)
    public ?string $name = null;
    public ?string $email = null;
    public ?string $password = null; // Wajib diisi saat daftar

    // Data Posisi
    public ?string $position = null;

    // Data pribadi
    public ?string $phone = null;
    public ?string $address = null;

    // Data pendidikan
    public ?string $pendidikan = null;
    public ?string $institusi = null;
    public ?string $semester = null;

    // Preferensi magang
    public ?string $preferensi_kerja = null;
    public ?string $start_date = null;
    public ?string $end_date = null;

    // Keahlian
    public ?string $Skills = null;
    public ?string $Prestasi = null;
    public ?string $Project = null;
    public $file = null;

    public bool $successMessageVisible = false;

    protected function rules(): array
    {
        return [
            // Validasi User Baru
            'name'             => ['required', 'string', 'max:255'],
            'email'            => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password'         => ['required', 'string', 'min:8'],

            // Validasi DetailUser
            'position'         => ['nullable', 'string', 'max:255'],
            'phone'            => ['nullable', 'string', 'max:20'],
            'address'          => ['nullable', 'string', 'max:255'],
            'pendidikan'       => ['nullable', 'string', 'max:255'],
            'institusi'        => ['nullable', 'string', 'max:255'],
            'semester'         => ['nullable', 'string', 'max:10'],
            'preferensi_kerja' => ['nullable', 'in:WFH,WFO,Keduanya'],
            'start_date'       => ['nullable', 'date'],
            'end_date'         => ['nullable', 'date', 'after_or_equal:start_date'],
            'Skills'           => ['nullable', 'string'],
            'Prestasi'         => ['nullable', 'string'],
            'Project'          => ['nullable', 'string'],
            'file'             => ['required', 'file', 'mimes:pdf,doc,docx,zip', 'max:2048'],
        ];
    }

    protected function messages(): array
    {
        return [
            'end_date.after_or_equal' => 'Tanggal selesai tidak boleh sebelum tanggal mulai.',
            'email.unique'            => 'Email ini sudah terdaftar, silakan gunakan email lain.',
            'file.mimes'              => 'File harus berupa PDF, DOC, DOCX, atau ZIP.',
            'file.max'                => 'Ukuran file tidak boleh lebih dari 2MB.',
        ];
    }
    public function save()
    {
        $validated = $this->validate();

        $user = User::create([
            'name'     => $this->name,
            'email'    => $this->email,
            'password' => Hash::make($this->password),
            'status'   => 'pending',
        ]);

        unset($validated['name'], $validated['email'], $validated['password'], $validated['file']);

        $validated['user_id'] = $user->id;

        $detailUser = DetailUser::create($validated);

        $detailUser->addMedia($this->file->getRealPath())
            ->usingFileName($this->file->getClientOriginalName())
            ->toMediaCollection('cv');

        return redirect()->route('registration-submitted');
    }

    public function render()
    {
        return view('livewire.register-form');
    }
}