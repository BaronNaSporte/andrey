@php
    /** @var \App\Models\Crop|null $crop */
    $crop = $crop ?? null;
@endphp

<div class="grid gap-4 sm:grid-cols-2">
    <div class="sm:col-span-2">
        <label for="name" class="mb-1 block text-sm font-medium">Название</label>
        <input
            id="name"
            name="name"
            type="text"
            value="{{ old('name', $crop?->name) }}"
            class="w-full rounded-xl border border-[#cfd6c3] bg-[#f8f3e9] px-4 py-2.5 outline-none transition focus:border-[#4f6f34]"
            required
        >
    </div>

    <div>
        <label for="type" class="mb-1 block text-sm font-medium">Тип</label>
        <input
            id="type"
            name="type"
            type="text"
            value="{{ old('type', $crop?->type) }}"
            placeholder="Пищевая, Фуражная и т.д."
            class="w-full rounded-xl border border-[#cfd6c3] bg-[#f8f3e9] px-4 py-2.5 outline-none transition focus:border-[#4f6f34]"
        >
    </div>

    <div>
        <label for="min_batch_tons" class="mb-1 block text-sm font-medium">Мин. партия (т)</label>
        <input
            id="min_batch_tons"
            name="min_batch_tons"
            type="number"
            min="1"
            value="{{ old('min_batch_tons', $crop?->min_batch_tons) }}"
            class="w-full rounded-xl border border-[#cfd6c3] bg-[#f8f3e9] px-4 py-2.5 outline-none transition focus:border-[#4f6f34]"
        >
    </div>

    <div>
        <label for="protein" class="mb-1 block text-sm font-medium">Белок (%)</label>
        <input
            id="protein"
            name="protein"
            type="number"
            step="0.01"
            min="0"
            max="100"
            value="{{ old('protein', $crop?->protein) }}"
            class="w-full rounded-xl border border-[#cfd6c3] bg-[#f8f3e9] px-4 py-2.5 outline-none transition focus:border-[#4f6f34]"
        >
    </div>

    <div>
        <label for="moisture" class="mb-1 block text-sm font-medium">Влажность (%)</label>
        <input
            id="moisture"
            name="moisture"
            type="number"
            step="0.01"
            min="0"
            max="100"
            value="{{ old('moisture', $crop?->moisture) }}"
            class="w-full rounded-xl border border-[#cfd6c3] bg-[#f8f3e9] px-4 py-2.5 outline-none transition focus:border-[#4f6f34]"
        >
    </div>

    <div class="sm:col-span-2">
        <label for="description" class="mb-1 block text-sm font-medium">Описание</label>
        <textarea
            id="description"
            name="description"
            rows="4"
            class="w-full rounded-xl border border-[#cfd6c3] bg-[#f8f3e9] px-4 py-2.5 outline-none transition focus:border-[#4f6f34]"
        >{{ old('description', $crop?->description) }}</textarea>
    </div>

    <div class="sm:col-span-2">
        <label for="image" class="mb-1 block text-sm font-medium">Изображение</label>
        <input
            id="image"
            name="image"
            type="file"
            accept="image/*"
            class="w-full rounded-xl border border-[#cfd6c3] bg-[#f8f3e9] px-4 py-2.5"
        >
        @if ($crop?->image_url)
            <div class="mt-3 flex items-center gap-4">
                <img src="{{ $crop->image_url }}" alt="{{ $crop->name }}" class="h-20 w-20 rounded-xl object-cover">
                <label class="inline-flex items-center gap-2 text-sm">
                    <input type="checkbox" name="remove_image" value="1" class="rounded border-[#cfd6c3]">
                    <span>Удалить текущее изображение</span>
                </label>
            </div>
        @endif
    </div>

    <div class="sm:col-span-2">
        <label class="inline-flex items-center gap-2">
            <input
                type="checkbox"
                name="is_active"
                value="1"
                @checked(old('is_active', $crop?->is_active ?? true))
                class="h-4 w-4 rounded border-[#c0c8b6] text-[#4f6f34] focus:ring-[#4f6f34]"
            >
            <span class="text-sm">Активна</span>
        </label>
    </div>
</div>
