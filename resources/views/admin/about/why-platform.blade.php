@extends('layouts.app')

@section('content')
    <link href="https://cdn.quilljs.com/1.3.7/quill.snow.css" rel="stylesheet">

    <div x-data="whyPlatformForm()" x-init="init()" class="max-w-7xl mx-auto grid grid-cols-12 gap-5 text-xs">

        <!-- ================= LEFT SIDEBAR ================= -->
        <aside class="col-span-4 bg-white rounded-lg shadow p-4">

            <div class="flex justify-between items-center mb-3">
                <h3 class="font-semibold text-xs">Why Platform</h3>
                <button @click="createNew()" class="text-blue-600 text-xs">➕ New</button>
            </div>

            <div class="space-y-2">
                @foreach ($sections as $s)
                    <div class="border rounded px-3 py-2 cursor-pointer flex justify-between items-center hover:bg-gray-50"
                        :class="{
                            'bg-blue-50 border-blue-300': section.id === {{ $s->id }},
                            'opacity-50': {{ $s->is_active ? 'false' : 'true' }}
                        }"
                        @click="loadSection(
                        {{ $s->id }},
                        @js($s->badge),
                        @js($s->heading),
                        @js($s->subheading),
                        @js($s->closing_text),
                        @js($s->contents->first()?->content ?? ''),
                        @js($s->getFirstMediaUrl('why_platform_image')),
                        {{ $s->is_active ? 'true' : 'false' }}
                    )">
                        <div>
                            <p class="font-medium text-[11px]">
                                {{ Str::limit($s->heading, 35) }}
                            </p>
                            <p class="text-[10px] text-gray-600">
                                {{ $s->subheading }}
                            </p>
                        </div>

                        <!-- Active / Inactive dot -->
                        <span class="w-2 h-2 rounded-full" style="background: {{ $s->is_active ? '#22c55e' : '#ef4444' }}">
                        </span>
                    </div>
                @endforeach
            </div>
        </aside>

        <!-- ================= RIGHT FORM ================= -->
        <main class="col-span-8 bg-white rounded-lg shadow p-5">

            <div class="flex justify-between items-center mb-4">
                <h2 class="font-semibold text-sm"
                    x-text="section.id ? 'Edit Why Platform Section' : 'Create Why Platform Section'"></h2>

                <!-- DELETE BUTTON -->
                <template x-if="section.id">
                    <form method="POST" :action="`{{ url('admin/about/why-platform') }}/${section.id}`"
                        @submit.prevent="confirmDelete($event)">
                        @csrf
                        @method('DELETE')
                        <button class="text-red-600 text-xs hover:underline">
                            Delete
                        </button>
                    </form>
                </template>
            </div>

            <form method="POST" action="{{ url('admin/about/why-platform/store') }}" enctype="multipart/form-data"
                @submit="prepareSubmit()" class="space-y-5">
                @csrf

                <input type="hidden" name="id" x-model="section.id">

                <!-- ================= BASIC FIELDS ================= -->
                <div class="grid grid-cols-2 gap-3">

                    <input class="border rounded px-2 py-1" name="badge" placeholder="Badge" x-model="section.badge">

                    <input class="border rounded px-2 py-1" name="subheading" placeholder="Subheading"
                        x-model="section.subheading">

                    <textarea class="border rounded px-2 py-1 col-span-2" rows="2" name="heading" placeholder="Main heading"
                        x-model="section.heading"></textarea>

                    <!-- IMAGE -->
                    <input type="file" name="image" @change="previewImage($event)" class="col-span-2 text-[11px]">

                    <template x-if="imagePreview">
                        <img :src="imagePreview" class="col-span-2 h-40 object-cover rounded border">
                    </template>

                    <textarea class="border rounded px-2 py-1 col-span-2" rows="2" name="closing_text" placeholder="Closing text"
                        x-model="section.closing_text"></textarea>

                    <!-- ACTIVE TOGGLE -->
                    <div class="flex items-center gap-2 col-span-2">
                        <input type="checkbox" name="is_active" value="1" x-model="section.is_active">
                        <span>Active</span>
                    </div>
                </div>

                <!-- ================= SINGLE QUILL EDITOR ================= -->
                <div class="border-t pt-4">
                    <h3 class="font-semibold text-xs mb-2">Content</h3>

                    <div id="editor" class="bg-white"></div>

                    <input type="hidden" name="paragraphs[0][content]" :value="editorHtml">
                    <input type="hidden" name="paragraphs[0][sort_order]" value="0">
                </div>

                <div class="flex justify-end pt-4">
                    <button class="bg-blue-600 text-white px-4 py-2 rounded text-xs">
                        Save Section
                    </button>
                </div>
            </form>
        </main>
    </div>

    <script src="https://cdn.quilljs.com/1.3.7/quill.js"></script>

    <script>
        function whyPlatformForm() {
            return {
                section: {
                    id: null,
                    badge: '',
                    heading: '',
                    subheading: '',
                    closing_text: '',
                    is_active: true,
                },

                editor: null,
                editorHtml: '',
                imagePreview: null,

                init() {
                    this.$nextTick(() => {
                        if (this.editor) return;

                        this.editor = new Quill('#editor', {
                            theme: 'snow',
                            placeholder: 'Write content...',
                            modules: {
                                toolbar: [
                                    ['bold', 'italic'],
                                    [{
                                        list: 'ordered'
                                    }, {
                                        list: 'bullet'
                                    }],
                                    ['link'],
                                    ['clean']
                                ]
                            }
                        });

                        this.editor.on('text-change', () => {
                            this.editorHtml = this.editor.root.innerHTML;
                        });
                    });
                },

                loadSection(id, badge, heading, subheading, closingText, content, image, isActive) {
                    this.section = {
                        id,
                        badge,
                        heading,
                        subheading,
                        closing_text: closingText,
                        is_active: isActive
                    };

                    this.editorHtml = content ?? '';
                    this.imagePreview = image ?? null;

                    this.$nextTick(() => {
                        this.editor.root.innerHTML = this.editorHtml;
                    });
                },

                createNew() {
                    this.section = {
                        id: null,
                        badge: '',
                        heading: '',
                        subheading: '',
                        closing_text: '',
                        is_active: true
                    };

                    this.editorHtml = '';
                    this.imagePreview = null;

                    this.$nextTick(() => {
                        this.editor.root.innerHTML = '';
                    });
                },

                previewImage(e) {
                    const file = e.target.files[0];
                    if (file) {
                        this.imagePreview = URL.createObjectURL(file);
                    }
                },

                prepareSubmit() {
                    this.editorHtml = this.editor.root.innerHTML;
                },

                confirmDelete(e) {
                    if (!confirm('Are you sure you want to delete this section?')) return;
                    e.target.submit();
                }
            }
        }
    </script>
@endsection
