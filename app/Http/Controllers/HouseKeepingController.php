<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\HouseKeeping;

class HouseKeepingController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $housekeepings = auth()->user()->housekeepings()->with('category')->orderBy('date', 'desc')->paginate(5);

        $income = auth()->user()->housekeepings()->where('category_id', 6)->sum('price');
        $payment = auth()->user()->housekeepings()->where('category_id', '!=', 6)->sum('price');
        $categories = Category::all();

        return view('housekeepings.index',  compact('housekeepings', 'income', 'payment', 'categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'date' => 'required|date',
            'category_id' => 'required|numeric',
            'price' => 'required|numeric',
        ]);

        $result = auth()->user()->housekeepings()->create([
            'date' => $request->date,
            'category_id' => $request->category_id,
            'price' => $request->price
        ]);

        if ($result) {
            session()->flash('flash_message', '支出を登録しました。');
        } else {
            session()->flash('flash_error_message', '支出を登録できませんでした。');
        }

        return redirect()->route('housekeepings.index');

    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $housekeeping = auth()->user()->housekeepings()->findOrFail($id);
        return view('housekeepings.edit', compact('housekeeping'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request)
    {
        $validated = $request->validate([
            'date' => 'required|date',
            'category_id' => 'required|numeric',
            'price' => 'required|numeric',
        ]);

        $housekeeping = auth()->user()->housekeepings()->find($request->id);

        if ($housekeeping) {
            $housekeeping->update([
                'date' => $request->date,
                'category_id' => $request->category_id,
                'price' => $request->price
            ]);
            session()->flash('flash_message', '支出を更新しました。');
        } else {
            session()->flash('flash_error_message', '支出を更新できませんでした。');
        }

        return redirect()->route('housekeepings.index');

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $housekeeping = auth()->user()->housekeepings()->findOrFail($id);
        $housekeeping->delete();

        session()->flash('flash_message', '支出を削除しました。');
        return redirect()->route('housekeepings.index');

    }
}

