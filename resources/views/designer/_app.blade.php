@push('head')
<style>
    [x-cloak] { display: none !important; }
    .canvas-shell { background-image: linear-gradient(45deg, #f1f5f9 25%, transparent 25%), linear-gradient(-45deg, #f1f5f9 25%, transparent 25%), linear-gradient(45deg, transparent 75%, #f1f5f9 75%), linear-gradient(-45deg, transparent 75%, #f1f5f9 75%); background-size: 20px 20px; background-position: 0 0, 0 10px, 10px -10px, -10px 0px; }
    .designer-object[data-selected="true"] { outline: 2px solid #6366f1 !important; outline-offset: 2px; }
    .designer-object { cursor: move; user-select: none; }
    .designer-object[data-editable="false"] { cursor: default; }
</style>
@endpush

<div x-data="cardDesigner({
        templateId: {{ $templateId ?? 'null' }},
        name: @js($name ?? 'Custom Card'),
        price: {{ (float) ($price ?? 4.99) }},
        width: {{ $width ?? 1050 }},
        height: {{ $height ?? 600 }},
        design: @js($design),
        saveUrl: @js(route('designer.save')),
        cartUrl: @js(route('cart.index')),
        csrf: @js(csrf_token()),
     })"
     x-init="init()"
     class="relative">

    <div class="border-b border-slate-200 bg-white">
        <div class="mx-auto flex max-w-[1600px] items-center justify-between gap-4 px-4 py-3 sm:px-6">
            <div class="flex items-center gap-3">
                <a href="{{ $backUrl ?? route('templates.index') }}" class="grid h-9 w-9 place-items-center rounded-full text-slate-700 hover:bg-slate-100">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M19 12H5M12 19l-7-7 7-7"/></svg>
                </a>
                <div>
                    <p class="text-xs text-slate-500">Customizing</p>
                    <input type="text" x-model="name" class="font-display text-base font-semibold text-slate-900 bg-transparent border-0 p-0 focus:ring-0 focus:outline-none">
                </div>
            </div>
            <div class="hidden items-center gap-3 md:flex">
                <button @click="undo()" :disabled="!canUndo" class="rounded-full p-2 text-slate-700 hover:bg-slate-100 disabled:opacity-40">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 7v6h6"/><path d="M21 17a9 9 0 0 0-15-6.7L3 13"/></svg>
                </button>
                <button @click="redo()" :disabled="!canRedo" class="rounded-full p-2 text-slate-700 hover:bg-slate-100 disabled:opacity-40">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 7v6h-6"/><path d="M3 17a9 9 0 0 1 15-6.7L21 13"/></svg>
                </button>
                <div class="flex items-center gap-2 rounded-full bg-slate-100 p-1">
                    <button @click="zoom = Math.max(0.2, zoom - 0.1)" class="grid h-8 w-8 place-items-center rounded-full text-slate-700 hover:bg-white">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14"/></svg>
                    </button>
                    <span class="min-w-12 text-center text-xs font-semibold tabular-nums" x-text="Math.round(zoom * 100) + '%'"></span>
                    <button @click="zoom = Math.min(2, zoom + 0.1)" class="grid h-8 w-8 place-items-center rounded-full text-slate-700 hover:bg-white">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M12 5v14M5 12h14"/></svg>
                    </button>
                </div>
            </div>
            <div class="flex items-center gap-2">
                <input type="number" x-model.number="quantity" min="1" max="99" class="w-20 rounded-full border border-slate-200 px-4 py-2 text-sm focus:border-indigo-400 focus:outline-none">
                <button @click="addToCart()" :disabled="loading"
                        class="inline-flex items-center gap-2 rounded-full bg-slate-900 px-5 py-2.5 text-sm font-semibold text-white shadow hover:bg-indigo-600 disabled:opacity-60">
                    <svg x-show="!loading" xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.7 13.4a2 2 0 0 0 2 1.6h9.7a2 2 0 0 0 2-1.6L23 6H6"/></svg>
                    <svg x-show="loading" x-cloak class="h-4 w-4 animate-spin" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10" stroke-opacity=".25"/><path d="M12 2a10 10 0 0 1 10 10"/></svg>
                    <span>Add to cart - $<span x-text="(price * quantity).toFixed(2)"></span></span>
                </button>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-[320px_1fr_320px]" style="min-height: calc(100vh - 73px - 56px);">
        <aside class="border-r border-slate-200 bg-white p-4 lg:overflow-y-auto" style="max-height: calc(100vh - 73px - 56px);">
            <div class="mb-4">
                <p class="text-xs font-semibold uppercase tracking-widest text-slate-500">Layers</p>
            </div>
            <div class="space-y-1.5">
                <template x-for="(obj, i) in objects" :key="obj.id">
                    <button @click="selectObject(obj.id)"
                            :class="selectedId === obj.id ? 'border-indigo-300 bg-indigo-50' : 'border-slate-200 bg-white hover:bg-slate-50'"
                            class="flex w-full items-center gap-3 rounded-xl border px-3 py-2 text-left">
                        <span class="grid h-7 w-7 place-items-center rounded-md bg-slate-100 text-slate-500">
                            <template x-if="obj.type === 'text'"><svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 7V4h16v3M9 20h6M12 4v16"/></svg></template>
                            <template x-if="obj.type === 'rect'"><svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="2"/></svg></template>
                            <template x-if="obj.type === 'circle'"><svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="9"/></svg></template>
                            <template x-if="obj.type === 'image'"><svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><path d="m21 15-5-5L5 21"/></svg></template>
                        </span>
                        <span class="flex-1 truncate text-sm" x-text="obj.type === 'text' ? obj.text : (obj.id || obj.type)"></span>
                        <span x-show="!obj.editable" class="text-[10px] uppercase text-slate-400">locked</span>
                    </button>
                </template>
            </div>

            <div class="mt-6">
                <p class="mb-2 text-xs font-semibold uppercase tracking-widest text-slate-500">Add element</p>
                <div class="grid grid-cols-2 gap-2">
                    <button @click="addText()" class="rounded-xl border border-slate-200 bg-white px-3 py-3 text-xs font-medium hover:bg-slate-50">+ Text</button>
                    <button @click="addRect()" class="rounded-xl border border-slate-200 bg-white px-3 py-3 text-xs font-medium hover:bg-slate-50">+ Box</button>
                    <button @click="addCircle()" class="rounded-xl border border-slate-200 bg-white px-3 py-3 text-xs font-medium hover:bg-slate-50">+ Circle</button>
                    <label class="cursor-pointer rounded-xl border border-slate-200 bg-white px-3 py-3 text-center text-xs font-medium hover:bg-slate-50">
                        + Image
                        <input type="file" accept="image/*" class="hidden" @change="uploadImage($event)">
                    </label>
                </div>
            </div>

            <div class="mt-6">
                <p class="mb-2 text-xs font-semibold uppercase tracking-widest text-slate-500">Background</p>
                <div class="grid grid-cols-6 gap-2">
                    <template x-for="c in palette" :key="c">
                        <button :style="`background:${c}`" @click="background = c" class="aspect-square rounded-lg border border-slate-200"></button>
                    </template>
                </div>
                <input type="color" x-model="background" class="mt-2 h-10 w-full rounded-lg border border-slate-200">
            </div>
        </aside>

        <main class="canvas-shell relative overflow-auto p-6">
            <div class="mx-auto flex h-full items-center justify-center">
                <div class="relative shadow-2xl shadow-slate-900/15"
                     :style="`width:${width * zoom}px;height:${height * zoom}px;`">
                    <div class="absolute inset-0 origin-top-left"
                         :style="`width:${width}px;height:${height}px;transform:scale(${zoom});background:${background};overflow:hidden;`">

                        <template x-for="obj in objects" :key="obj.id">
                            <div class="designer-object absolute"
                                 :data-selected="selectedId === obj.id"
                                 :data-editable="obj.editable !== false"
                                 :style="objectStyle(obj)"
                                 @mousedown="onObjectMouseDown($event, obj)"
                                 @click.stop="selectObject(obj.id)">
                                <template x-if="obj.type === 'text'">
                                    <div :style="textStyle(obj)" :contenteditable="selectedId === obj.id && obj.editable !== false"
                                         @input="onTextEdit($event, obj)"
                                         @blur="snapshot()"
                                         @keydown.stop
                                         x-text="selectedId !== obj.id ? obj.text : null"></div>
                                </template>
                                <template x-if="obj.type === 'rect'">
                                    <div :style="`width:100%;height:100%;background:${obj.fill};opacity:${obj.opacity ?? 1};`"></div>
                                </template>
                                <template x-if="obj.type === 'circle'">
                                    <div :style="`width:100%;height:100%;background:${obj.fill};border-radius:50%;opacity:${obj.opacity ?? 1};`"></div>
                                </template>
                                <template x-if="obj.type === 'image'">
                                    <img :src="obj.src" :style="`width:100%;height:100%;object-fit:cover;opacity:${obj.opacity ?? 1};`" draggable="false" />
                                </template>
                            </div>
                        </template>
                    </div>
                </div>
            </div>
        </main>

        <aside class="border-l border-slate-200 bg-white p-4 lg:overflow-y-auto" style="max-height: calc(100vh - 73px - 56px);">
            <p class="mb-3 text-xs font-semibold uppercase tracking-widest text-slate-500">Properties</p>

            <template x-if="selected">
                <div class="space-y-4">
                    <template x-if="selected.type === 'text'">
                        <div class="space-y-3">
                            <div>
                                <label class="mb-1 block text-xs font-medium text-slate-600">Text</label>
                                <textarea x-model="selected.text" @input="snapshot()" rows="3" class="w-full rounded-xl border border-slate-200 px-3 py-2 text-sm focus:border-indigo-400 focus:outline-none"></textarea>
                            </div>
                            <div class="grid grid-cols-2 gap-2">
                                <div>
                                    <label class="mb-1 block text-xs font-medium text-slate-600">Font</label>
                                    <select x-model="selected.fontFamily" @change="snapshot()" class="w-full rounded-lg border border-slate-200 px-2 py-2 text-sm">
                                        <option>Inter</option>
                                        <option>Playfair Display</option>
                                        <option>Figtree</option>
                                        <option>Georgia</option>
                                        <option>Arial</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="mb-1 block text-xs font-medium text-slate-600">Size</label>
                                    <input type="number" x-model.number="selected.fontSize" @input="snapshot()" class="w-full rounded-lg border border-slate-200 px-2 py-2 text-sm">
                                </div>
                            </div>
                            <div class="grid grid-cols-3 gap-2">
                                <button @click="selected.textAlign = 'left'; snapshot()" :class="selected.textAlign === 'left' ? 'bg-slate-900 text-white' : 'bg-slate-100'" class="rounded-lg py-2 text-xs">Left</button>
                                <button @click="selected.textAlign = 'center'; snapshot()" :class="selected.textAlign === 'center' ? 'bg-slate-900 text-white' : 'bg-slate-100'" class="rounded-lg py-2 text-xs">Center</button>
                                <button @click="selected.textAlign = 'right'; snapshot()" :class="selected.textAlign === 'right' ? 'bg-slate-900 text-white' : 'bg-slate-100'" class="rounded-lg py-2 text-xs">Right</button>
                            </div>
                            <div class="grid grid-cols-2 gap-2">
                                <button @click="selected.fontWeight = (selected.fontWeight === '700' ? '400' : '700'); snapshot()" :class="selected.fontWeight === '700' ? 'bg-slate-900 text-white' : 'bg-slate-100'" class="rounded-lg py-2 text-xs font-bold">Bold</button>
                                <button @click="selected.letterSpacing = (selected.letterSpacing > 0 ? 0 : 4); snapshot()" :class="selected.letterSpacing > 0 ? 'bg-slate-900 text-white' : 'bg-slate-100'" class="rounded-lg py-2 text-xs">Spaced</button>
                            </div>
                            <div>
                                <label class="mb-1 block text-xs font-medium text-slate-600">Color</label>
                                <div class="flex items-center gap-2">
                                    <input type="color" x-model="selected.fill" @input="snapshot()" class="h-9 w-9 rounded-lg border border-slate-200">
                                    <input type="text" x-model="selected.fill" @input="snapshot()" class="flex-1 rounded-lg border border-slate-200 px-2 py-2 text-sm">
                                </div>
                            </div>
                        </div>
                    </template>

                    <template x-if="selected.type === 'rect' || selected.type === 'circle'">
                        <div class="space-y-3">
                            <div>
                                <label class="mb-1 block text-xs font-medium text-slate-600">Fill</label>
                                <div class="flex items-center gap-2">
                                    <input type="color" x-model="selected.fill" @input="snapshot()" class="h-9 w-9 rounded-lg border border-slate-200">
                                    <input type="text" x-model="selected.fill" @input="snapshot()" class="flex-1 rounded-lg border border-slate-200 px-2 py-2 text-sm">
                                </div>
                            </div>
                            <div>
                                <label class="mb-1 block text-xs font-medium text-slate-600">Opacity</label>
                                <input type="range" x-model.number="selected.opacity" @input="snapshot()" min="0" max="1" step="0.05" class="w-full">
                                <p class="text-xs text-slate-500" x-text="Math.round((selected.opacity || 1) * 100) + '%'"></p>
                            </div>
                        </div>
                    </template>

                    <div class="grid grid-cols-2 gap-2">
                        <div>
                            <label class="mb-1 block text-xs font-medium text-slate-600">X</label>
                            <input type="number" x-model.number="selected.left" @input="snapshot()" class="w-full rounded-lg border border-slate-200 px-2 py-2 text-sm">
                        </div>
                        <div>
                            <label class="mb-1 block text-xs font-medium text-slate-600">Y</label>
                            <input type="number" x-model.number="selected.top" @input="snapshot()" class="w-full rounded-lg border border-slate-200 px-2 py-2 text-sm">
                        </div>
                    </div>

                    <template x-if="selected.type !== 'circle'">
                        <div class="grid grid-cols-2 gap-2">
                            <div>
                                <label class="mb-1 block text-xs font-medium text-slate-600">W</label>
                                <input type="number" x-model.number="selected.width" @input="snapshot()" class="w-full rounded-lg border border-slate-200 px-2 py-2 text-sm">
                            </div>
                            <template x-if="selected.type !== 'text'">
                                <div>
                                    <label class="mb-1 block text-xs font-medium text-slate-600">H</label>
                                    <input type="number" x-model.number="selected.height" @input="snapshot()" class="w-full rounded-lg border border-slate-200 px-2 py-2 text-sm">
                                </div>
                            </template>
                        </div>
                    </template>

                    <div class="flex flex-wrap gap-2 pt-2">
                        <button @click="duplicateObject()" class="flex-1 rounded-lg border border-slate-200 py-2 text-xs hover:bg-slate-50">Duplicate</button>
                        <button @click="bringForward()" class="flex-1 rounded-lg border border-slate-200 py-2 text-xs hover:bg-slate-50">Up</button>
                        <button @click="sendBackward()" class="flex-1 rounded-lg border border-slate-200 py-2 text-xs hover:bg-slate-50">Down</button>
                        <button @click="deleteSelected()" class="w-full rounded-lg bg-rose-50 py-2 text-xs font-medium text-rose-600 hover:bg-rose-100">Delete element</button>
                    </div>
                </div>
            </template>
            <template x-if="!selected">
                <p class="rounded-2xl bg-slate-50 p-4 text-sm text-slate-500">Select an element to edit its properties.</p>
            </template>
        </aside>
    </div>
</div>

<script>
function cardDesigner(config) {
    return {
        templateId: config.templateId,
        name: config.name,
        price: config.price,
        width: config.width,
        height: config.height,
        background: config.design.background || '#ffffff',
        objects: JSON.parse(JSON.stringify(config.design.objects || [])),
        selectedId: null,
        zoom: 0.7,
        quantity: 1,
        loading: false,
        history: [],
        future: [],
        palette: ['#ffffff','#0f172a','#fef3c7','#fce7f3','#dbeafe','#dcfce7','#fee2e2','#f5f5f4','#1e293b','#fffbeb','#fdf2f8','#eff6ff'],
        drag: null,
        saveUrl: config.saveUrl,
        cartUrl: config.cartUrl,
        csrf: config.csrf,
        get selected() { return this.objects.find(o => o.id === this.selectedId); },
        get canUndo() { return this.history.length > 1; },
        get canRedo() { return this.future.length > 0; },
        init() {
            this.snapshot(true);
            this.fitZoom();
            window.addEventListener('resize', () => this.fitZoom());
            document.addEventListener('mousemove', (e) => this.onMouseMove(e));
            document.addEventListener('mouseup', () => this.onMouseUp());
        },
        fitZoom() {
            const main = document.querySelector('main.canvas-shell');
            if (!main) return;
            const w = main.clientWidth - 80;
            const h = main.clientHeight - 80;
            this.zoom = Math.min(w / this.width, h / this.height, 1);
            if (this.zoom < 0.2) this.zoom = 0.2;
        },
        objectStyle(obj) {
            return `left:${obj.left}px;top:${obj.top}px;width:${obj.width || 200}px;${obj.type !== 'text' ? `height:${obj.type === 'circle' ? (obj.radius * 2) : (obj.height || 100)}px;` : ''}`;
        },
        textStyle(obj) {
            return `width:${obj.width}px;font-family:'${obj.fontFamily || 'Inter'}', Inter, sans-serif;font-size:${obj.fontSize}px;font-weight:${obj.fontWeight || '400'};color:${obj.fill};text-align:${obj.textAlign || 'left'};letter-spacing:${obj.letterSpacing || 0}px;line-height:${obj.lineHeight || 1.2};opacity:${obj.opacity ?? 1};outline:none;word-wrap:break-word;`;
        },
        selectObject(id) { this.selectedId = id; },
        onObjectMouseDown(e, obj) {
            if (obj.editable === false) return;
            this.selectedId = obj.id;
            this.drag = { id: obj.id, startX: e.clientX, startY: e.clientY, origLeft: obj.left, origTop: obj.top };
        },
        onMouseMove(e) {
            if (!this.drag) return;
            const obj = this.objects.find(o => o.id === this.drag.id);
            if (!obj) return;
            const dx = (e.clientX - this.drag.startX) / this.zoom;
            const dy = (e.clientY - this.drag.startY) / this.zoom;
            obj.left = Math.round(this.drag.origLeft + dx);
            obj.top = Math.round(this.drag.origTop + dy);
        },
        onMouseUp() {
            if (this.drag) { this.drag = null; this.snapshot(); }
        },
        onTextEdit(e, obj) { obj.text = e.target.innerText; },
        addText() {
            const id = 'text-' + Date.now();
            this.objects.push({ id, type: 'text', left: 100, top: 100, width: 400, text: 'New text', fontFamily: 'Inter', fontSize: 32, fontWeight: '500', fill: '#0f172a', textAlign: 'left', editable: true });
            this.selectedId = id;
            this.snapshot();
        },
        addRect() {
            const id = 'rect-' + Date.now();
            this.objects.push({ id, type: 'rect', left: 100, top: 100, width: 200, height: 100, fill: '#6366f1', opacity: 1, editable: true });
            this.selectedId = id;
            this.snapshot();
        },
        addCircle() {
            const id = 'circle-' + Date.now();
            this.objects.push({ id, type: 'circle', left: 100, top: 100, radius: 60, width: 120, height: 120, fill: '#ec4899', opacity: 1, editable: true });
            this.selectedId = id;
            this.snapshot();
        },
        uploadImage(e) {
            const file = e.target.files[0];
            if (!file) return;
            const reader = new FileReader();
            reader.onload = (evt) => {
                const id = 'img-' + Date.now();
                this.objects.push({ id, type: 'image', left: 100, top: 100, width: 250, height: 250, src: evt.target.result, opacity: 1, editable: true });
                this.selectedId = id;
                this.snapshot();
            };
            reader.readAsDataURL(file);
        },
        duplicateObject() {
            if (!this.selected) return;
            const copy = JSON.parse(JSON.stringify(this.selected));
            copy.id = copy.type + '-' + Date.now();
            copy.left += 20; copy.top += 20;
            this.objects.push(copy);
            this.selectedId = copy.id;
            this.snapshot();
        },
        deleteSelected() {
            if (!this.selected) return;
            if (this.selected.editable === false) return;
            this.objects = this.objects.filter(o => o.id !== this.selectedId);
            this.selectedId = null;
            this.snapshot();
        },
        bringForward() {
            const i = this.objects.findIndex(o => o.id === this.selectedId);
            if (i < this.objects.length - 1 && i >= 0) {
                [this.objects[i], this.objects[i + 1]] = [this.objects[i + 1], this.objects[i]];
                this.snapshot();
            }
        },
        sendBackward() {
            const i = this.objects.findIndex(o => o.id === this.selectedId);
            if (i > 0) {
                [this.objects[i], this.objects[i - 1]] = [this.objects[i - 1], this.objects[i]];
                this.snapshot();
            }
        },
        snapshot(initial = false) {
            const state = JSON.stringify({ background: this.background, objects: this.objects });
            if (initial || this.history[this.history.length - 1] !== state) {
                this.history.push(state);
                if (this.history.length > 50) this.history.shift();
                if (!initial) this.future = [];
            }
        },
        undo() {
            if (this.history.length < 2) return;
            this.future.push(this.history.pop());
            const state = JSON.parse(this.history[this.history.length - 1]);
            this.background = state.background;
            this.objects = state.objects;
        },
        redo() {
            if (!this.future.length) return;
            const state = this.future.pop();
            this.history.push(state);
            const parsed = JSON.parse(state);
            this.background = parsed.background;
            this.objects = parsed.objects;
        },
        designData() {
            return { background: this.background, width: this.width, height: this.height, objects: this.objects };
        },
        async addToCart() {
            this.loading = true;
            try {
                const res = await fetch(this.saveUrl, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': this.csrf, Accept: 'application/json' },
                    body: JSON.stringify({
                        template_id: this.templateId,
                        name: this.name,
                        design_data: this.designData(),
                        price: this.price,
                        quantity: this.quantity,
                        width: this.width,
                        height: this.height,
                    }),
                });
                if (!res.ok) {
                    const err = await res.json().catch(() => ({}));
                    throw new Error(err.message || 'Failed');
                }
                window.location.href = this.cartUrl;
            } catch (e) {
                alert('Could not add to cart: ' + e.message);
            } finally {
                this.loading = false;
            }
        },
    };
}
</script>
