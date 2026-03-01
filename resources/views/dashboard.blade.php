@extends('template')

@section('content')
    <!-- Stats Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 md:gap-6 mb-6 md:mb-8">
        <!-- Card 1 -->
        <div class="bg-white rounded-lg shadow p-4 md:p-6 border-l-4 border-purple-600">
            <div class="flex items-center justify-between flex-col sm:flex-row text-center sm:text-left">
                <div>
                    <p class="text-gray-500 text-sm font-medium">Total Pengguna</p>
                    <p class="text-3xl font-bold text-gray-800 mt-2">1,234</p>
                    <p class="text-green-600 text-sm mt-2">+12% dari bulan lalu</p>
                </div>
                <div class="w-12 h-12 bg-purple-100 rounded-full flex items-center justify-center">
                    <svg class="w-6 h-6 text-purple-600" fill="currentColor" viewBox="0 0 20 20">
                        <path
                            d="M9 6a3 3 0 11-6 0 3 3 0 016 0zM9 12a6 6 0 01-6 6H3c0-1.657.895-3.495 2.5-4.5 1.604-1.004 3.896-1.004 5.5 0 1.605 1.005 2.5 2.843 2.5 4.5h1c-1 0-3 .895-5 2.5s-2 3.5-2 5v1h7v-1c0-1.607-1-3.5-2.5-4.5">
                        </path>
                    </svg>
                </div>
            </div>
        </div>

        <!-- Card 2 -->
        <div class="bg-white rounded-lg shadow p-6 border-l-4 border-blue-600">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm font-medium">Total Penjualan</p>
                    <p class="text-3xl font-bold text-gray-800 mt-2">$42,500</p>
                    <p class="text-green-600 text-sm mt-2">+8% dari bulan lalu</p>
                </div>
                <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center">
                    <svg class="w-6 h-6 text-blue-600" fill="currentColor" viewBox="0 0 20 20">
                        <path
                            d="M4 4a2 2 0 00-2 2v4a2 2 0 002 2V6h10a2 2 0 00-2-2H4zm2 6a2 2 0 012-2h8a2 2 0 012 2v4a2 2 0 01-2 2H8a2 2 0 01-2-2v-4zm6 4a2 2 0 100-4 2 2 0 000 4z">
                        </path>
                    </svg>
                </div>
            </div>
        </div>

        <!-- Card 3 -->
        <div class="bg-white rounded-lg shadow p-6 border-l-4 border-indigo-600">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm font-medium">Pesanan Aktif</p>
                    <p class="text-3xl font-bold text-gray-800 mt-2">842</p>
                    <p class="text-red-600 text-sm mt-2">-3% dari bulan lalu</p>
                </div>
                <div class="w-12 h-12 bg-indigo-100 rounded-full flex items-center justify-center">
                    <svg class="w-6 h-6 text-indigo-600" fill="currentColor" viewBox="0 0 20 20">
                        <path
                            d="M3 1a1 1 0 000 2h1.22l.305 1.222a.997.997 0 00.01.042l1.358 5.43-.893.892C3.74 11.846 4.632 14 6.414 14H15a1 1 0 000-2H6.414l1-1H14a1 1 0 00.894-.553l3-6A1 1 0 0017 6H6.28l-.31-1.243A1 1 0 005 4H3z">
                        </path>
                    </svg>
                </div>
            </div>
        </div>

        <!-- Card 4 -->
        <div class="bg-white rounded-lg shadow p-6 border-l-4 border-purple-400">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm font-medium">Rating Kepuasan</p>
                    <p class="text-3xl font-bold text-gray-800 mt-2">4.8/5</p>
                    <p class="text-green-600 text-sm mt-2">Dari 2,543 ulasan</p>
                </div>
                <div class="w-12 h-12 bg-purple-100 rounded-full flex items-center justify-center">
                    <svg class="w-6 h-6 text-purple-600" fill="currentColor" viewBox="0 0 20 20">
                        <path
                            d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z">
                        </path>
                    </svg>
                </div>
            </div>
        </div>
    </div>

    <!-- Chart and Table Section -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-4 md:gap-6">
        <!-- Chart -->
        <div class="lg:col-span-2 bg-white rounded-lg shadow p-4 md:p-6">
            <h3 class="text-lg font-bold text-gray-800 mb-4">Penjualan Bulanan</h3>
            <div
                class="h-64 bg-gradient-to-br from-purple-50 to-blue-50 rounded-lg flex items-end justify-around px-4 py-8">
                <div class="flex flex-col items-center">
                    <div class="w-12 bg-purple-600 rounded-t-lg" style="height: 120px;"></div>
                    <p class="text-xs text-gray-600 mt-2">Jan</p>
                </div>
                <div class="flex flex-col items-center">
                    <div class="w-12 bg-purple-500 rounded-t-lg" style="height: 100px;"></div>
                    <p class="text-xs text-gray-600 mt-2">Feb</p>
                </div>
                <div class="flex flex-col items-center">
                    <div class="w-12 bg-purple-600 rounded-t-lg" style="height: 140px;"></div>
                    <p class="text-xs text-gray-600 mt-2">Mar</p>
                </div>
                <div class="flex flex-col items-center">
                    <div class="w-12 bg-blue-600 rounded-t-lg" style="height: 130px;"></div>
                    <p class="text-xs text-gray-600 mt-2">Apr</p>
                </div>
                <div class="flex flex-col items-center">
                    <div class="w-12 bg-purple-600 rounded-t-lg" style="height: 150px;"></div>
                    <p class="text-xs text-gray-600 mt-2">May</p>
                </div>
                <div class="flex flex-col items-center">
                    <div class="w-12 bg-purple-500 rounded-t-lg" style="height: 110px;"></div>
                    <p class="text-xs text-gray-600 mt-2">Jun</p>
                </div>
            </div>
        </div>

        <!-- Sidebar Info -->
        <div class="bg-gradient-to-b from-purple-600 to-purple-800 rounded-lg shadow p-4 md:p-6 text-white">
            <h3 class="text-lg font-bold mb-4">Aktivitas Terbaru</h3>
            <div class="space-y-4">
                <div class="pb-4 border-b border-purple-500">
                    <p class="text-sm font-medium">Pesanan Baru #12345</p>
                    <p class="text-xs text-purple-200 mt-1">2 menit yang lalu</p>
                </div>
                <div class="pb-4 border-b border-purple-500">
                    <p class="text-sm font-medium">Pengguna Baru Terdaftar</p>
                    <p class="text-xs text-purple-200 mt-1">1 jam yang lalu</p>
                </div>
                <div class="pb-4 border-b border-purple-500">
                    <p class="text-sm font-medium">Pembayaran Diterima</p>
                    <p class="text-xs text-purple-200 mt-1">3 jam yang lalu</p>
                </div>
                <div>
                    <p class="text-sm font-medium">Laporan Bulanan Siap</p>
                    <p class="text-xs text-purple-200 mt-1">Hari ini pukul 09:30</p>
                </div>
            </div>
        </div>
    </div>
@endsection
