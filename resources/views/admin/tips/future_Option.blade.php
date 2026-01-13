@extends('layouts.app')

@section('content')
    <div class="bg-[#f0f2f5] font-sans min-h-screen" x-data="{ showCategoryModal: false }">
        <div class="max-w-[1400px] mx-auto p-4">

            <form action="{{ route('tips.derivative.store') }}" method="POST" id="mainTipForm">
                @csrf
                <input type="hidden" name="tip_type" id="tip_type" value="future">
                <input type="hidden" name="category_id" id="selected_category" value="{{ old('category_id') }}">
                <input type="hidden" name="call_type" id="selected_call" value="{{ old('call_type', 'Buy') }}">
                <input type="hidden" name="option_type" id="selected_option_type" value="{{ old('option_type', 'CE') }}">

                <div class="flex justify-between items-center mb-4">
                    <div class="flex gap-2">
                        <a href="{{ route('admin.tips.create') }}"
                            class="w-[12rem] flex items-center space-x-2 bg-blue-700 text-[10px] font-black text-[#fdfdfd] px-3 py-3.5 my-3 rounded-lg border border-blue-100 hover:bg-blue-600 hover:text-white transition-all">
                            <i class="fa-solid fa-arrow-right-arrow-left"></i>
                            <span class="tracking-wider">GO TO EQUITY TIPS</span>
                        </a>

                        <a href="{{ route('admin.tips.index') }}"
                            class="w-[12rem] flex items-center space-x-2 bg-blue-700 text-[10px] font-black text-[#fdfdfd] px-3 py-3.5 my-3 rounded-lg border border-blue-100 hover:bg-blue-600 hover:text-white transition-all">
                            <i class="fa-solid fa-list"></i>
                            <span>SHOW ALL TIPS</span>
                        </a>
                    </div>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-[250px_1fr] gap-4">

                    <div class="space-y-4">
                        <div class="bg-white rounded-xl p-4 shadow-sm border border-gray-200">
                            <div class="flex justify-between items-center mb-3">
                                <h2
                                    class="text-[11px] font-black text-gray-400 uppercase tracking-widest flex items-center">
                                    <span class="w-2 h-2 bg-blue-500 rounded-full mr-2"></span> Category
                                </h2>

                                <button type="button" @click="showCategoryModal = true"
                                    class="w-6 h-6 flex items-center justify-center bg-emerald-50 text-emerald-600 rounded-full hover:bg-emerald-600 hover:text-white transition-all shadow-sm border border-emerald-100">
                                    <i class="fa-solid fa-plus text-[10px]"></i>
                                </button>
                            </div>

                            <div class="grid grid-cols-2 gap-1.5">
                                @foreach ($categories as $cat)
                                    <div class="category-item border border-gray-100 rounded-md p-2 text-[10px] font-bold text-center cursor-pointer select-box hover:bg-gray-50 {{ old('category_id') == $cat->id ? 'active-box' : '' }}"
                                        data-id="{{ $cat->id }}">
                                        {{ $cat->name }}
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <div class="bg-white rounded-xl p-4 shadow-sm border border-gray-200">
                            <h2
                                class="text-[11px] font-black text-gray-400 uppercase tracking-widest mb-3 flex items-center">
                                <span class="w-2 h-2 bg-purple-500 rounded-full mr-2"></span> Visibility
                            </h2>
                            <div class="grid grid-cols-1 gap-1.5">
                                @foreach ($plans as $plan)
                                    <div class="plan-checkbox">
                                        <input type="checkbox" name="plans[]" value="{{ $plan->id }}"
                                            id="plan_{{ $plan->id }}" class="hidden peer">
                                        <label for="plan_{{ $plan->id }}"
                                            class="block border border-gray-100 rounded-md p-2 text-[10px] font-bold text-center cursor-pointer transition-all peer-checked:bg-[#2a5298] peer-checked:text-white hover:bg-gray-50">
                                            {{ $plan->name }}
                                        </label>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <div class="space-y-4">
                        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                            <div
                                class="bg-gray-50 border-b border-gray-100 p-3 flex flex-wrap items-center justify-between gap-4">
                                <div class="flex items-center space-x-2 bg-white border rounded-lg p-1">
                                    <div class="px-4 py-1.5 text-[11px] font-black cursor-pointer select-box active-box rounded-md"
                                        data-single="instrument" data-type="future">FUTURE</div>
                                    <div class="px-4 py-1.5 text-[11px] font-black cursor-pointer select-box rounded-md"
                                        data-single="instrument" data-type="option">OPTION</div>
                                </div>

                                <div class="flex items-center space-x-2 bg-white border rounded-lg p-1">
                                    <div class="px-6 py-1.5 text-[11px] font-black cursor-pointer select-box active-box rounded-md"
                                        data-single="trade" data-value="Buy">BUY</div>
                                    <div class="px-6 py-1.5 text-[11px] font-black cursor-pointer select-box rounded-md"
                                        data-single="trade" data-value="Sell">SELL</div>
                                </div>
                            </div>

                            <div class="p-6">
                                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                                    <div>
                                        <label class="block text-[10px] font-black text-gray-400 uppercase mb-1">STOCK
                                            Name</label>
                                        <input type="text" name="stock_name" value="{{ old('stock_name') }}" required
                                            class="w-full border-b-2 border-gray-100 focus:border-[#2a5298] py-2 text-base font-bold uppercase outline-none transition-all"
                                            placeholder="NIFTY / RELIANCE">
                                    </div>
                                    <div>
                                        <label
                                            class="block text-[10px] font-black text-gray-400 uppercase mb-1">Exchange</label>
                                        <select name="exchange"
                                            class="w-full border-b-2 border-gray-100 focus:border-[#2a5298] py-2 text-base font-bold outline-none bg-transparent">
                                            <option value="NSE">NSE</option>
                                            <option value="MCX">MCX</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label class="block text-[10px] font-black text-gray-400 uppercase mb-1">Expiry
                                            Date</label>
                                        <input type="date" name="expiry_date"
                                            class="w-full border-b-2 border-gray-100 focus:border-[#2a5298] py-2 text-base font-bold outline-none">
                                    </div>
                                </div>

                                <div id="optionFields"
                                    class="hidden bg-blue-50/50 p-4 rounded-xl border border-blue-100 grid grid-cols-2 gap-6 mb-8 animate-fade-in">
                                    <div>
                                        <label class="block text-[10px] font-black text-blue-600 uppercase mb-2">Option
                                            Type</label>
                                        <div class="flex bg-white rounded-lg p-1 border border-blue-200">
                                            <div class="flex-1 py-1.5 text-[10px] font-bold text-center cursor-pointer select-box active-box rounded-md"
                                                data-single="cepe" data-value="CE">CALL (CE)</div>
                                            <div class="flex-1 py-1.5 text-[10px] font-bold text-center cursor-pointer select-box rounded-md"
                                                data-single="cepe" data-value="PE">PUT (PE)</div>
                                        </div>
                                    </div>
                                    <div>
                                        <label class="block text-[10px] font-black text-blue-600 uppercase mb-2">Strike
                                            Price</label>
                                        <input type="number" name="strike_price" placeholder="0.00"
                                            class="w-full bg-white border border-blue-200 rounded-lg p-2.5 text-sm font-bold outline-none focus:ring-2 focus:ring-blue-400">
                                    </div>
                                </div>

                                <div class="bg-gray-900 rounded-2xl p-1 shadow-inner">
                                    <div class="grid grid-cols-2 md:grid-cols-5 gap-px">
                                        <div class="bg-white p-4 rounded-tl-xl md:rounded-l-xl">
                                            <label class="block text-[9px] font-black text-blue-500 uppercase mb-1">Entry
                                                Price</label>
                                            <input type="number" step="0.01" name="entry_price" id="entry_price"
                                                placeholder="0.00" class="w-full text-xl font-black outline-none">
                                        </div>
                                        <div class="bg-white p-4">
                                            <label
                                                class="block text-[9px] font-black text-yellow-600 uppercase mb-1">Current
                                                Market</label>
                                            <input type="number" step="0.01" name="cmp_price" id="cmp_price"
                                                placeholder="0.00"
                                                class="w-full text-xl font-black outline-none text-yellow-600">
                                        </div>
                                        <div class="bg-white p-4">
                                            <label class="block text-[9px] font-black text-green-500 uppercase mb-1">Target
                                                01</label>
                                            <input type="number" step="0.01" name="target_price" id="target_1"
                                                placeholder="0.00"
                                                class="w-full text-xl font-black outline-none text-green-600">
                                        </div>
                                        <div class="bg-white p-4">
                                            <label
                                                class="block text-[9px] font-black text-emerald-600 uppercase mb-1">Target
                                                02</label>
                                            <input type="number" step="0.01" name="target_price_2" id="target_2"
                                                placeholder="0.00"
                                                class="w-full text-xl font-black outline-none text-emerald-700">
                                        </div>
                                        <div class="bg-white p-4 rounded-br-xl md:rounded-r-xl">
                                            <label class="block text-[9px] font-black text-red-500 uppercase mb-1">Stop
                                                Loss</label>
                                            <input type="number" step="0.01" name="stop_loss" id="stop_loss"
                                                placeholder="0.00"
                                                class="w-full text-xl font-black outline-none text-red-600">
                                        </div>
                                    </div>
                                </div>

                                <div class="mt-8 flex items-center justify-between gap-4">
                                    <button type="reset" onclick="window.location.reload()"
                                        class="text-[10px] font-black text-gray-400 hover:text-red-500 uppercase tracking-widest transition-colors">
                                        Clear Draft
                                    </button>
                                    <button type="submit"
                                        class="bg-[#2a5298] text-white px-12 py-3.5 rounded-xl font-black text-xs shadow-lg hover:shadow-[#2a5298]/30 transition-all uppercase tracking-[2px]">
                                        Publish Tip Now
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>

        {{-- CATEGORY CREATION MODAL --}}
        <div x-show="showCategoryModal" x-cloak x-transition.opacity
            class="fixed inset-0 bg-gray-900/60 backdrop-blur-sm flex items-center justify-center z-[110] p-4">

            <div @click.away="showCategoryModal = false"
                class="bg-white w-full max-w-md rounded-[24px] shadow-2xl overflow-hidden border border-gray-100 animate-fade-in">

                <div class="p-6 border-b border-gray-50 flex justify-between items-center bg-gray-50/50">
                    <h3 class="text-xs font-black text-gray-900 uppercase tracking-[0.2em]">Create New Category</h3>
                    <button @click="showCategoryModal = false"
                        class="text-gray-400 hover:text-gray-900 transition-colors">
                        <i class="fa-solid fa-xmark text-lg"></i>
                    </button>
                </div>

                <form action="{{ route('admin.tips.category.store') }}" method="POST" class="p-6 space-y-5">
                    @csrf
                    <div>
                        <label class="block text-[10px] font-black text-gray-400 uppercase mb-2 tracking-widest">Category
                            Name</label>
                        <input type="text" name="name" required autofocus placeholder="e.g. Intraday, Jackpot"
                            class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 text-sm font-bold outline-none focus:ring-4 focus:ring-emerald-500/10 focus:border-emerald-500 transition-all">
                        @error('name')
                            <p class="text-red-500 text-[10px] mt-2 font-bold">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex gap-3 pt-2">
                        <button type="button" @click="showCategoryModal = false"
                            class="flex-1 py-3.5 bg-gray-100 text-gray-500 rounded-xl font-black text-[10px] uppercase tracking-widest hover:bg-gray-200 transition-all">
                            Cancel
                        </button>
                        <button type="submit"
                            class="flex-1 py-3.5 bg-emerald-600 text-white rounded-xl font-black text-[10px] uppercase tracking-widest hover:bg-emerald-700 shadow-lg shadow-emerald-100 transition-all">
                            Publish Category
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <script>
        // Tab Selection Logic
        document.querySelectorAll('.select-box').forEach(box => {
            box.addEventListener('click', () => {
                const group = box.dataset.single;
                const isCategory = box.classList.contains('category-item');

                if (isCategory) {
                    document.querySelectorAll('.category-item').forEach(b => b.classList.remove(
                        'active-box'));
                    box.classList.add('active-box');
                    document.getElementById('selected_category').value = box.dataset.id;
                    return;
                }

                if (group) {
                    document.querySelectorAll(`[data-single="${group}"]`).forEach(b => b.classList.remove(
                        'active-box'));
                    box.classList.add('active-box');

                    if (group === 'instrument') {
                        const type = box.dataset.type;
                        document.getElementById('tip_type').value = type;
                        const optionFields = document.getElementById('optionFields');
                        type === 'option' ? optionFields.classList.remove('hidden') : optionFields.classList
                            .add('hidden');
                    }
                    if (group === 'trade') document.getElementById('selected_call').value = box.dataset
                        .value;
                    if (group === 'cepe') document.getElementById('selected_option_type').value = box
                        .dataset.value;
                }
            });
        });

        // Advanced Auto Calculation
        const entryInput = document.getElementById('entry_price');
        const cmpInput = document.getElementById('cmp_price');
        const t1Input = document.getElementById('target_1');
        const t2Input = document.getElementById('target_2');
        const slInput = document.getElementById('stop_loss');

        entryInput.addEventListener('input', () => {
            const val = parseFloat(entryInput.value) || 0;
            if (val > 0) {
                cmpInput.value = (val * 0.999).toFixed(2);
                t1Input.value = (val * 1.025).toFixed(2); // +2.5%
                t2Input.value = (val * 1.05).toFixed(2); // +5%
                slInput.value = (val * 0.98).toFixed(2); // -2%
            }
        });
    </script>

    <style>
        /* Essential for Alpine.js to hide elements before JS loads */
        [x-cloak] {
            display: none !important;
        }

        .active-box {
            background-color: #2a5298 !important;
            color: white !important;
            border-color: #2a5298 !important;
        }

        .select-box {
            transition: all 0.15s ease-in-out;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(5px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .animate-fade-in {
            animation: fadeIn 0.2s ease-out forwards;
        }
    </style>
@endsection
