@php
    use Illuminate\Support\Facades\Auth;
@endphp

<nav x-data="{ open: false, showNotifications: false, notifications: [] }" class="bg-pink-300 text-white shadow">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex justify-between items-center">
        <!-- โลโก้ -->
        <div class="text-lg font-bold flex items-center space-x-2">
            🌸 <span>Daflick Mobile Shop</span>
        </div>

        <!-- เมนูขวา -->
        <div class="hidden sm:flex sm:items-center space-x-6 relative">

            {{-- 🔔 ปุ่มแจ้งเตือน --}}
            <div class="relative" x-data>
                <button @click="showNotifications = !showNotifications; if(showNotifications){ 
                        fetch('{{ route('notifications.lowstock') }}')
                        .then(res => res.json())
                        .then(data => notifications = data);
                    }"
                    class="relative hover:opacity-80 transition">
                    <span class="text-xl">🔔</span>
                    <span x-show="notifications.length > 0"
                          class="absolute top-0 right-0 block h-2 w-2 bg-red-500 rounded-full"></span>
                </button>

                <!-- 🔽 Dropdown รายการสินค้าใกล้หมด -->
                <div x-show="showNotifications"
                     @click.away="showNotifications = false"
                     class="absolute right-0 mt-2 w-64 bg-white text-gray-800 rounded-lg shadow-lg overflow-hidden z-50"
                     x-transition>
                    <div class="p-3 font-semibold text-pink-600 border-b bg-pink-50">
                        สินค้าใกล้หมด
                    </div>
                    <template x-if="notifications.length > 0">
                        <ul class="max-h-60 overflow-y-auto">
                            <template x-for="item in notifications" :key="item.id">
                                <li class="px-4 py-2 border-b hover:bg-pink-50">
                                    <span x-text="item.name"></span> 
                                    <span class="text-sm text-gray-500">(เหลือ <span x-text="item.stock"></span> ชิ้น)</span>
                                </li>
                            </template>
                        </ul>
                    </template>
                    <template x-if="notifications.length === 0">
                        <div class="p-3 text-center text-gray-500">ไม่มีสินค้าใกล้หมด 🎉</div>
                    </template>
                </div>
            </div>

            {{-- 👤 ผู้ใช้ --}}
            <x-dropdown align="right" width="48">
                <x-slot name="trigger">
                    <button class="inline-flex items-center font-semibold">
                        <span>{{ Auth::user()->name }}</span>
                        <svg class="ms-1 w-4 h-4 fill-current" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                        </svg>
                    </button>
                </x-slot>

                <x-slot name="content">
                    <x-dropdown-link :href="route('profile.edit')">
                        โปรไฟล์
                    </x-dropdown-link>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <x-dropdown-link :href="route('logout')" 
                            onclick="event.preventDefault(); this.closest('form').submit();">
                            ออกจากระบบ
                        </x-dropdown-link>
                    </form>
                </x-slot>
            </x-dropdown>
        </div>
    </div>
</nav>
