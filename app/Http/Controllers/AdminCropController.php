<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Crop;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class AdminCropController extends Controller
{
    public function index(): View
    {
        $crops = Crop::query()->latest()->paginate(10);

        return view('admin.crops.index', compact('crops'));
    }

    public function create(): View
    {
        return view('admin.crops.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateData($request);

        if ($request->hasFile('image')) {
            $data['image_path'] = $request->file('image')->store('crops', 'public');
        }

        $crop = Crop::create($data);
        $this->log('crop.create', $request, $crop);

        return redirect()
            ->route('admin.crops.index')
            ->with('status', 'Культура добавлена.');
    }

    public function edit(Crop $crop): View
    {
        return view('admin.crops.edit', compact('crop'));
    }

    public function update(Request $request, Crop $crop): RedirectResponse
    {
        $data = $this->validateData($request);

        if ($request->hasFile('image')) {
            if ($crop->image_path) {
                Storage::disk('public')->delete($crop->image_path);
            }

            $data['image_path'] = $request->file('image')->store('crops', 'public');
        }

        if ($request->boolean('remove_image') && $crop->image_path) {
            Storage::disk('public')->delete($crop->image_path);
            $data['image_path'] = null;
        }

        $crop->update($data);
        $this->log('crop.update', $request, $crop);

        return redirect()
            ->route('admin.crops.index')
            ->with('status', 'Культура обновлена.');
    }

    public function destroy(Request $request, Crop $crop): RedirectResponse
    {
        if ($crop->image_path) {
            Storage::disk('public')->delete($crop->image_path);
        }

        $cropId = $crop->id;
        $crop->delete();
        $this->log('crop.delete', $request, null, ['crop_id' => $cropId]);

        return redirect()
            ->route('admin.crops.index')
            ->with('status', 'Культура удалена.');
    }

    public function export(): Response
    {
        $rows = Crop::query()->latest()->get();

        $csv = "id,name,type,protein,moisture,min_batch_tons,is_active,created_at\n";
        foreach ($rows as $row) {
            $line = [
                $row->id,
                $this->escape($row->name),
                $this->escape((string) $row->type),
                $row->protein,
                $row->moisture,
                $row->min_batch_tons,
                $row->is_active ? '1' : '0',
                $row->created_at,
            ];
            $csv .= implode(',', $line)."\n";
        }

        return response("\xEF\xBB\xBF".$csv, 200, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="crops.csv"',
        ]);
    }

    public function printView(): View
    {
        $crops = Crop::query()->latest()->get();

        return view('admin.exports.crops-print', compact('crops'));
    }

    private function validateData(Request $request): array
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'type' => ['nullable', 'string', 'max:255'],
            'protein' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'moisture' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'min_batch_tons' => ['nullable', 'integer', 'min:1', 'max:1000000'],
            'description' => ['nullable', 'string'],
            'is_active' => ['nullable', 'boolean'],
            'image' => ['nullable', 'image', 'max:4096'],
            'remove_image' => ['nullable', 'boolean'],
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        unset($validated['image'], $validated['remove_image']);

        return $validated;
    }

    private function log(string $action, Request $request, ?Crop $crop, array $payload = []): void
    {
        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => $action,
            'entity_type' => 'crop',
            'entity_id' => $crop?->id,
            'payload' => $payload,
            'ip_address' => $request->ip(),
        ]);
    }

    private function escape(string $value): string
    {
        $escaped = str_replace('"', '""', $value);

        return '"'.$escaped.'"';
    }
}
