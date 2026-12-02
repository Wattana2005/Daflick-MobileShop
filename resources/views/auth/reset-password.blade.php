@php
    use Illuminate\Support\Facades\Route;
@endphp

<x-guest-layout>
    <x-slot name="title">รีเซ็ตรหัสผ่าน</x-slot>

    <!-- Header -->
    <header class="bg-pink-300 text-white py-6 shadow-lg">
        <h1 class="text-3xl font-bold text-center">รีเซ็ตรหัสผ่าน</h1>
    </header>

    <!-- กล่องฟอร์ม -->
    <section class="p-6 bg-white rounded-2xl shadow-md w-full max-w-md mt-8">
        <form method="POST" action="{{ route('password.update') }}" class="space-y-4">
            @csrf

            <!-- Token -->
            <input type="hidden" name="token" value="{{ $request->route('token') }}">

            <!-- Email -->
            <div>
                <label for="email" class="block text-pink-700 font-semibold">อีเมล</label>
                <input id="email" type="email" name="email" value="{{ old('email', $request->email) }}" required autofocus
                       class="w-full border border-pink-300 rounded-lg px-3 py-2 bg-white focus:ring-pink-300 focus:border-pink-500">
                <x-input-error :messages="$errors->get('email')" class="mt-1 text-red-500 text-sm" />
            </div>

            <!-- Password -->
            <div>
                <label for="password" class="block text-pink-700 font-semibold">รหัสผ่านใหม่</label>
                <input id="password" type="password" name="password" required
                       class="w-full border border-pink-300 rounded-lg px-3 py-2 bg-white focus:ring-pink-300 focus:border-pink-500">
                <x-input-error :messages="$errors->get('password')" class="mt-1 text-red-500 text-sm" />
            </div>

            <!-- Confirm Password -->
            <div>
                <label for="password_confirmation" class="block text-pink-700 font-semibold">ยืนยันรหัสผ่านใหม่</label>
                <input id="password_confirmation" type="password" name="password_confirmation" required
                       class="w-full border border-pink-300 rounded-lg px-3 py-2 bg-white focus:ring-pink-300 focus:border-pink-500">
                <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1 text-red-500 text-sm" />
            </div>

            <!-- ปุ่ม -->
            <div class="flex items-center justify-between mt-6">
                <a href="{{ route('login') }}" class="text-sm text-pink-600 hover:text-pink-700">
                    ⬅️ กลับไปเข้าสู่ระบบ
                </a>

                <button type="submit"
                        class="bg-pink-500 hover:bg-pink-600 text-white px-4 py-2 rounded-lg shadow">
                    รีเซ็ตรหัสผ่าน
                </button>
            </div>
        </form>
    </section>
</x-guest-layout>
