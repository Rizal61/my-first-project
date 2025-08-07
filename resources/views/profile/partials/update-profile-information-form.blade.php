<section class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
    <header>
        <h2 class="text-lg font-medium text-gray-900">
            {{ __('Informasi Profil') }}
        </h2>

        <p class="mt-1 text-sm text-gray-600">
            {{ __('Perbarui informasi profil Anda.') }}
        </p>
    </header>

    <form method="post" action="{{ route('profile.update') }}" class="mt-6 space-y-6">
        @csrf
        @method('patch')

        {{-- Nama --}}
        <div>
            <x-input-label for="name" value="Nama" />
            <x-text-input id="name" name="name" type="text" class="mt-1 block w-full !border-gray-400" style="color: #1a202c !important; background-color: #ffffff !important;" value="{{ old('name', $user->name) }}" required autofocus placeholder="Masukkan nama Anda" />
            <x-input-error class="mt-2" :messages="$errors->get('name')" />
        </div>

        {{-- Tempat Lahir --}}
        <div>
            <x-input-label for="tempat_lahir" value="Tempat Lahir" />
            <x-text-input id="tempat_lahir" name="tempat_lahir" type="text" class="mt-1 block w-full !border-gray-400" style="color: #1a202c !important; background-color: #ffffff !important;" value="{{ old('tempat_lahir', $user->tempat_lahir) }}" placeholder="Masukkan tempat lahir" />
            <x-input-error class="mt-2" :messages="$errors->get('tempat_lahir')" />
        </div>

        {{-- Tanggal Lahir --}}
        <div>
            <x-input-label for="tanggal_lahir" value="Tanggal Lahir" />
            <x-text-input id="tanggal_lahir" name="tanggal_lahir" type="date" class="mt-1 block w-full !border-gray-400" style="color: #1a202c !important; background-color: #ffffff !important;" value="{{ old('tanggal_lahir', $user->tanggal_lahir) }}" />
            <x-input-error class="mt-2" :messages="$errors->get('tanggal_lahir')" />
        </div>

        {{-- No HP --}}
        <div>
            <x-input-label for="no_hp" value="No HP (WA)" />
            <x-text-input id="no_hp" name="no_hp" type="text" class="mt-1 block w-full !border-gray-400" style="color: #1a202c !important; background-color: #ffffff !important;" value="{{ old('no_hp', $user->no_hp) }}" placeholder="Masukkan nomor HP" />
            <x-input-error class="mt-2" :messages="$errors->get('no_hp')" />
        </div>

        {{-- Alamat --}}
        <div>
            <x-input-label for="alamat" value="Alamat" />
            <textarea id="alamat" name="alamat" class="mt-1 block w-full !border-gray-400 rounded" style="color: #1a202c !important; background-color: #ffffff !important;" placeholder="Masukkan alamat lengkap">{{ old('alamat', $user->alamat) }}</textarea>
            <x-input-error class="mt-2" :messages="$errors->get('alamat')" />
        </div>

        {{-- Email --}}
        <div>
            <x-input-label for="email" value="Email" />
            <x-text-input id="email" name="email" type="email" class="mt-1 block w-full !border-gray-400" style="color: #1a202c !important; background-color: #ffffff !important;" value="{{ old('email', $user->email) }}" required placeholder="Masukkan alamat email" />
            <x-input-error class="mt-2" :messages="$errors->get('email')" />
        </div>

        <div class="flex items-center gap-4">
            <x-primary-button>{{ __('Simpan') }}</x-primary-button>

            @if (session('status') === 'profile-updated')
                <p class="text-sm text-gray-600">{{ __('Data berhasil diperbarui.') }}</p>
            @endif
        </div>
    </form>
</section>
