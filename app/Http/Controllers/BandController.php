<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class BandController extends Controller
{
    public function getAll()
    {
        $bands = $this->getBands();

        return response()->json($bands);
    }

    public function getById($id)
    {
        $band = null;

        foreach ($this->getBands() as $_band) {
            if ((string) $_band['id'] === (string) $id) {
                $band = $_band;
                break;
            }
        }

        return $band ? response()->json($band) : abort(404);
    }

    public function getBandsByGender($gender)
    {
        $bands = [];
        $targetGender = strtolower(urldecode($gender));

        foreach ($this->getBands() as $_band) {
            if (strtolower($_band['gender']) === $targetGender) {
                $bands[] = $_band;
            }
        }

        return response()->json($bands);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'id' => 'nullable|numeric',
            'name' => 'required|min:3',
            'gender' => 'required|min:2',
        ]);

        return response()->json([
            'message' => 'Banda validada com sucesso!',
            'data' => $validated,
        ], 201);
    }

    protected function getBands()
    {
        return [
            [
                'id' => 1,
                'name' => 'dream theater',
                'gender' => 'progressivo',
            ],
            [
                'id' => 2,
                'name' => 'megadeth',
                'gender' => 'thrash metal',
            ],
            [
                'id' => 3,
                'name' => 'dio',
                'gender' => 'heavy metal',
            ],
            [
                'id' => 4,
                'name' => 'metallica',
                'gender' => 'heavy metal',
            ],
            [
                'id' => 5,
                'name' => 'iron maiden',
                'gender' => 'heavy metal',
            ],
        ];
    }
}