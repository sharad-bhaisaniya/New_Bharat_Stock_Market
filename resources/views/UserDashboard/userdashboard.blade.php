@extends('layouts.userdashboard')
@section('content')
    <div class=" space-y-8">


        <!-- ================= INDICES ================= -->
        <section>
            <h3 class="font-semibold mb-4">Indices</h3>

            <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 w-full p-6 bg-gray-50" x-data="{
                activeIdx: 1,
                indices: [
                    { id: 1, name: 'NIFTY 50', value: '25,056.90', change: '+81.65 (+0.45%)', positive: true },
                    { id: 2, name: 'SENSEX', value: '82,145.20', change: '-210.30 (-0.25%)', positive: false },
                    { id: 3, name: 'BANK NIFTY', value: '52,430.50', change: '+320.15 (+0.62%)', positive: true },
                    { id: 4, name: 'FIN NIFTY', value: '19,340.20', change: '+42.10 (+0.22%)', positive: true },
                    { id: 5, name: 'MIDCAP 50', value: '12,120.40', change: '-15.40 (-0.12%)', positive: false }
                ]
            }">

                <div class="md:col-span-3 place-content-center">
                    <div class="flex gap-4 overflow-x-hidden">
                        <template x-for="(item, index) in indices" :key="item.id">
                            <div x-show="(activeIdx === 1 && index < 3) || (activeIdx === 2 && index >= 3)"
                                x-transition:enter="transition ease-out duration-300"
                                x-transition:enter-start="opacity-0 translate-x-4"
                                x-transition:enter-end="opacity-100 translate-x-0"
                                class="w-full md:w-64 flex-shrink-0 bg-white rounded-xl p-4 border border-gray-100 shadow-sm transition-hover hover:shadow-md">

                                <p class="text-xs font-bold text-gray-400 uppercase tracking-wider" x-text="item.name"></p>
                                <h4 class="font-bold text-2xl mt-1 text-gray-800" x-text="item.value"></h4>
                                <p class="text-sm font-semibold mt-1"
                                    :class="item.positive ? 'text-green-500' : 'text-red-500'" x-text="item.change"></p>

                                <div class="h-16 mt-4 w-full rounded-lg flex items-end overflow-hidden"
                                    :class="item.positive ? 'bg-green-50/50' : 'bg-red-50/50'">
                                    <svg class="w-full h-12" viewBox="0 0 100 40" preserveAspectRatio="none">
                                        <path d="M0 35 Q 20 10, 40 25 T 80 5 T 100 30" fill="none"
                                            :stroke="item.positive ? '#10b981' : '#ef4444'" stroke-width="3"
                                            stroke-linecap="round" />
                                    </svg>
                                </div>
                            </div>
                        </template>
                    </div>

                    <div class="flex justify-center  gap-2 mt-4 ml-2">
                        <button @click="activeIdx = 1" :class="activeIdx === 1 ? 'bg-slate-800 w-8' : 'bg-gray-300 w-3'"
                            class="h-1.5 rounded-full transition-all duration-300"></button>
                        <button @click="activeIdx = 2" :class="activeIdx === 2 ? 'bg-slate-800 w-8' : 'bg-gray-300 w-3'"
                            class="h-1.5 rounded-full transition-all duration-300"></button>
                    </div>
                </div>

                <div
                    class="md:col-span-1 bg-white rounded-xl p-6 border border-gray-100 text-center shadow-sm flex flex-col justify-center">
                    <div class="relative mx-auto mb-4">
                        <img src="https://i.pravatar.cc/80" class="rounded-full border-2 border-blue-100 p-1" />
                        <div class="absolute bottom-0 right-0 w-4 h-4 bg-green-500 border-2 border-white rounded-full">
                        </div>
                    </div>

                    <h4 class="font-bold text-gray-800">Welcome! Vasanth</h4>
                    <div class="mt-4 space-y-1 text-left bg-gray-50 p-3 rounded-lg">
                        <p class="text-[11px] flex justify-between text-gray-500 font-medium">Plan: <span
                                class="text-blue-600">Premium</span></p>
                        <p class="text-[11px] flex justify-between text-gray-500 font-medium">Expires in: <span
                                class="text-orange-600 font-bold">35 Days</span></p>
                        <p class="text-[11px] flex justify-between text-gray-500 font-medium">KYC: <span
                                class="text-green-600">Verified</span></p>
                    </div>

                    <button
                        class="bg-[#0939a4] hover:bg-blue-700 text-white text-xs font-bold px-4 py-3 rounded-xl mt-6 transition-colors shadow-lg shadow-blue-100">
                        View Market Calls
                    </button>
                </div>
            </div>

        </section>

        <!-- ================= WELCOME + HIGHLIGHTS ================= -->
        <section class="grid lg:grid-cols-1 gap-6">

            <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
            <!-- Market Highlights -->
            <div class="p-6 bg-gray-50 " x-data="{
                activeTab: 1,
                stocks: [
                    { id: 1, type: 'Buy', name: 'TATA Motors', price: '69.25', time: '17 DEC, 10:19 AM', change: '+1.45(2.14%)', entry: '642.50', target: '648.00', sl: '638.00', category: 'Intraday' },
                    { id: 2, type: 'Sell', name: 'HDFC Bank', price: '1650.10', time: '17 DEC, 10:20 AM', change: '-10.20(0.65%)', entry: '1660.00', target: '1640.00', sl: '1675.00', category: 'Intraday' },
                    { id: 3, type: 'Buy', name: 'Reliance', price: '2450.00', time: '17 DEC, 10:22 AM', change: '+25.00(1.02%)', entry: '2430.00', target: '2490.00', sl: '2410.00', category: 'Swing' },
                    { id: 4, type: 'Buy', name: 'Infosys', price: '1420.50', time: '17 DEC, 10:25 AM', change: '+5.45(0.38%)', entry: '1410.00', target: '1450.00', sl: '1395.00', category: 'Intraday' },
                    { id: 5, type: 'Sell', name: 'Wipro', price: '480.20', time: '17 DEC, 10:30 AM', change: '-2.10(0.42%)', entry: '485.00', target: '470.00', sl: '492.00', category: 'Intraday' },
                    { id: 6, type: 'Buy', name: 'ICICI Bank', price: '950.00', time: '17 DEC, 10:35 AM', change: '+12.00(1.25%)', entry: '940.00', target: '975.00', sl: '928.00', category: 'Short Term' },
                    { id: 7, type: 'Buy', name: 'SBI', price: '610.45', time: '17 DEC, 10:40 AM', change: '+8.30(1.35%)', entry: '605.00', target: '625.00', sl: '598.00', category: 'Intraday' },
                    { id: 8, type: 'Sell', name: 'Zomato', price: '124.00', time: '17 DEC, 10:45 AM', change: '-1.50(1.15%)', entry: '126.00', target: '118.00', sl: '130.00', category: 'Intraday' }
                ]
            }">

                <h2 class="text-2xl font-bold mb-6 text-[#0939a4]">Today's Market Highlights</h2>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">

                    <template x-for="(stock, index) in stocks" :key="stock.id">
                        <div x-show="(activeTab === 1 && index < 4) || (activeTab === 2 && index >= 4)"
                            x-transition:enter="transition ease-out duration-300"
                            x-transition:enter-start="opacity-0 transform scale-95"
                            x-transition:enter-end="opacity-100 transform scale-100"
                            class="relative bg-white rounded-2xl border border-gray-200 p-5 shadow-sm overflow-hidden">

                            <div :class="stock.type === 'Buy' ? 'bg-[#00c853]' : 'bg-[#ff3d00]'"
                                class="absolute top-0 left-0 text-white text-[10px] uppercase font-bold px-4 py-1 rounded-br-lg"
                                x-text="stock.type">
                            </div>

                            <div class="flex justify-end items-center gap-2 mb-2">
                                <span class="bg-blue-50 text-blue-600 text-[10px] font-semibold px-2 py-0.5 rounded"
                                    x-text="stock.category"></span>
                                <button class="text-gray-400">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none"
                                        viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                </button>
                                <span class="text-xs text-gray-500 font-medium">info</span>
                            </div>

                            <div class="flex justify-between items-start mb-1">
                                <h3 class="font-bold text-gray-800 text-lg" x-text="stock.name"></h3>
                                <span class="text-[#00c853] font-bold text-lg" x-text="stock.price"></span>
                            </div>

                            <div class="flex justify-between items-center mb-6">
                                <p class="text-[11px] text-gray-400 font-medium" x-text="stock.time"></p>
                                <p class="text-sm font-bold text-black" x-text="stock.change"></p>
                            </div>

                            <div class="flex justify-between text-center border-t border-gray-50 pt-4">
                                <div>
                                    <p class="text-gray-400 text-[12px] mb-1">Entry</p>
                                    <p class="text-[#00c853] font-bold text-sm" x-text="'₹' + stock.entry"></p>
                                </div>
                                <div>
                                    <p class="text-gray-400 text-[12px] mb-1">Target</p>
                                    <p class="text-black font-bold text-sm" x-text="'₹' + stock.target"></p>
                                </div>
                                <div>
                                    <p class="text-gray-400 text-[12px] mb-1">Stop-Loss</p>
                                    <p class="text-[#ff3d00] font-bold text-sm" x-text="'₹' + stock.sl"></p>
                                </div>
                            </div>
                        </div>
                    </template>
                </div>

                <div class="flex justify-center gap-2 mt-8">
                    <button @click="activeTab = 1" :class="activeTab === 1 ? 'bg-slate-800 w-10' : 'bg-gray-300 w-3'"
                        class="h-2 rounded-full transition-all duration-300 ease-in-out shadow-sm"></button>
                    <button @click="activeTab = 2" :class="activeTab === 2 ? 'bg-slate-800 w-10' : 'bg-gray-300 w-3'"
                        class="h-2 rounded-full transition-all duration-300 ease-in-out shadow-sm"></button>
                </div>
            </div>




        </section>

        <!-- ================= MOMENTUM & MOVERS ================= -->
        <section class="grid lg:grid-cols-2 gap-8 p-6 bg-gray-50" x-data="{
            momentumTab: 'Small Cap',
            timeFilter: '15 min',
            moversTab: 'Top Gainers'
        }">

            <div class="flex flex-col">
                <div class="flex items-center gap-2 mb-4">
                    <h3 class="text-2xl font-bold text-[#0939a4]">Stock in Momentum</h3>
                    <span
                        class="flex items-center gap-1 bg-green-50 text-green-600 text-[10px] font-bold px-2 py-0.5 rounded-full border border-green-100">
                        <span class="w-1.5 h-1.5 bg-green-500 rounded-full animate-pulse"></span> Live
                    </span>
                </div>

                <div class="flex border-b border-gray-200 mb-6">
                    <template x-for="tab in ['Small Cap', 'Mid Cap', 'Large Cap']">
                        <button @click="momentumTab = tab"
                            :class="momentumTab === tab ? 'border-b-2 border-black text-black font-bold' :
                                'text-gray-500 font-medium'"
                            class="pb-2 px-4 text-sm transition-all" x-text="tab"></button>
                    </template>
                </div>

                <div class="flex gap-3 mb-6">
                    <template x-for="time in ['15 min', '30 min', '1 day']">
                        <button @click="timeFilter = time"
                            :class="timeFilter === time ? 'bg-[#0939a4] text-white border-blue-600' :
                                'bg-white text-gray-600 border-gray-200'"
                            class="px-8 py-2 rounded-full text-sm font-bold border transition-all shadow-sm"
                            x-text="time"></button>
                    </template>
                </div>

                <div class="bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden">
                    <div class="bg-[#0939a4] text-white text-center py-2 text-xs font-bold uppercase tracking-wider">
                        Intraday Trends for you
                    </div>
                    <div class="p-4">
                        <table class="w-full">
                            <thead>
                                <tr class="text-gray-400 text-[11px] font-bold uppercase tracking-tight">
                                    <th class="text-left pb-4">Symbol</th>
                                    <th class="text-center pb-4" x-text="timeFilter + ' change'"></th>
                                    <th class="text-right pb-4">LTP</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-50">
                                <template
                                    x-for="stock in [
                                        {s: 'SHAKTIPUMP', c: '+13.65(+2.49%)', p: '585.00', pos: true},
                                        {s: 'JAINREC', c: '+3.90(+1.02%)', p: '391.35', pos: true},
                                        {s: 'BALRAMCHIN', c: '+5.90(+1.35%)', p: '443.00', pos: true},
                                        {s: 'PFOCUS', c: '-2.33(-1.13%)', p: '203.00', pos: false}
                                    ]">
                                    <tr class="hover:bg-gray-50 transition-colors">
                                        <td class="py-4 font-bold text-[#0939a4] text-sm" x-text="stock.s">
                                        </td>
                                        <td class="py-4 text-center font-bold text-sm"
                                            :class="stock.pos ? 'text-green-500' : 'text-red-500'" x-text="stock.c"></td>
                                        <td class="py-4 text-right font-bold text-[#0939a4] text-sm" x-text="stock.p"></td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="flex flex-col">
                <div class="flex items-center gap-2 mb-4">
                    <h3 class="text-2xl font-bold text-[#0939a4]">Market Movers</h3>
                    <span
                        class="flex items-center gap-1 bg-green-50 text-green-600 text-[10px] font-bold px-2 py-0.5 rounded-full border border-green-100">
                        <span class="w-1.5 h-1.5 bg-green-500 rounded-full animate-pulse"></span> Live
                    </span>
                </div>

                <div class="flex border-b border-gray-200 mb-6 overflow-x-auto scrollbar-none">
                    <template x-for="tab in ['Top Gainers', 'Top Losers', '52wk High', '52wk Low']">
                        <button @click="moversTab = tab"
                            :class="moversTab === tab ? 'border-b-2 border-black text-black font-bold' :
                                'text-gray-500 font-medium'"
                            class="pb-2 px-4 text-sm whitespace-nowrap transition-all" x-text="tab"></button>
                    </template>
                </div>

                <div class="bg-white rounded-3xl border border-gray-100 shadow-sm p-6 flex flex-col h-full">
                    <div class="space-y-6 flex-grow">
                        <template
                            x-for="mover in [
                                {s: 'TATAINVEST', n: 'Tata Investment Corporat...', v: '25,056.90', c: '112.60(-0.45%)', pos: true},
                                {s: 'MINDACORP', n: 'Minda Corporation Ltd..', v: '55,056.90', c: '388.60(-0.45%)', pos: true},
                                {s: 'SYRMA', n: 'Syrma SGS Technology Ltd..', v: '81,056.90', c: '112.60(-0.45%)', pos: true},
                                {s: 'SCI', n: 'Shipping Corporation of...', v: '62,056.90', c: '112.60(-0.45%)', pos: true}
                            ]">
                            <div class="flex justify-between items-start border-b border-gray-50 pb-4 last:border-0">
                                <div>
                                    <p class="font-bold text-[#0939a4] text-sm tracking-tight" x-text="mover.s"></p>
                                    <p class="text-[11px] font-medium text-gray-400" x-text="mover.n"></p>
                                </div>
                                <div class="text-right">
                                    <p class="font-bold text-[#0939a4] text-sm" x-text="mover.v"></p>
                                    <p class="text-[11px] font-bold"
                                        :class="mover.pos ? 'text-green-500' : 'text-red-500'" x-text="mover.c"></p>
                                </div>
                            </div>
                        </template>
                    </div>

                    <button
                        class="w-full bg-[#0939a4] hover:bg-blue-700 text-white font-bold py-4 rounded-2xl mt-8 transition-all shadow-lg shadow-blue-100 text-sm">
                        View All
                    </button>
                </div>
            </div>
        </section>

    </div>
@endsection
