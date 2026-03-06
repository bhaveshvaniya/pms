<?php

namespace App\Http\Controllers;

use App\Models\BudgetItem;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BudgetController extends Controller
{
    public function index(Project $project)
    {
        $budgetItems = $project->budgetItems()
            ->with('creator')
            ->orderByDesc('date')
            ->paginate(20);

        $stats = [
            'total_budget' => $project->budget,
            'total_estimated' => $project->budgetItems()->sum('estimated_amount'),
            'total_actual' => $project->budgetItems()->sum('actual_amount'),
            'total_expenses' => $project->budgetItems()->where('type', 'expense')->sum('actual_amount'),
            'total_income' => $project->budgetItems()->where('type', 'income')->sum('actual_amount'),
            'by_category' => $project->budgetItems()
                ->selectRaw('category, SUM(actual_amount) as total')
                ->groupBy('category')
                ->pluck('total', 'category'),
        ];

        $stats['remaining'] = $project->budget - $stats['total_expenses'];
        $stats['usage_percent'] = $project->budget > 0
            ? min(100, round(($stats['total_expenses'] / $project->budget) * 100, 1))
            : 0;

        return view('budget.index', compact('project', 'budgetItems', 'stats'));
    }

    public function store(Request $request, Project $project)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'category' => 'required|in:labor,software,hardware,travel,marketing,other',
            'type' => 'required|in:expense,income',
            'estimated_amount' => 'required|numeric|min:0',
            'actual_amount' => 'required|numeric|min:0',
            'date' => 'required|date',
            'status' => 'required|in:pending,approved,paid,rejected',
            'vendor' => 'nullable|string|max:255',
            'invoice_number' => 'nullable|string|max:100',
        ]);

        $validated['project_id'] = $project->id;
        $validated['created_by'] = Auth::id();

        BudgetItem::create($validated);

        // Update project budget_spent
        $project->update([
            'budget_spent' => $project->budgetItems()->where('type', 'expense')->sum('actual_amount')
        ]);

        return back()->with('success', 'Budget item added successfully!');
    }

    public function update(Request $request, Project $project, BudgetItem $budgetItem)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|in:labor,software,hardware,travel,marketing,other',
            'type' => 'required|in:expense,income',
            'estimated_amount' => 'required|numeric|min:0',
            'actual_amount' => 'required|numeric|min:0',
            'date' => 'required|date',
            'status' => 'required|in:pending,approved,paid,rejected',
        ]);

        $budgetItem->update($validated);

        $project->update([
            'budget_spent' => $project->budgetItems()->where('type', 'expense')->sum('actual_amount')
        ]);

        return back()->with('success', 'Budget item updated!');
    }

    public function destroy(Project $project, BudgetItem $budgetItem)
    {
        $budgetItem->delete();

        $project->update([
            'budget_spent' => $project->budgetItems()->where('type', 'expense')->sum('actual_amount')
        ]);

        return back()->with('success', 'Budget item deleted!');
    }
}
