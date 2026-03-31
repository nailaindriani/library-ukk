<x-user-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-bold text-2xl text-slate-800 tracking-tight">
                    {{ __('Profil Pengguna') }}
                </h2>
                <p class="text-sm text-slate-500 mt-1">Kelola informasi pribadi dan keamanan akun Anda</p>
            </div>
            <div class="hidden sm:block">
                <div class="w-12 h-12 rounded-full bg-indigo-100 text-indigo-600 flex items-center justify-center font-bold text-xl shadow-inner border-2 border-white">
                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                </div>
            </div>
        </div>
    </x-slot>

    <div class="py-8 sm:py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-8">
            
            <!-- Profile Info Card -->
            <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden transition-all duration-300 hover:shadow-md transform hover:-translate-y-1">
                <div class="p-6 sm:p-10">
                    <div class="max-w-2xl">
                        @include('profile.bagian.update-profile-information-form')
                    </div>
                </div>
            </div>

            <!-- Update Password Card -->
            <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden transition-all duration-300 hover:shadow-md transform hover:-translate-y-1">
                <div class="p-6 sm:p-10">
                    <div class="max-w-2xl">
                        @include('profile.bagian.update-password-form')
                    </div>
                </div>
            </div>

            <!-- Delete Account Card -->
            <div class="bg-white rounded-2xl shadow-sm border border-rose-100 overflow-hidden transition-all duration-300 hover:shadow-md transform hover:-translate-y-1 relative">
                <div class="absolute top-0 right-0 p-8 opacity-5">
                    <svg class="w-32 h-32 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                </div>
                <div class="p-6 sm:p-10 relative z-10">
                    <div class="max-w-2xl">
                        @include('profile.bagian.delete-user-form')
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-user-layout>
