<?php
namespace App\Services;

use App\Repositories\AuthRepository;
use Illuminate\Support\Facades\Auth;

class AuthService
{
    protected $repository;

    public function __construct(AuthRepository $repository)
    {
        $this->repository = $repository;
    }

    public function login(array $data)
    {
        $user = $this->repository->findByEmail($data['email']);

        if(!$user || !$this->repository->checkPassword($user, $data['password'])){
            throw new \Exception("Invalid credentials");
        }

        // تسجيل الدخول في Laravel
        Auth::login($user);

        return $user;
    }

    public function logout()
    {
        Auth::logout();
    }
}
