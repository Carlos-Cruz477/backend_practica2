<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Http\Resources\UserResource;
use Nette\Utils\Json;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
public function index(Request $request)
{
    $users = User::query()

    
        ->when(
            $request->filled('username'),
            fn ($query) =>
                $query->where('username', 'like', '%' . $request->username . '%')
        )
        ->when(
            $request->filled('email'),
            fn ($query) =>
                $query->where('email', 'like', '%' . $request->email . '%')
        )

        ->when(
            $request->boolean('trashed'),
            fn ($query) => $query->onlyTrashed()
        )
        ->get();

    return UserResource::collection($users);

}


    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreUserRequest $request)
    {
        $data = $request->validated();
        $data['password'] = Str::random(8); // Le colocamos una contraseña por defecto

        $user = User::create($data);
        
        return response()->json(UserResource::make($user), 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $user = User::query()

        ->where('id', '=', $id)
        
        ->get();

        return UserResource::collection($user);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateUserRequest $request, $id)
    {


    $user = User::find($id);

    if (!$user) 
        {
        return response()->json(['message' => 'No se ha encontrado un usuario con ese id.'], 404);
        }

        $data = $request->validated();

        $user->update($data);

        return response()->json($user->getChanges());  


    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $user = User::find($id);


    if (!$user) 
        {
        return response()->json(['message' => 'No se ha encontrado un usuario con ese id.'], 404);
        }
        
        $user->delete();
        return json_encode(["message" => "Usuario borrado correctamente."]);
    }

    public function restore($id)
    {
        $user = User::onlyTrashed()->find($id);


    if (!$user) 
        {
        return response()->json(['message' => 'No se ha encontrado un usuario con ese id.'], 404);
        }

        
        $user->restore();

        return json_encode(["message" => "Usuario restaurado correctamente."]);
    }   

}
