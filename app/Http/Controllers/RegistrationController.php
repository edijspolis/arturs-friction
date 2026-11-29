<?php

namespace App\Http\Controllers;

use App\Models\ClassDate;
use App\Models\Registration;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class RegistrationController extends Controller
{
    public function index()
    {
        $dates = ClassDate::upcoming()->withCount('registrations')->with('registrations:id,class_date_id,child_name,birth_year')->get();

        $days = $dates->map(fn (ClassDate $d) => [
            'id' => $d->id,
            'key' => $d->date->toDateString(),
            'dn' => $d->dayName(),
            'day' => $d->date->day,
            'mn' => $d->monthName(),
            'label' => $d->label(),
            'note' => $d->note,
            'full' => $d->isFull(),
            'kids' => $d->registrations->map(fn ($r) => ['child' => $r->child_name, 'year' => $r->birth_year])->values(),
        ])->values();

        return view('register', ['days' => $days]);
    }

    public function store(Request $request)
    {
        $maxYear = (int) now()->year - 11;

        $data = $request->validate([
            'class_date_id' => ['required', Rule::exists('class_dates', 'id')->where('is_active', true)],
            'parent_name' => ['required', 'string', 'max:255'],
            'parent_phone' => ['required', 'string', 'max:40'],
            'child_name' => ['required', 'string', 'max:255'],
            'child_phone' => ['required', 'string', 'max:40'],
            'birth_year' => ['required', 'integer', 'min:2000', 'max:'.$maxYear],
        ], [
            'class_date_id.required' => 'Izvēlieties dienu.',
            'class_date_id.exists' => 'Izvēlētā diena nav pieejama.',
            'birth_year.max' => 'Nodarbības ir bērniem no 11 gadu vecuma.',
            'birth_year.min' => 'Pārbaudiet dzimšanas gadu.',
            '*.required' => 'Aizpildiet visus laukus.',
        ]);

        $date = ClassDate::withCount('registrations')->findOrFail($data['class_date_id']);

        if ($date->date->isPast() && ! $date->date->isToday()) {
            return back()->withInput()->withErrors(['class_date_id' => 'Šī diena jau ir pagājusi.']);
        }

        if ($date->isFull()) {
            return back()->withInput()->withErrors(['class_date_id' => 'Šajā dienā vietas ir aizpildītas.']);
        }

        Registration::create($data);

        return redirect()->route('register')
            ->with('success', 'Pieteikts: '.$data['child_name'].', '.$date->label().'.');
    }
}
