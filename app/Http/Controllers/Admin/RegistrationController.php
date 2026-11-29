<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ClassDate;
use App\Models\Registration;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class RegistrationController extends Controller
{
    public function index(Request $request)
    {
        $query = Registration::with('classDate')
            ->join('class_dates', 'class_dates.id', '=', 'registrations.class_date_id')
            ->select('registrations.*');

        if ($dateId = $request->integer('date')) {
            $query->where('class_date_id', $dateId);
        } elseif (! $request->boolean('past')) {
            $query->whereDate('class_dates.date', '>=', today());
        }

        if ($q = trim((string) $request->input('q'))) {
            $query->where(fn ($w) => $w
                ->where('child_name', 'like', "%{$q}%")
                ->orWhere('parent_name', 'like', "%{$q}%")
                ->orWhere('parent_phone', 'like', "%{$q}%")
                ->orWhere('child_phone', 'like', "%{$q}%"));
        }

        $registrations = $query->orderBy('class_dates.date')->orderBy('registrations.created_at')->paginate(50)->withQueryString();

        $dates = ClassDate::orderBy('date')->withCount('registrations')->get();

        return view('admin.registrations.index', compact('registrations', 'dates'));
    }

    public function edit(Registration $registration)
    {
        $dates = ClassDate::orderBy('date')->get();

        return view('admin.registrations.edit', compact('registration', 'dates'));
    }

    public function update(Request $request, Registration $registration)
    {
        $registration->update($request->validate([
            'class_date_id' => ['required', Rule::exists('class_dates', 'id')],
            'parent_name' => ['required', 'string', 'max:255'],
            'parent_phone' => ['required', 'string', 'max:40'],
            'child_name' => ['required', 'string', 'max:255'],
            'child_phone' => ['required', 'string', 'max:40'],
            'birth_year' => ['required', 'integer', 'min:1990', 'max:'.now()->year],
        ]));

        return redirect()->route('admin.registrations.index')->with('success', 'Pieteikums saglabāts.');
    }

    public function destroy(Registration $registration)
    {
        $registration->delete();

        return back()->with('success', 'Pieteikums dzēsts.');
    }

    public function export(Request $request)
    {
        $query = Registration::with('classDate')
            ->join('class_dates', 'class_dates.id', '=', 'registrations.class_date_id')
            ->select('registrations.*')
            ->orderBy('class_dates.date');

        if ($dateId = $request->integer('date')) {
            $query->where('class_date_id', $dateId);
        }

        $rows = $query->get();

        return response()->streamDownload(function () use ($rows) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF"); // UTF-8 BOM for Excel
            fputcsv($out, ['Datums', 'Laiks', 'Bērns', 'Dzimšanas gads', 'Bērna tālrunis', 'Vecāks', 'Vecāka tālrunis', 'Pieteikts'], ';');
            foreach ($rows as $r) {
                fputcsv($out, [
                    $r->classDate->date->toDateString(),
                    $r->classDate->timeRange(),
                    $r->child_name,
                    $r->birth_year,
                    $r->child_phone,
                    $r->parent_name,
                    $r->parent_phone,
                    $r->created_at->format('Y-m-d H:i'),
                ], ';');
            }
            fclose($out);
        }, 'pieteikumi-'.now()->format('Y-m-d').'.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}
