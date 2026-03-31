<section class="space-y-6">
    <header class="mb-6 flex items-center gap-3">
        <div class="w-10 h-10 rounded-lg bg-rose-50 flex items-center justify-center text-rose-600">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
        </div>
        <div>
            <h2 class="text-xl font-bold text-rose-600">
                Hapus Akun
            </h2>
            <p class="text-sm text-slate-500 mt-1">
                Data yang terhapus tidak dapat dipulihkan kembali. Harap berhati-hati.
            </p>
        </div>
    </header>

    <div class="bg-rose-50/50 border-l-4 border-rose-500 p-4 rounded-r-lg mb-6">
        <p class="text-sm text-rose-800 font-medium">
            Setelah akun Anda dihapus, semua sumber daya dan data akan dihapus secara permanen. Sebelum menghapus akun, harap unduh data atau informasi apa pun yang ingin Anda simpan.
        </p>
    </div>

    <button
        x-data=""
        x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')"
        class="inline-flex items-center justify-center px-6 py-3 border border-transparent rounded-xl shadow-sm text-sm font-bold text-white bg-rose-600 hover:bg-rose-700 hover:shadow-lg hover:shadow-rose-600/30 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-rose-500 transition-all"
    >
        Hapus Akun Permanen
    </button>

    <x-modal name="confirm-user-deletion" :show="$errors->userDeletion->isNotEmpty()" focusable>
        <form method="post" action="{{ route('profile.destroy') }}" class="p-8">
            @csrf
            @method('delete')

            <h2 class="text-2xl font-bold text-slate-900 mb-2">
                Apakah Anda yakin ingin menghapus akun Anda?
            </h2>

            <p class="text-slate-600 mb-6 leading-relaxed">
                Setelah akun Anda dihapus, semua data profil Anda akan musnah secara permanen. Mohon masukkan kata sandi Anda sebagai konfirmasi persetujuan tindakan ini.
            </p>

            <div class="mt-6">
                <x-input-label for="password" value="Kata Sandi Anda:" class="font-semibold text-slate-700" />

                <x-text-input
                    id="password"
                    name="password"
                    type="password"
                    class="mt-2 block w-full px-4 py-3 rounded-xl border border-slate-200 focus:border-rose-500 focus:ring focus:ring-rose-200 transition-colors"
                    placeholder="Masukkan kata sandi..."
                />

                <x-input-error :messages="$errors->userDeletion->get('password')" class="mt-2 text-rose-500" />
            </div>

            <div class="mt-8 flex justify-end gap-3 pt-6 border-t border-slate-100">
                <button type="button" x-on:click="$dispatch('close')" class="px-6 py-2.5 rounded-xl border border-slate-200 text-slate-700 font-bold hover:bg-slate-50 transition-colors">
                    Batal
                </button>

                <button type="submit" class="inline-flex items-center justify-center px-6 py-2.5 border border-transparent rounded-xl shadow-sm text-sm font-bold text-white bg-rose-600 hover:bg-rose-700 hover:shadow-lg transition-all">
                    Hapus Secara Permanen
                </button>
            </div>
        </form>
    </x-modal>
</section>
