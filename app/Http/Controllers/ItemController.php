<?php

namespace App\Http\Controllers;

use App\Models\Item;
use Illuminate\Http\Request;

class ItemController extends Controller
{
    public function index()
    {
        $items = Item::all();
        $html = '
            <form method="POST" action="/api/items">
                ' . csrf_field() . '
                <input type="text" name="field1" placeholder="Field 1">
                <input type="text" name="field2" placeholder="Field 2">
                <button type="submit">Add</button>
            </form>
            <ul>';
        foreach ($items as $item) {
            $html .= '<li>' . htmlspecialchars($item->field1) . ' - ' . htmlspecialchars($item->field2) . '
                <a href="/api/items/' . $item->id . '/edit">Edit</a>
                <form method="POST" action="/api/items/' . $item->id . '/delete" style="display:inline;">
                    ' . csrf_field() . '
                    <button type="submit">Delete</button>
                </form>
            </li>';
        }
        $html .= '</ul>';
        return $html;
    }

    public function store(Request $request)
    {
        Item::create($request->only(['field1', 'field2']));
        return redirect('/api/items');
    }

    public function edit($id)
    {
        $item = Item::findOrFail($id);
        $html = '
            <form method="POST" action="/api/items/' . $item->id . '/update">
                ' . csrf_field() . '
                <input type="text" name="field1" value="' . htmlspecialchars($item->field1) . '">
                <input type="text" name="field2" value="' . htmlspecialchars($item->field2) . '">
                <button type="submit">Update</button>
            </form>
            <a href="/api/items">Back</a>
        ';
        return $html;
    }

    public function update(Request $request, $id)
    {
        $item = Item::findOrFail($id);
        $item->update($request->only(['field1', 'field2']));
        return redirect('/api/items');
    }

    public function destroy($id)
    {
        $item = Item::findOrFail($id);
        $item->delete();
        return redirect('/api/items');
    }
}
