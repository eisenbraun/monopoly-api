<?php

namespace App\Http\Controllers;

use App\Models\Property;
use Illuminate\Http\Request;

class PropertyController extends Controller
{
    public function index()
    {
        $properties = Property::all();

        // testing for valid offset
        $offset = filter_var(request('offset'), FILTER_VALIDATE_INT);
        $offset = $offset !== false && $offset > 0 && $offset < count($properties)
            ? $offset
            : 0;

        return response()->json(array_slice($properties, $offset, 5));
    }

    public function show(string $property)
    {
        $result = Property::find($property);

        if ($result) {
            return response()->json($result);
        }

        return response(['message' => 'Property not found'], 404);
    }
}
