<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Http\Resources\UserResource;
use Nette\Utils\Json;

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
        return User::findOrFail($id);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateUserRequest $request, User $user)
    {

        $data = $request->validated();

        $user->update($data);

        return response()->json($user->getChanges());
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user)
    {
        $user->delete();
        return json_encode(["message" => "Usuario borrado correctamente."]);
    }

    public function restore($id)
    {
        $user = User::onlyTrashed()->findOrFail($id);
        $user->restore();

        return json_encode(["message" => "Usuario restaurado correctamente."]);
    }   

}
