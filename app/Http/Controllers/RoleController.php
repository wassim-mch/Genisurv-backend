<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreRoleRequest;
use App\Http\Requests\UpdateRoleRequest;
use App\Http\Resources\RoleResource;
use App\Models\Role;
use App\Models\Permission;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class RoleController extends Controller
{
    public function index(): JsonResponse
    {
        $roles = Role::with('permissions')->get();
        
        return response()->json([
            'message' => 'Liste des rôles récupérée avec succès',
            'data'    => RoleResource::collection($roles)
        ]);
    }

    public function store(StoreRoleRequest $request): JsonResponse
    {
        $role = Role::create([
            'name' => $request->validated('name')
        ]);

        if ($request->has('permissions')) {
            $permissionIds = Permission::whereIn('name', $request->permissions)
                ->pluck('id')
                ->toArray();
            $role->permissions()->sync($permissionIds);
        }

        $role->load('permissions');

        return response()->json([
            'status' => 201,
            'message' => 'Rôle créé avec succès',
        ], 201);
    }

    public function show(Role $role): JsonResponse
    {
        $role->load('permissions');

        return response()->json([
            'data'    => new RoleResource($role)
        ]);
    }

    public function update(UpdateRoleRequest $request, Role $role): JsonResponse
    {
        $role->update([
            'name' => $request->validated('name')
        ]);

        if ($request->has('permissions')) {
            $permissionIds = Permission::whereIn('name', $request->permissions)
                ->pluck('id')
                ->toArray();
            $role->permissions()->sync($permissionIds);
        }

        $role->load('permissions');

        return response()->json([
            'status' => 200,
            'message' => 'Rôle mis à jour avec succès',
        ], 200);
    }

    public function destroy(Role $role): JsonResponse
    {
        $role->delete();

        return response()->json([
            'status' => 200,
            'message' => 'Rôle supprimé avec succès'
        ], 200);
    }

    public function indexPermissions(): JsonResponse
    {
        $permissions = Permission::all();

        return response()->json([
            'message' => 'Liste des permissions récupérée avec succès',
            'data'    => $permissions
        ]);
    }
}