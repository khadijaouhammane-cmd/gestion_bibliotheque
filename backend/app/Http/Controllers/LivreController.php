<?php
namespace App\Http\Controllers;
use App\Models\Livre;
use App\Http\Requests\StoreLivreRequest;
use App\Http\Resources\LivreResource;

class LivreController extends Controller
{
    public function index() {
        return LivreResource::collection(Livre::all());
    }
    public function store(StoreLivreRequest $request) {
        $livre = Livre::create($request->validated());
        return new LivreResource($livre);
    }
    public function show($id) {
        return new LivreResource(Livre::findOrFail($id));
    }
    public function update(StoreLivreRequest $request, $id) {
        $livre = Livre::findOrFail($id);
        $livre->update($request->validated());
        return new LivreResource($livre);
    }
    public function destroy($id) {
        Livre::findOrFail($id)->delete();
        return response()->json(['message' => 'Livre supprimé']);
    }
}