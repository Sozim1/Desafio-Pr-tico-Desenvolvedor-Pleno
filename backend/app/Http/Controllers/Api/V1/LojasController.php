<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Store;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class LojasController extends Controller
{
    public function criar(Request $request)
    {
        $data = $request->validate([
            'nome_loja' => ['required', 'string', 'max:255', 'unique:stores,name'],
            'email_admin' => ['required', 'email', 'max:255', 'unique:users,email'],
            'senha_admin' => ['required', 'string', 'min:6'],
        ]);

        $baseSlug = Str::slug($data['nome_loja']);
        $slug = $baseSlug;
        $suffix = 1;
        while (Store::where('slug', $slug)->exists()) {
            $slug = $baseSlug . '-' . $suffix;
            $suffix++;
        }

        $store = Store::create([
            'name' => $data['nome_loja'],
            'slug' => $slug,
        ]);

        app(PermissionRegistrar::class)->setPermissionsTeamId($store->id);
        $adminRole = Role::firstOrCreate(['name' => 'Admin', 'guard_name' => 'web']);

        $user = User::create([
            'name' => 'Admin ' . $store->name,
            'email' => $data['email_admin'],
            'password' => Hash::make($data['senha_admin']),
            'store_id' => $store->id,
        ]);

        $user->assignRole($adminRole);

        Cache::tags(['lojas'])->flush();

        return response()->json([
            'loja' => $store,
            'admin' => $user,
        ], 201);
    }

    public function listar()
    {
        $page = request()->integer('page', 1);

        $data = Cache::tags(['lojas'])->remember("lojas.list.page.{$page}", 60, function () {
            return Store::latest()->paginate(20);
        });

        return response()->json($data);
    }
}
