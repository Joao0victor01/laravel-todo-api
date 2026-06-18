<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;

class TodoController extends Controller
{
    // In‑memory store using static array (para exemplo simples)
    protected static $todos = [];
    protected static $nextId = 1;

    public function index()
    {
        return response()->json(array_values(self::$todos));
    }

    public function store(Request $request)
    {
        $data = $request->only(['title', 'completed']);
        $data['id'] = self::$nextId++;
        $data['completed'] = $data['completed'] ?? false;
        self::$todos[$data['id']] = $data;
        return response()->json($data, 201);
    }

    public function show($id)
    {
        $todo = self::$todos[$id] ?? null;
        return $todo ? response()->json($todo) : response()->json(['error' => 'Not found'], 404);
    }

    public function update(Request $request, $id)
    {
        if (!isset(self::$todos[$id])) {
            return response()->json(['error' => 'Not found'], 404);
        }
        $data = $request->only(['title', 'completed']);
        self::$todos[$id] = array_merge(self::$todos[$id], $data);
        return response()->json(self::$todos[$id]);
    }

    public function destroy($id)
    {
        if (!isset(self::$todos[$id])) {
            return response()->json(['error' => 'Not found'], 404);
        }
        unset(self::$todos[$id]);
        return response()->json(['deleted' => true]);
    }
}
?>