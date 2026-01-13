@extends('layouts.app')

@section('content')
    <div x-data="{
        openEdit: false,
        editItem: {},
        editAction: ''
    }" class="mx-auto bg-white shadow rounded-lg p-4">

        <h2 class="text-sm font-semibold mb-4">Header Preview</h2>

        <!-- HEADER PREVIEW -->
        <header class="w-full border-b pb-3 flex items-center justify-between px-10">

            <div class="flex items-center gap-2">
                <div class="w-6 h-6 [&>svg]:w-6 [&>svg]:h-6">
                    {!! $settings?->logo_svg !!}
                </div>

                <span class="font-semibold text-sm">
                    {{ $settings->website_name ?? 'Site Name' }}
                </span>
            </div>

            @php
                $headerMenus = $menus->where('show_in_header', 1);
                $firstFive = $headerMenus->take(5);
                $remaining = $headerMenus->skip(5);
            @endphp

            <nav class="flex items-center gap-6 relative" x-data="{ openMore: false }">

                {{-- FIRST 5 LINKS --}}
                @foreach ($firstFive as $m)
                    <a href="{{ $m->link }}" class="text-gray-600 text-xs hover:text-blue-600 relative group">
                        {{ $m->title }}

                        @if (request()->is($m->slug))
                            <span
                                class="absolute left-1/2 -bottom-1 w-4 h-[2px] bg-blue-600 rounded -translate-x-1/2"></span>
                        @endif

                        <span
                            class="absolute left-1/2 -bottom-1 w-0 group-hover:w-4 transition-all
                h-[2px] bg-blue-600 rounded -translate-x-1/2"></span>
                    </a>
                @endforeach

                {{-- MORE DROPDOWN TRIGGER --}}
                @if ($remaining->count() > 0)
                    <button @click="openMore = !openMore" class="text-gray-600 text-xs hover:text-blue-600 relative">
                        More ▾
                    </button>

                    {{-- DROPDOWN --}}
                    <div x-show="openMore" @click.outside="openMore = false" x-transition
                        class="absolute top-6 right-0 bg-white shadow border rounded w-40 py-2 z-50">

                        @foreach ($remaining as $m)
                            <a href="{{ $m->link }}"
                                class="block text-gray-600 text-xs px-3 py-1 hover:bg-blue-50 hover:text-blue-600">
                                {{ $m->title }}
                            </a>
                        @endforeach

                    </div>
                @endif

            </nav>


            @if ($settings && $settings->button_active)
                <a href="{{ $settings->button_link ?? '#' }}"
                    class="bg-blue-600 text-white text-xs px-4 py-1.5 rounded-full">
                    {{ $settings->button_text ?? 'Sign In' }}
                </a>
            @endif

        </header>

        <!-- MENUS TABLE -->
        <div class="mt-6">
            <div class="flex justify-between mb-3">
                <h3 class="text-sm font-semibold">Manage Menu Items</h3>
                <a href="{{ route('admin.header-menus.create') }}"
                    class="bg-blue-600 text-white text-xs px-3 py-1.5 rounded">
                    + Add Menu Item
                </a>
            </div>

            <table class="w-full text-xs border rounded">
                <thead class="bg-gray-100 text-gray-600">
                    <tr>
                        <th class="p-2">#</th>
                        <th class="p-2">Title</th>
                        <th class="p-2">Slug</th>
                        <th class="p-2 text-center">Order</th>
                        <th class="p-2 text-center">Show Header</th>
                        <th class="p-2 text-center">Status</th>
                        <th class="p-2 text-center">Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($menus as $i => $m)
                        <tr class="border-b">
                            <td class="p-2">{{ $i + 1 }}</td>
                            <td class="p-2">{{ $m->title }}</td>
                            <td class="p-2">{{ $m->slug }}</td>
                            <td class="p-2 text-center">{{ $m->order_no }}</td>

                            <td class="p-2 text-center">
                                {!! $m->show_in_header
                                    ? '<span class="text-green-600 font-semibold">Yes</span>'
                                    : '<span class="text-gray-400 font-semibold">No</span>' !!}
                            </td>

                            <td class="p-2 text-center">
                                <button @click="toggleStatus('{{ route('admin.header-menus.toggle', $m) }}')"
                                    class="text-[10px] px-2 py-1 rounded {{ $m->status ? 'bg-green-600' : 'bg-red-500' }} text-white">
                                    {{ $m->status ? 'Active' : 'Inactive' }}
                                </button>
                            </td>

                            <td class="p-2 text-center flex justify-center gap-2">
                                <button
                                    @click="
                                    openEdit = true; 
                                    editItem = @js($m); 
                                    editAction = '{{ route('admin.header-menus.quick-update', $m) }}'
                                "
                                    class="text-yellow-600 text-[10px] px-2 py-1 border rounded">
                                    Edit
                                </button>

                                <form action="{{ route('admin.header-menus.destroy', $m) }}" method="POST"
                                    onsubmit="return confirm('Delete this menu?')">
                                    @csrf @method('DELETE')
                                    <button class="text-red-600 text-[10px] px-2 py-1 border rounded">
                                        Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="p-2 text-center text-gray-400">No menu items found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
            <div class="mt-4 flex justify-center">
                {{ $menus->links('pagination.dots') }}
            </div>
        </div>

        <!-- EDIT MODAL -->
        <div x-show="openEdit" x-transition class="fixed inset-0 bg-black/40 flex items-center justify-center z-50">
            <div class="bg-white w-96 p-4 rounded shadow-lg" @click.outside="openEdit=false">
                <h3 class="text-sm font-semibold mb-3">Edit Menu</h3>

                <form :action="editAction" method="POST">
                    @csrf
                    @method('PATCH')

                    <div class="grid gap-2 text-xs">

                        <label>Title</label>
                        <input type="text" name="title" x-model="editItem.title" class="border px-2 py-1 rounded">

                        <label>Slug</label>
                        <input type="text" name="slug" x-model="editItem.slug" class="border px-2 py-1 rounded">

                        <label>Link</label>
                        <input type="text" name="link" x-model="editItem.link" class="border px-2 py-1 rounded">

                        <label>Order</label>
                        <input type="number" name="order_no" x-model="editItem.order_no" class="border px-2 py-1 rounded">

                        <label>Show in Header?</label>
                        <input type="hidden" name="show_in_header" value="0">
                        <input type="checkbox" name="show_in_header" value="1" x-model="editItem.show_in_header">
                    </div>

                    <div class="mt-3 flex justify-end gap-2">
                        <button type="button" @click="openEdit=false"
                            class="bg-gray-300 px-3 py-1 rounded text-xs">Cancel</button>
                        <button class="bg-blue-600 text-white px-3 py-1 rounded text-xs">Update</button>
                    </div>

                </form>
            </div>
        </div>

    </div>

    <!-- AJAX -->
    <script>
        function toggleStatus(url) {
            fetch(url, {
                    method: 'PATCH',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json'
                    }
                })
                .then(res => res.json())
                .then(() => location.reload());
        }
    </script>
@endsection
