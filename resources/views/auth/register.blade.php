@extends('layouts.auth')

@section('title', 'Register - Dishine')

@section('content')
<div class="container mx-auto px-4 py-10 flex justify-center items-center" style="min-height: 80vh;">
    <div class="w-full max-w-md py-8">

        <h1 class="text-3xl font-serif font-extrabold text-center mb-6" style="color: #AE8B56;">
            Daftar
        </h1>

        {{-- ERROR MESSAGE --}}
        @if ($errors->any())
            <div class="bg-red-100 text-red-700 p-3 rounded mb-4 text-sm">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>• {{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- SUCCESS MESSAGE --}}
        @if (session('success'))
            <div class="bg-green-100 text-green-700 p-3 rounded mb-4 text-sm">
                {{ session('success') }}
            </div>
        @endif

        <form action="/register" method="POST">
            @csrf

            <div class="mb-4">
                <label for="nama" class="block text-sm font-medium mb-2" style="color: #AE8B56;">Nama:</label>
                <input type="text" name="nama" id="nama" value="{{ old('nama') }}"
                    class="w-full p-2 border rounded focus:ring-0 focus:border-opacity-100"
                    style="border-color: #CC8550; color: #AE8B56;" required>
            </div>

            <div class="mb-4">
                <label for="email" class="block text-sm font-medium mb-2" style="color: #AE8B56;">Email:</label>
                <input type="email" name="email" id="email" value="{{ old('email') }}"
                    class="w-full p-2 border rounded focus:ring-0 focus:border-opacity-100"
                    style="border-color: #CC8550; color: #AE8B56;" required>
            </div>

            <div class="mb-4">
                <label for="password" class="block text-sm font-medium mb-2" style="color: #AE8B56;">Password:</label>
                <input type="password" name="password" id="password"
                    class="w-full p-2 border rounded focus:ring-0 focus:border-opacity-100"
                    style="border-color: #CC8550; color: #AE8B56;" required>
            </div>

            <div class="mb-4">
                <label for="password_confirmation" class="block text-sm font-medium mb-2" style="color: #AE8B56;">Konfirmasi Password:</label>
                <input type="password" name="password_confirmation" id="password_confirmation"
                    class="w-full p-2 border rounded focus:ring-0 focus:border-opacity-100"
                    style="border-color: #CC8550; color: #AE8B56;" required>
            </div>

            <div class="mb-4">
                <label for="role" class="block text-sm font-medium mb-2" style="color: #AE8B56;">Role:</label>
                <select name="role" id="role"
                    class="w-full p-2 border rounded focus:ring-0 focus:border-opacity-100"
                    style="border-color: #CC8550; color: #AE8B56;" required>
                    <option value="pelanggan">Pelanggan</option>
                    <option value="reseller">Reseller</option>
                    <option value="admin">Admin</option>
                </select>
            </div>

            {{-- BAGIAN ALAMAT TELAH DIHAPUS --}}

            <div class="mb-4">
                <label for="no_hp" class="block text-sm font-medium mb-2" style="color: #AE8B56;">No. HP:</label>
                <input type="text" name="no_hp" id="no_hp" value="{{ old('no_hp') }}"
                    class="w-full p-2 border rounded focus:ring-0 focus:border-opacity-100"
                    style="border-color: #CC8550; color: #AE8B56;" required>
            </div>

            <button type="submit" class="btn-primary w-full py-2 rounded">Daftar</button>
        </form>

        <p class="text-center mt-4">
            Sudah punya akun? 
            <a href="/login" class="text-[#b48a60] hover:underline">Login di sini</a>
        </p>

        <div class="text-center mt-12">
            <a href="/" class="inline-block">
                <img src="{{ asset('logodishine.png') }}" 
                    alt="Dishine Logo - Design with Quality"
                    class="mx-auto h-35 mb-6 hover:opacity-90 transition duration-200"
                    style="max-width: 200px;">
            </a>
        </div>

    </div>
</div>
@endsection