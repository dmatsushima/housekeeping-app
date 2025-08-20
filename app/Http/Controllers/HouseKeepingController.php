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
        $housekeepings = HouseKeeping::with('category')->orderBy('date', 'desc')->paginate(5);
        $income = HouseKeeping::where('category_id', 6)->sum('price');
        $payment = HouseKeeping::where('category_id', '!=',  6)->sum('price');
        return view ('housekeeping.index', compact('housekeepings', 'income', 'payment'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'date' => 'required|date',
            'category' => 'required|numeric',
            'price' => 'required|numeric',
        ]);

        $result = HouseKeeping::create([
            'date' => $request->date,
            'category_id' => $request->category,
            'price' => $request->price
        ]);

        if (!empty($result)){
            session()->flash('flash_message', '支出を登録しました。');
        }else{
            session()->flash('flash_error_message', '支出を登録できませんでした。');
        }

        return redirect('/');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $housekeeping = HouseKeeping::find($id);
        return view('housekeeping.edit', compact('housekeeping'));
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

        $hasData = Housekeeping::where('id', '=', $request->id);
        if($hasData->exists()){
            $hasData->update([
                'date' => $request->date,
                'category_id' => $request->category_id,
                'price' => $request->price
            ]);
            session()->flash('flash_message', '支出を更新しました。');
        }else{
            session()->flash('flash_error_message', '支出を更新できませんでした。');
        }

        return redirect('/');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $housekeeping = HouseKeeping::find($id);
        $housekeeping->delete();
        session()->flash('flash_message', '支出を削除しました。');
        return redirect('/');
    }
}
