<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ClassDate;
use Carbon\CarbonPeriod;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ClassDateController extends Controller
{
    public function index(Request $request)
    {
        $query = ClassDate::withCount('registrations')->orderBy('date');

        if (! $request->boolean('past')) {
            $query->whereDate('date', '>=', today());
        }

        return view('admin.dates.index', ['dates' => $query->get()]);
    }

    public function create()
    {
        return view('admin.dates.form', ['date' => new ClassDate(['start_time' => '16:30', 'end_time' => '18:30', 'is_active' => true])]);
    }

    public function store(Request $request)
    {
        ClassDate::create($this->validated($request));

        return redirect()->route('admin.dates.index')->with('success', 'Diena pievienota.');
    }

    public function edit(ClassDate $date)
    {
        return view('admin.dates.form', compact('date'));
    }

    public function update(Request $request, ClassDate $date)
    {
        $date->update($this->validated($request, $date));

        return redirect()->route('admin.dates.index')->with('success', 'Diena saglabāta.');
    }

    public function toggle(ClassDate $date)
    {
        $date->update(['is_active' => ! $date->is_active]);

        return back()->with('success', $date->is_active ? 'Diena atvērta pieteikumiem.' : 'Diena paslēpta.');
    }

    public function destroy(ClassDate $date)
    {
        $count = $date->registrations()->count();
        $date->delete();

        return back()->with('success', 'Diena dzēsta'.($count ? " (kopā ar {$count} pieteikumiem)." : '.'));
    }

    /** Bulk-create dates for selected weekdays within a range. */
    public function generate(Request $request)
    {
        $data = $request->validate([
            'from' => ['required', 'date'],
            'to' => ['required', 'date', 'after_or_equal:from'],
            'weekdays' => ['required', 'array', 'min:1'],
            'weekdays.*' => ['integer', 'between:0,6'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
            'capacity' => ['nullable', 'integer', 'min:1'],
        ]);

        $weekdays = array_map('intval', $data['weekdays']);
        $existing = ClassDate::pluck('date')->map->toDateString()->flip();
        $created = 0;

        foreach (CarbonPeriod::create($data['from'], $data['to']) as $day) {
            if (! in_array($day->dayOfWeek, $weekdays, true) || isset($existing[$day->toDateString()])) {
                continue;
            }
            ClassDate::create([
                'date' => $day->toDateString(),
                'start_time' => $data['start_time'],
                'end_time' => $data['end_time'],
                'capacity' => $data['capacity'] ?? null,
                'is_active' => true,
            ]);
            $created++;
        }

        return redirect()->route('admin.dates.index')->with('success', "Pievienotas {$created} dienas.");
    }

    private function validated(Request $request, ?ClassDate $date = null): array
    {
        $data = $request->validate([
            'date' => ['required', 'date', Rule::unique('class_dates', 'date')->ignore($date?->id)],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
            'capacity' => ['nullable', 'integer', 'min:1'],
            'note' => ['nullable', 'string', 'max:255'],
        ], ['date.unique' => 'Šī diena jau ir pievienota.']);

        $data['is_active'] = $request->boolean('is_active');

        return $data;
    }
}
