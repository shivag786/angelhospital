<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AppointmentController extends Controller
{
    public function index(Request $request)
    {
        $appointments = $this->filtered($request)->latest()->paginate(15)->withQueryString();

        return view('admin.appointments', ['appointments' => $appointments, 'statuses' => Appointment::STATUSES]);
    }

    /** Download the (filtered) appointment list as CSV, opens in Excel. */
    public function export(Request $request)
    {
        $rows = $this->filtered($request)->latest()->get();

        return response()->streamDownload(function () use ($rows) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF"); // UTF-8 BOM so Excel shows Hindi/₹ correctly
            fputcsv($out, ['Reference', 'Name', 'Phone', 'Email', 'Age', 'Gender', 'Department', 'Preferred Date', 'Preferred Time', 'Status', 'Message', 'Admin Note', 'Received At']);
            foreach ($rows as $a) {
                fputcsv($out, [
                    $a->reference, $a->name, $a->phone, $a->email, $a->age, $a->gender,
                    $a->speciality?->name ?? 'General', $a->preferred_date->format('d-m-Y'), $a->preferred_time,
                    $a->status, $a->message, $a->admin_note, $a->created_at->format('d-m-Y H:i'),
                ]);
            }
            fclose($out);
        }, 'appointments-' . now()->format('Y-m-d') . '.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    private function filtered(Request $request)
    {
        return Appointment::with('speciality')
            ->when($request->status, fn ($q, $s) => $q->where('status', $s))
            ->when($request->date, fn ($q, $d) => $q->whereDate('preferred_date', $d))
            ->when($request->q, function ($q, $term) {
                $q->where(fn ($w) => $w->where('name', 'like', "%{$term}%")
                    ->orWhere('phone', 'like', "%{$term}%")
                    ->orWhere('reference', 'like', "%{$term}%"));
            });
    }

    public function update(Request $request, Appointment $appointment)
    {
        $appointment->update($request->validate([
            'status' => ['required', Rule::in(Appointment::STATUSES)],
            'admin_note' => ['nullable', 'string', 'max:1000'],
        ]));

        return back()->with('success', "Appointment {$appointment->reference} updated.");
    }

    public function destroy(Appointment $appointment)
    {
        $appointment->delete();

        return back()->with('success', 'Appointment deleted.');
    }
}
