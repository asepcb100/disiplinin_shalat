<x-app-layout>
    <div class="p-5 pt-4" x-data="{ activeTab: 'profile', showLogoutModal: false }">
        <!-- Header -->
        <div class="flex items-center gap-4 mb-8">
            <a href="{{ route('dashboard') }}" class="w-10 h-10 bg-white rounded-full flex items-center justify-center shadow-sm border border-gray-100 text-gray-500 hover:text-purple-600 hover:border-purple-200 transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                </svg>
            </a>
            <div>
                <h2 class="text-base font-black text-gray-900 tracking-tight">Profil Saya</h2>
                <p class="text-xs font-bold text-gray-500 mt-0.5">Pengaturan Akun & Keamanan</p>
            </div>
        </div>

        <!-- Nav Tabs -->
        <div class="flex space-x-2 mb-6 bg-white p-1 rounded-2xl shadow-sm border border-gray-100 overflow-x-auto scrollbar-hide">
            <button @click="activeTab = 'profile'" :class="{ 'bg-purple-100 text-purple-700': activeTab === 'profile', 'text-gray-500 hover:bg-gray-50': activeTab !== 'profile' }" class="flex-1 py-2.5 px-4 rounded-xl text-xs font-bold whitespace-nowrap transition-colors">
                Data Profil
            </button>
            <button @click="activeTab = 'password'" :class="{ 'bg-purple-100 text-purple-700': activeTab === 'password', 'text-gray-500 hover:bg-gray-50': activeTab !== 'password' }" class="flex-1 py-2.5 px-4 rounded-xl text-xs font-bold whitespace-nowrap transition-colors">
                Kata Sandi
            </button>
            <button @click="activeTab = 'danger'" :class="{ 'bg-red-100 text-red-700': activeTab === 'danger', 'text-gray-500 hover:bg-gray-50': activeTab !== 'danger' }" class="flex-1 py-2.5 px-4 rounded-xl text-xs font-bold whitespace-nowrap transition-colors">
                Zona Bahaya
            </button>
        </div>

        <div class="space-y-6 mb-10 relative">
            <!-- Profile Info Form -->
            <div x-show="activeTab === 'profile'" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100" class="p-6 bg-white shadow-xl shadow-purple-500/5 rounded-[2rem] border border-gray-100 relative overflow-hidden">
                <div class="absolute -right-6 -top-6 w-24 h-24 bg-purple-50 rounded-full blur-2xl"></div>
                <div class="relative z-10">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>

            <!-- Update Password Form -->
            <div x-show="activeTab === 'password'" x-cloak x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100" class="p-6 bg-white shadow-xl shadow-purple-500/5 rounded-[2rem] border border-gray-100 relative overflow-hidden">
                <div class="absolute -left-6 -bottom-6 w-24 h-24 bg-indigo-50 rounded-full blur-2xl"></div>
                <div class="relative z-10">
                    @include('profile.partials.update-password-form')
                </div>
            </div>

            <!-- Delete User Form -->
            <div x-show="activeTab === 'danger'" x-cloak x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100" class="p-6 bg-red-50/50 shadow-xl shadow-red-500/5 rounded-[2rem] border border-red-100 relative overflow-hidden">
                <div class="relative z-10">
                    @include('profile.partials.delete-user-form')
                </div>
            </div>
            
            <!-- Mobile Log Out Button -->
            <div class="pt-4 pb-8" x-show="activeTab !== 'danger'" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 translate-y-4" x-transition:enter-end="opacity-100 translate-y-0">
                <button type="button" @click="showLogoutModal = true" class="w-full py-4 bg-gray-900 hover:bg-gray-800 text-white font-black rounded-2xl shadow-lg shadow-gray-900/20 flex items-center justify-center gap-3 transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                    </svg>
                    LOG OUT KELUAR
                </button>
            </div>
        </div>

        <!-- Bottom Sheet Modal (Logout Confirmation) -->
        <div x-show="showLogoutModal" class="fixed inset-0 z-[100] flex items-end justify-center sm:items-center" x-cloak>
            <!-- Backdrop -->
            <div x-show="showLogoutModal" 
                 x-transition:enter="transition-opacity ease-out duration-300" 
                 x-transition:enter-start="opacity-0" 
                 x-transition:enter-end="opacity-100" 
                 x-transition:leave="transition-opacity ease-in duration-200" 
                 x-transition:leave-start="opacity-100" 
                 x-transition:leave-end="opacity-0" 
                 class="absolute inset-0 bg-gray-900/40 backdrop-blur-sm" 
                 @click="showLogoutModal = false"></div>

            <!-- Modal Content -->
            <div x-show="showLogoutModal" 
                 x-transition:enter="transition ease-out duration-300" 
                 x-transition:enter-start="opacity-0 translate-y-full sm:translate-y-4 sm:scale-95" 
                 x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" 
                 x-transition:leave="transition ease-in duration-200" 
                 x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" 
                 x-transition:leave-end="opacity-0 translate-y-full sm:translate-y-4 sm:scale-95" 
                 class="relative z-10 w-full max-w-[400px] bg-white rounded-t-[2.5rem] sm:rounded-[2.5rem] p-8 text-center shadow-2xl pointer-events-auto">
                
                <!-- Icon Background -->
                <div class="mx-auto w-24 h-24 bg-red-50/50 rounded-full flex items-center justify-center mb-6">
                    <!-- Icon Inner Circle -->
                    <div class="w-16 h-16 bg-red-100 rounded-full flex items-center justify-center">
                        <svg class="w-8 h-8 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                        </svg>
                    </div>
                </div>

                <h3 class="text-2xl font-black text-gray-900 mb-2">Keluar Akun?</h3>
                <p class="text-sm font-bold text-gray-400 mb-8 px-4">Anda harus login kembali untuk mengakses jadwal dan menu utama.</p>

                <div class="space-y-3">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="w-full py-4 bg-red-500 hover:bg-red-600 text-white font-black rounded-2xl shadow-lg shadow-red-500/30 transition-colors">
                            Ya, Keluar
                        </button>
                    </form>
                    <button type="button" @click="showLogoutModal = false" class="w-full py-4 bg-gray-50 hover:bg-gray-100 text-gray-600 font-black rounded-2xl transition-colors">
                        Batal
                    </button>
                </div>
                
                <!-- Home Indicator (iOS style line at bottom) -->
                <div class="w-12 h-1.5 bg-gray-200 rounded-full mx-auto mt-8 sm:hidden"></div>
            </div>
        </div>
    </div> <!-- End of x-data container -->
</x-app-layout>
