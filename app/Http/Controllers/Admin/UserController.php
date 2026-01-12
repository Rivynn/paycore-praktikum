<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\User\CreateUserRequest;
use App\Http\Requests\Admin\User\UpdateUserRequest;
use App\Models\User;
use App\Services\UserService;
use RealRashid\SweetAlert\Facades\Alert;

class UserController extends Controller
{


    public function __construct(
        protected UserService $userService
    )
    {}

    public function index()
    {
        $users = $this->userService->getAll();
        return view("pages.users.index", compact("users"));
    }
    public function create()
    {
        return view("pages.users.create");
    }

    /**
     * @throws \Throwable
     */
    public function store(CreateUserRequest $request): \Illuminate\Http\RedirectResponse
    {
        $this->userService->create($request->validated());

        Alert::success("Sukses", "Berhasil Menambahkan User baru");

        return redirect()
            ->route("admin.users.index")
            ->with("success", "User created successfully");
    }

    public function edit(User $user)
    {
        return view("pages.users.edit", compact("user"));
    }

    /**
     * @throws \Throwable
     */
    public function update(UpdateUserRequest $request, User $user)
    {
        $this->userService->update($user->id, $request->validated());

        Alert::success("Sukses", "Berhasil mengupdate pengguna");

        return redirect()
            ->route("admin.users.index")
            ->with("success", "User updated successfully");
    }


    /**
     * @throws \Throwable
     */
    public function destroy(User $user): \Illuminate\Http\RedirectResponse
    {
        $this->userService->delete($user->id);

        Alert::success("Sukses", "berhasil menghapus pengguna");
        return redirect()
            ->route("admin.users.index");
    }

}
