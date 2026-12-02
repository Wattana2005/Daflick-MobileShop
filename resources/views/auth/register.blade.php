@php
    use Illuminate\Support\Facades\Route;
@endphp

<x-guest-layout>
    <x-slot name="title">สมัครสมาชิก</x-slot>
    <section class="p-6 bg-white rounded-2xl shadow-md w-full max-w-md">
        <form method="POST" action="{{ route('register') }}" class="space-y-4">
            @csrf
            <!-- Name -->
            <div>
                <label for="name" class="block text-pink-700 font-semibold">ชื่อผู้ใช้</label>
                <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus
                       class="w-full border border-pink-300 rounded-lg px-3 py-2 bg-white focus:ring-pink-300 focus:border-pink-500">
                <x-input-error :messages="$errors->get('name')" class="mt-1 text-red-500 text-sm" />
            </div>
            <!-- Email -->
            <div>
                <label for="email" class="block text-pink-700 font-semibold">อีเมล</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required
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
            <!-- Confirm Password -->
            <div>
                <label for="password_confirmation" class="block text-pink-700 font-semibold">ยืนยันรหัสผ่าน</label>
                <input id="password_confirmation" type="password" name="password_confirmation" required
                       class="w-full border border-pink-300 rounded-lg px-3 py-2 bg-white focus:ring-pink-300 focus:border-pink-500">
                <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1 text-red-500 text-sm" />
            </div>
            <!-- ปุ่ม -->
            <div class="flex items-center justify-between mt-6">
                <a href="{{ route('login') }}" class="text-sm text-pink-600 hover:text-pink-700">
                    มีบัญชีอยู่แล้ว?
                </a>
                <button type="submit"
                        class="bg-pink-500 hover:bg-pink-600 text-white px-4 py-2 rounded-lg shadow">
                    สมัครสมาชิก
                </button>
            </div>
        </form>
    </section>
</x-guest-layout>
