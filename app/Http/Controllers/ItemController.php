<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ItemController extends Controller
{
    private $items = [
        [
            'id' => 1,
            'name' => 'Buy New Phone',
            'description' => 'Upgrade phone for better performance',
            'priority' => 'High',
            'score' => 9
        ],
        [
            'id' => 2,
            'name' => 'Save Money',
            'description' => 'Save for future needs',
            'priority' => 'High',
            'score' => 10
        ],
        [
            'id' => 3,
            'name' => 'Buy Shoes',
            'description' => 'Replace old shoes',
            'priority' => 'Medium',
            'score' => 7
        ],
        [
            'id' => 4,
            'name' => 'Go Travel',
            'description' => 'Relax and explore',
            'priority' => 'Low',
            'score' => 6
        ],
        [
            'id' => 5,
            'name' => 'Buy Mouse',
            'description' => 'Improve gaming experience',
            'priority' => 'Medium',
            'score' => 8
        ],
    ];

    public function index()
    {
        $items = $this->items;
        return view('items.index', compact('items'));
    }

    public function show($id)
    {
        $item = collect($this->items)->firstWhere('id', $id);

        if (!$item) {
            abort(404);
        }

        return view('items.show', compact('item'));
    }
}