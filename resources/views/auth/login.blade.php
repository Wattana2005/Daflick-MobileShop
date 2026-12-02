@php
    use Illuminate\Support\Facades\Route;
@endphp

<x-guest-layout>
    <x-slot name="title">เข้าสู่ระบบ</x-slot>
    <section class="p-6 bg-white rounded-2xl shadow-md w-full max-w-md">
        @if (session('success'))
            <div class="mb-4 p-3 bg-green-100 border border-green-400 text-green-700 rounded">
                {{ session('success') }}
            </div>
        @endif
        <form method="POST" action="{{ route('login') }}" class="space-y-4">
            @csrf
            <!-- Email -->
            <div>
                <label for="email" class="block text-pink-700 font-semibold">อีเมล</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                       class="w-full border border-pink-300 rounded-lg px-3 py-2 bg-white focus:ring-pink-300 focus:border-pink-500">
                <x-input-error :messages="$errors->get('email')" class="mt-1 text-red-500 text-sm" />
            </div>
            <!-- Password -->
            <div>
                <label for="password" class="block text-pink-700 font-semibold">รหัสผ่าน</label>
                <input id="password" type="password" name="password" required
                       class="w-full border border-pink-300 rounded-lg px-3 py-2 bg-white focus:ring-pink-300 focus:border-pink-500">
                <x-input-error :messages="$errors->get('password')" class="mt-1 text-red-500 text-sm" />
            </div>
            <!-- Remember Me -->
            <div class="flex items-center">
                <input id="remember_me" type="checkbox" class="rounded border-pink-300 text-pink-500 shadow-sm focus:ring-pink-400" name="remember">
                <label for="remember_me" class="ml-2 text-sm text-gray-700">จำฉันไว้</label>
            </div>
            <!-- ปุ่ม -->
            <div class="flex items-center justify-between mt-6">
                @if (Route::has('password.request'))
                    <a class="text-sm text-pink-600 hover:text-pink-700" href="{{ route('password.request') }}">
                        ลืมรหัสผ่าน?
                    </a>
                @endif
                <button type="submit"
                        class="bg-pink-500 hover:bg-pink-600 text-white px-4 py-2 rounded-lg shadow">
                    เข้าสู่ระบบ
                </button>
            </div>
        </form>
    </section>
</x-guest-layout>

