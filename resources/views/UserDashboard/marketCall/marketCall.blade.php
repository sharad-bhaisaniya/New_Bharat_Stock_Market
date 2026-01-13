@extends('layouts.userdashboard')



@section('content')

    <div class="space-y-10 pb-10" x-cloak x-data="{

        callTab: '{{ $categories->first()->name ?? '' }}',

        highlights: {{ $highlights->toJson() }},

        marketCalls: {{ $marketCalls->toJson() }},

        categories: {{ $categories->toJson() }},

        userPlanId: {{ $activeSubscription->service_plan_id ?? 'null' }},

        userDurationId: {{ $activeSubscription->service_plan_duration_id ?? 'null' }},

    

      hasAccess(tip) {
    if (!this.userPlanId) return false;
    if (!tip.plan_access) return false;

    return tip.plan_access.some(access =>
        access.service_plan_id === this.userPlanId
    );
},


    

        countTipsInTab(tabName) {

            return this.marketCalls.filter(call => call.category && call.category.name === tabName).length;

        }

    }">



        <section x-show="highlights.length > 0">

            <h2 class="text-2xl font-bold mb-6 text-[#0939a4]">Today's Market Highlights</h2>

            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">

                <template x-for="item in highlights" :key="item.id">

                    <div class="relative group">

                        <div class="bg-white rounded-3xl border border-gray-100 shadow-sm relative overflow-hidden p-5 transition-all"

                            :class="!hasAccess(item) ? 'blur-[5px] pointer-events-none' : 'hover:shadow-md'">



                            <div :class="item.call_type === 'BUY' ? 'bg-[#00c853]' : 'bg-[#ff3d00]'"

                                class="absolute top-0 left-0 px-5 py-1 text-white text-[10px] font-bold rounded-br-xl uppercase"

                                x-text="item.call_type"></div>



                            <div class="flex justify-end gap-2 mb-4">

                                <span class="bg-blue-50 text-blue-600 text-[9px] font-bold px-2 py-0.5 rounded uppercase"

                                    x-text="item.category?.name"></span>

                            </div>



                            <div class="flex justify-between items-start mb-1">

                                <h4 class="font-bold text-gray-800 text-lg" x-text="item.stock_name"></h4>

                                <span :class="item.call_type === 'BUY' ? 'text-[#00c853]' : 'text-[#ff3d00]'"

                                    class="font-bold text-lg">₹<span x-text="item.entry_price"></span></span>

                            </div>



                            <div class="flex justify-between items-center mb-6 text-[11px] font-bold">

                                <span class="text-gray-400"

                                    x-text="new Date(item.created_at).toLocaleDateString('en-GB', { day: 'numeric', month: 'short' })"></span>

                                <span class="text-gray-900" x-text="item.exchange"></span>

                            </div>



                            <div class="grid grid-cols-3 text-center border-t border-gray-50 pt-4">

                                <div>

                                    <p class="text-gray-400 text-[11px] font-bold mb-1">Entry</p>

                                    <p class="text-[#00c853] font-bold text-sm" x-text="'₹'+item.entry_price"></p>

                                </div>

                                <div>

                                    <p class="text-gray-400 text-[11px] font-bold mb-1">Target</p>

                                    <p class="text-gray-900 font-bold text-sm" x-text="'₹'+item.target_price"></p>

                                </div>

                                <div>

                                    <p class="text-gray-400 text-[11px] font-bold mb-1">Stop-Loss</p>

                                    <p class="text-[#ff3d00] font-bold text-sm" x-text="'₹'+item.stop_loss"></p>

                                </div>

                            </div>

                        </div>



                        <template x-if="!hasAccess(item)">

                            <a href="{{ url('/settings') }}"

                                class="absolute inset-0 flex flex-col items-center justify-center bg-white/40 backdrop-blur-[3px] rounded-3xl z-10 group hover:bg-white/70">

                                <div

                                    class="bg-white p-3 rounded-full shadow-xl border mb-3 group-hover:scale-110 transition-transform">

                                    <svg class="w-6 h-6 text-gray-600" fill="none" stroke="currentColor"

                                        viewBox="0 0 24 24">

                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"

                                            d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z">

                                        </path>

                                    </svg>

                                </div>

                                <p

                                    class="hidden group-hover:block text-[12px] text-[#0939a4] font-black uppercase tracking-tighter">

                                    Upgrade Plan →</p>

                            </a>

                        </template>

                    </div>

                </template>

            </div>

        </section>



        <section>

            <h2 class="text-2xl font-bold mb-6 text-[#0939a4]">Market Calls</h2>



            <div class="flex border-b border-gray-200 mb-8 overflow-x-auto scrollbar-none gap-8">

                <template x-for="cat in categories" :key="cat.id">

                    <button @click="callTab = cat.name"

                        :class="callTab === cat.name ? 'border-b-4 border-[#0939a4] text-[#0939a4] font-extrabold' :

                            'text-[#0939a4] font-medium'"

                        class="pb-3 px-1 text-sm whitespace-nowrap transition-all uppercase tracking-tight">

                        <span x-text="cat.name"></span>

                        <span class="ml-1  text-[10px]" x-text="'(' + countTipsInTab(cat.name) + ')'"></span>

                    </button>

                </template>

            </div>



            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">

                <template x-for="call in marketCalls" :key="call.id">

                    <template x-if="call.category && call.category.name === callTab">

                        <div class="relative group">

                            <div class="bg-white rounded-3xl border border-gray-100 shadow-sm relative overflow-hidden p-5 transition-all"

                                :class="!hasAccess(call) ? 'blur-[5px] pointer-events-none' : 'hover:shadow-md'">



                                <div :class="call.call_type === 'BUY' ? 'bg-[#00c853]' : 'bg-[#ff3d00]'"

                                    class="absolute top-0 left-0 px-5 py-1 text-white text-[10px] font-bold rounded-br-xl uppercase"

                                    x-text="call.call_type"></div>



                                <div class="flex justify-end mb-4">

                                    <span

                                        class="bg-blue-50 text-blue-600 text-[9px] font-bold px-2 py-0.5 rounded uppercase"

                                        x-text="call.category.name"></span>

                                </div>



                                <div class="flex justify-between items-start mb-1">

                                    <h4 class="font-bold text-gray-800 text-lg" x-text="call.stock_name"></h4>

                                    <span :class="call.call_type === 'BUY' ? 'text-[#00c853]' : 'text-[#ff3d00]'"

                                        class="font-bold text-lg">₹<span x-text="call.entry_price"></span></span>

                                </div>



                                <div class="flex justify-between items-center mb-6 text-[11px] font-bold">

                                    <span class="text-gray-400"

                                        x-text="new Date(call.created_at).toLocaleDateString('en-GB')"></span>

                                    <span class="text-gray-900" x-text="call.exchange"></span>

                                </div>



                                <div class="grid grid-cols-3 text-center border-t border-gray-50 pt-4">

                                    <div>

                                        <p class="text-gray-400 text-[11px] font-bold mb-1">Entry</p>

                                        <p class="text-[#00c853] font-bold text-sm" x-text="'₹'+call.entry_price"></p>

                                    </div>

                                    <div>

                                        <p class="text-gray-400 text-[11px] font-bold mb-1">Target</p>

                                        <p class="text-gray-900 font-bold text-sm" x-text="'₹'+call.target_price"></p>

                                    </div>

                                    <div>

                                        <p class="text-gray-400 text-[11px] font-bold mb-1">Stop-Loss</p>

                                        <p class="text-[#ff3d00] font-bold text-sm" x-text="'₹'+call.stop_loss"></p>

                                    </div>

                                </div>

                            </div>



                            <template x-if="!hasAccess(call)">

                                <a href="{{ url('/settings') }}"

                                    class="absolute inset-0 z-10 flex flex-col items-center justify-center bg-white/40 backdrop-blur-[2px] rounded-3xl group hover:bg-white/70 transition-all">

                                    <div

                                        class="bg-white rounded-full p-2 shadow-md border mb-2 group-hover:scale-110 transition-transform">

                                        <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor"

                                            viewBox="0 0 24 24">

                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"

                                                d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z">

                                            </path>

                                        </svg>

                                    </div>

                                    <p

                                        class="hidden group-hover:block text-[12px] text-black font-black uppercase tracking-tighter">

                                        Upgrade Plan →</p>

                                </a>

                            </template>

                        </div>

                    </template>

                </template>



                <div x-show="countTipsInTab(callTab) === 0"

                    class="col-span-full py-20 text-center bg-gray-50 rounded-3xl border border-dashed">

                    <p class="text-gray-400 text-sm font-medium">No active calls available in <span

                            class="text-black font-bold" x-text="callTab"></span></p>

                </div>

            </div>

        </section>

    </div>



    <style>

        [x-cloak] {

            display: none !important;

        }



        .scrollbar-none::-webkit-scrollbar {

            display: none;

        }



        .scrollbar-none {

            -ms-overflow-style: none;

            scrollbar-width: none;

        }

    </style>

@endsection