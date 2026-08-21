<section>
    <header>
        <h2 class="text-sm font-bold text-gray-900">
            Informasi Profil
        </h2>

        <p class="mt-1 text-xs font-medium text-gray-500">
            Perbarui informasi profil dan alamat email akun Anda.
        </p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    @php
        $isStudent = $user->hasRole('student');
        $isTeacher = $user->hasRole('teacher');
        $student = $user->student;
        $teacher = $user->teacher;
    @endphp

    <form method="post" action="{{ route('profile.update') }}" class="mt-6 space-y-6">
        @csrf
        @method('patch')

        @if ($isStudent)
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <x-input-label for="nis" value="NIS" />
                    <x-text-input id="nis" name="nis" type="text" class="mt-1 block w-full rounded-xl border-gray-200 text-xs" :value="old('nis', $student?->nis)" autocomplete="off" />
                    <x-input-error class="mt-2" :messages="$errors->get('nis')" />
                </div>

                <div>
                    <x-input-label for="nisn" value="NISN" />
                    <x-text-input id="nisn" name="nisn" type="text" class="mt-1 block w-full rounded-xl border-gray-200 text-xs" :value="old('nisn', $student?->nisn)" autocomplete="off" />
                    <x-input-error class="mt-2" :messages="$errors->get('nisn')" />
                </div>

                <div>
                    <x-input-label for="birthplace" value="Tempat Lahir" />
                    <x-text-input id="birthplace" name="birthplace" type="text" class="mt-1 block w-full rounded-xl border-gray-200 text-xs" :value="old('birthplace', $student?->birthplace)" autocomplete="off" />
                    <x-input-error class="mt-2" :messages="$errors->get('birthplace')" />
                </div>

                <div>
                    <x-input-label for="date_of_birth" value="Tanggal Lahir" />
                    <x-text-input id="date_of_birth" name="date_of_birth" type="date" class="mt-1 block w-full rounded-xl border-gray-200 text-xs" :value="old('date_of_birth', $student?->date_of_birth?->format('Y-m-d'))" />
                    <x-input-error class="mt-2" :messages="$errors->get('date_of_birth')" />
                </div>

                <div class="sm:col-span-2">
                    <x-input-label value="Jenis Kelamin" />
                    <div class="mt-2 grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <label class="flex items-center gap-3 p-3.5 rounded-xl border border-gray-200 cursor-pointer hover:bg-purple-50 transition-colors {{ old('gender', $student?->gender) === 'male' ? 'bg-purple-50 border-purple-200' : '' }}">
                            <input type="radio" name="gender" value="male" {{ old('gender', $student?->gender) === 'male' ? 'checked' : '' }} class="w-4 h-4 text-purple-600 border-gray-300 focus:ring-purple-500">
                            <span class="text-xs font-bold text-gray-700">Laki-laki</span>
                        </label>
                        <label class="flex items-center gap-3 p-3.5 rounded-xl border border-gray-200 cursor-pointer hover:bg-purple-50 transition-colors {{ old('gender', $student?->gender) === 'female' ? 'bg-purple-50 border-purple-200' : '' }}">
                            <input type="radio" name="gender" value="female" {{ old('gender', $student?->gender) === 'female' ? 'checked' : '' }} class="w-4 h-4 text-purple-600 border-gray-300 focus:ring-purple-500">
                            <span class="text-xs font-bold text-gray-700">Perempuan</span>
                        </label>
                    </div>
                    <x-input-error class="mt-2" :messages="$errors->get('gender')" />
                </div>

                <div>
                    <x-input-label for="parent_name" value="Nama Orang Tua / Wali" />
                    <x-text-input id="parent_name" name="parent_name" type="text" class="mt-1 block w-full rounded-xl border-gray-200 text-xs" :value="old('parent_name', $student?->parent_name)" autocomplete="off" />
                    <x-input-error class="mt-2" :messages="$errors->get('parent_name')" />
                </div>

                <div>
                    <x-input-label for="parent_phone" value="No. HP Orang Tua / Wali" />
                    <x-text-input id="parent_phone" name="parent_phone" type="text" class="mt-1 block w-full rounded-xl border-gray-200 text-xs" :value="old('parent_phone', $student?->parent_phone)" autocomplete="off" />
                    <x-input-error class="mt-2" :messages="$errors->get('parent_phone')" />
                </div>
            </div>
        @elseif ($isTeacher)
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <x-input-label for="employee_number" value="NIP / No. Pegawai" />
                    <x-text-input id="employee_number" name="employee_number" type="text" class="mt-1 block w-full rounded-xl border-gray-200 text-xs" :value="old('employee_number', $teacher?->employee_number)" autocomplete="off" />
                    <x-input-error class="mt-2" :messages="$errors->get('employee_number')" />
                </div>

                <div>
                    <x-input-label for="specialization" value="Bidang Keahlian" />
                    <x-text-input id="specialization" name="specialization" type="text" class="mt-1 block w-full rounded-xl border-gray-200 text-xs" :value="old('specialization', $teacher?->specialization)" placeholder="Contoh: Matematika" autocomplete="off" />
                    <x-input-error class="mt-2" :messages="$errors->get('specialization')" />
                </div>

                <div>
                    <x-input-label for="max_hours_per_week" value="Jam Mengajar Maks / Minggu" />
                    <x-text-input id="max_hours_per_week" name="max_hours_per_week" type="number" min="0" max="80" class="mt-1 block w-full rounded-xl border-gray-200 text-xs" :value="old('max_hours_per_week', $teacher?->max_hours_per_week)" autocomplete="off" />
                    <x-input-error class="mt-2" :messages="$errors->get('max_hours_per_week')" />
                </div>
            </div>
        @endif

        <div>
            <x-input-label for="name" value="Nama Lengkap" />
            <x-text-input id="name" name="name" type="text" class="mt-1 block w-full rounded-xl border-gray-200 text-xs" :value="old('name', $user->name)" required autofocus autocomplete="name" />
            <x-input-error class="mt-2" :messages="$errors->get('name')" />
        </div>

        <div>
            <x-input-label for="email" value="Alamat Email" />
            <x-text-input id="email" name="email" type="email" class="mt-1 block w-full rounded-xl border-gray-200 text-xs" :value="old('email', $user->email)" required autocomplete="username" />
            <x-input-error class="mt-2" :messages="$errors->get('email')" />

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div>
                    <p class="text-sm mt-2 text-gray-800">
                        Alamat email Anda belum diverifikasi.

                        <button form="send-verification" class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-purple-500">
                            Klik di sini untuk mengirim ulang email verifikasi.
                        </button>
                    </p>

                    @if (session('status') === 'verification-link-sent')
                        <p class="mt-2 font-medium text-sm text-green-600">
                            Tautan verifikasi baru telah dikirim ke alamat email Anda.
                        </p>
                    @endif
                </div>
            @endif
        </div>

        <div class="flex items-center gap-4 pt-2">
            <x-primary-button class="bg-purple-600 border-none hover:bg-purple-700 rounded-xl">Simpan Perubahan</x-primary-button>

            @if (session('status') === 'profile-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2000)"
                    class="text-xs font-bold text-green-600"
                >Berhasil Disimpan.</p>
            @endif
        </div>
    </form>
</section>
