<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Str;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->query("search");
        $query = User::query();

        if ($search) {
            $query->where("name", "like", "%".$search."%");
        }

        $users = $query->get();

        $data = [
            "status" => "success",
            "message" => "user list",
            "data" => [
                "users" => $users
            ]
        ];

        return response()->json($data, 200);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $rules = [
            "name" => ["required", "string"],
            "address" => ["required", "string"],
            "images" => ["image"],
        ];

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            throw new ValidationException($validator);
        }

        $validated = $validator->validated();

        $toinsert = [
            "name" => $validated["name"],
            "address" => $validated["address"]
        ];

        if ($request->hasFile("images")) {
            $file = $request->file("images");
            $ext = $file->getClientOriginalExtension();
            $filename = "images/".Str::random(16). ".".$ext;

            try {
                Storage::disk("public")->put($filename, $file->getContent());
                $toinsert["images"] = $filename;
            } catch (\Throwable $th) {
                Log::error("failed to store images", ["error" => $th]);
                $toinsert["images"] = null;
            }
        }

        $user = User::create($toinsert);

        $data = [
            "status" => "success",
            "message" => "user created",
            "data" => [
                "user" => $user,
            ]
        ];

        return response()->json($data, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(User $user)
    {
        $data = [
            "status" => "success",
            "message" => "user showed",
            "data" => [
                "user" => $user,
            ]
        ];

        return response()->json($data, 200);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(User $user)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, User $user)
    {
        $rules = [
            "name" => ["required", "string"],
            "address" => ["required", "string"],
            "images" => ["image"],
        ];

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            throw new ValidationException($validator);
        }

        $validated = $validator->validated();

        $toupdate = [
            "name" => $validated["name"],
            "address" => $validated["address"]
        ];

        if ($request->hasFile("images")) {
            $file = $request->file("images");
            $ext = $file->getClientOriginalExtension();
            $filename = "images/".Str::random(16). ".".$ext;

            try {
                Storage::disk("public")->put($filename, $file->getContent());
                $toupdate["images"] = $filename;

                if ($user->images) {
                    Storage::disk("public")->delete($user->images);
                }

            } catch (\Throwable $th) {
                Log::error("failed to store images", ["error" => $th]);
            }
        }

        $user->update($toupdate);
        $user->refresh();

        $data = [
            "status" => "success",
            "message" => "user updated",
            "data" => [
                "user" => $user,
            ]
        ];

        return response()->json($data, 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user)
    {
        //
        if ($user->images) {
            Storage::disk("public")->delete($user->images);
        }

        $user->delete();

        $data = [
            "status" => "success",
            "message" => "user deleted",
            "data" => [
                "user" => null,
            ]
        ];

        return response()->json($data, 200);
    }

    public function uploadImage(Request $request, User $user)
    {
        $rules = [
            "images" => ["required", "image"],
        ];

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            throw new ValidationException($validator);
        }

        $validated = $validator->validated();

        $toupdate = [];
        if ($request->hasFile("images")) {
            $file = $request->file("images");
            $ext = $file->getClientOriginalExtension();
            $filename = "images/".Str::random(16). ".".$ext;

            try {
                Storage::disk("public")->put($filename, $file->getContent());
                $toupdate["images"] = $filename;

                if ($user->images) {
                    Storage::disk("public")->delete($user->images);
                }

            } catch (\Throwable $th) {
                Log::error("failed to store images", ["error" => $th]);
            }
        }

        if (!empty($toupdate)) {
            $user->update($toupdate);
            $user->refresh();
        }

        $data = [
            "status" => "success",
            "message" => "user images uploaded",
            "data" => [
                "user" => $user,
            ]
        ];

        return response()->json($data, 200);
    }
}
