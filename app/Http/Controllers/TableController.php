<?php

namespace App\Http\Controllers;

use App\Models\Table;
use App\Models\Restaurant;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\TableRequest;

class TableController extends Controller
{
    public function index()
    {
        $tables = Table::withCount('menus')->where('restaurant_id', Auth::id())->get();
        return Inertia::render('Tables/Index', ['tables' => $tables]);
    }

    public function store(TableRequest $request)
    {
        $validated = $request->validated();

        $table = Table::create([
            'name' => $validated['name'],
            'status' => 'active',
            'restaurant_id' => Auth::id(),
        ]);

        return redirect()->back()->with('success', 'Table created successfully.');
    }

    public function edit(Table $table)
    {
        $this->authorizeAccess($table);

        return Inertia::render('Tables/Edit', ['table' => $table]);
    }

    public function update(TableRequest $request, Table $table)
    {
        $this->authorizeAccess($table);

        $validated = $request->validated();

        $table->update($validated);

        // If table becomes inactive, deactivate its menus
        if ($table->status === 'inactive') {
            $table->menus()->update(['status' => 'inactive']);
        } elseif ($table->status === 'active') {
            $table->menus()->update(['status' => 'active']);
        }

        return redirect()->route('tables.index')->with('success', 'Table updated successfully.');
    }

    public function destroy(Table $table)
    {
        $this->authorizeAccess($table);
        $table->delete();

        return redirect()->route('tables.index')->with('success', 'Table deleted successfully.');
    }



    private function authorizeAccess(Table $table)
    {
        if ($table->restaurant_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }
    }
}
