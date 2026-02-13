<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Lead;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AdminLeadController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->string('status')->toString();

        $leads = Lead::query()
            ->when($status, fn ($query) => $query->where('status', $status))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.leads.index', compact('leads', 'status'));
    }

    public function updateStatus(Request $request, Lead $lead): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', 'in:new,in_progress,done'],
        ]);

        $lead->update($data);
        $this->log('lead.update_status', $request, $lead);

        return back()->with('status', 'Статус заявки обновлен.');
    }

    public function destroy(Request $request, Lead $lead): RedirectResponse
    {
        $leadId = $lead->id;
        $lead->delete();
        $this->log('lead.delete', $request, null, ['lead_id' => $leadId]);

        return back()->with('status', 'Заявка удалена.');
    }

    public function export(): Response
    {
        $rows = Lead::query()->latest()->get();

        $csv = "id,name,company,phone,email,status,message,created_at\n";
        foreach ($rows as $row) {
            $line = [
                $row->id,
                $this->escape($row->name),
                $this->escape((string) $row->company),
                $this->escape($row->phone),
                $this->escape((string) $row->email),
                $row->status,
                $this->escape((string) $row->message),
                $row->created_at,
            ];
            $csv .= implode(',', $line)."\n";
        }

        return response("\xEF\xBB\xBF".$csv, 200, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="leads.csv"',
        ]);
    }

    public function printView(): View
    {
        $leads = Lead::query()->latest()->get();

        return view('admin.exports.leads-print', compact('leads'));
    }

    private function log(string $action, Request $request, ?Lead $lead, array $payload = []): void
    {
        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => $action,
            'entity_type' => 'lead',
            'entity_id' => $lead?->id,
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
