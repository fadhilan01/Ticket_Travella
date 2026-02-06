@extends('template.layout_admin')

@section('content')

<div class="w-full px-6 py-6 mx-auto font-sans">

    {{-- HEADER --}}
    <div class="mb-8">
        <h1 style="margin-bottom: -10px; " class="text-2xl font-extrabold text-slate-800 border-b-2 border-slate-300 pb-2">
            Edit User
        </h1>
        <p class="text-sm text-slate-500" style="color: aliceblue; margin-left: 2px;">
            Ubah data user di bawah ini dengan informasi terbaru.
        </p>
    </div>

    {{-- FORM --}}
    <div class="bg-white p-6 rounded-xl shadow-md">
        <form action="{{ url('/user/update/'.$user->id) }}" method="POST" class="space-y-6 font-medium text-slate-700">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                {{-- Nama --}}
                <div>
                    <label class="block text-sm mb-1" for="name">Nama</label>
                    <input type="text" name="name" id="name"
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-1 focus:ring-blue-400 font-semibold"
                           value="{{ old('name', $user->name) }}" required>
                </div>

                {{-- Email --}}
                <div class="mt-4">
                    <label class="block text-sm mb-1" for="email">Email</label>
                    <input type="email" name="email" id="email"
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-1 focus:ring-blue-400 font-semibold"
                           value="{{ old('email', $user->email) }}" required>
                </div>

                {{-- Password --}}
                <div class="mt-4">
                    <label class="block text-sm mb-1" for="password">Password</label>
                    <input type="password" name="password" id="password"
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-1 focus:ring-blue-400 font-semibold"
                           placeholder="Kosongkan jika tidak ingin diubah">
                    <p class="text-xs text-slate-400 mt-1">
                        Biarkan kosong jika tidak ingin mengubah password.
                    </p>
                </div>

                {{-- Role --}}
                <div class="mt-2">
                    <label class="block text-sm mb-1" for="role">Role</label>
                    <select name="role" id="role"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-1 focus:ring-blue-400 font-semibold">
                        <option value="admin" {{ $user->role == 'admin' ? 'selected' : '' }}>Admin</option>
                        <option value="customer" {{ $user->role == 'customer' ? 'selected' : '' }}>Customer</option>
                    </select>
                </div>

            </div>

            {{-- BUTTON --}}
            <div class="flex justify-end space-x-3 mt-6">
                <a href="{{ url('/user') }}"
                   style="margin-right: 15px" class="px-4 py-2 text-sm font-semibold text-gray-700 bg-gray-200 rounded-lg hover:bg-gray-300">
                   Batal
                </a>
                <button style="background-color: #5E72E4;" type="submit"
                        class="px-4 py-2 text-sm font-semibold text-white bg-blue-600 rounded-lg hover:bg-blue-700">
                    Simpan
                </button>
            </div>

        </form>
    </div>

</div>

@endsection
