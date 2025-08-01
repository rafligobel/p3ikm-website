<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard Admin') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    {{ __('Selamat datang di Panel Admin P3IKM!') }}

                    <div class="mt-4">
                        <p>Peran Anda: <span class="font-bold uppercase">{{ Auth::user()->role }}</span></p>
                    </div>

                    @if (Auth::user()->role == 'superadmin')
                        <div class="mt-6 p-4 bg-blue-100 border-l-4 border-blue-500 text-blue-700">
                            <p class="font-bold">Menu Khusus Super Admin</p>
                            <p>Anda memiliki akses untuk mengelola akun admin lain.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
