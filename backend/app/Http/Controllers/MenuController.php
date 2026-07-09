<?php

namespace App\Http\Controllers;
use App\Models\Menu;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    public function index()
{
    // $menus = Menu::with('parent')->get();
     $menus = Menu::orderBy('sort_order')->get();

    return view('menus.index', compact('menus'));
}
public function create()
{
    $parents = Menu::whereNull('parent_id')->get();

    return view('menus.create', compact('parents'));
}public function store(Request $request)
{
    $request->validate([
        'title' => 'required',
    ]);

    Menu::create([
        'title' => $request->title,
        'url' => $request->url,
        'parent_id' => $request->parent_id,
        'sort_order' => $request->sort_order,
        'status' => $request->status,
    ]);

    return redirect()->route('menus.index');
}public function edit($id)
{
    $menu = Menu::findOrFail($id);

    $parents = Menu::where('id', '!=', $id)->get();

    return view('menus.edit', compact('menu', 'parents'));
}public function update(Request $request, $id)
{
    $menu = Menu::findOrFail($id);

    $menu->update([
        'title' => $request->title,
        'url' => $request->url,
        'parent_id' => $request->parent_id,
        'sort_order' => $request->sort_order,
        'status' => $request->status,
    ]);

    return redirect()->route('menus.index');
}public function destroy($id)
{
    $menu = Menu::findOrFail($id);

    $menu->delete();

    return redirect()->route('menus.index');
}
}
