<?php

declare(strict_types=1);

namespace App\Http\Controllers\V1;

use App\Enums\Identity\Role;
use App\Http\Controllers\Controller;
use App\Http\Requests\RegisterData;
use App\Models\BusinessCustomer;
use App\Models\Customer;
use App\Models\User;
use App\Rules\BelarusianMobilePhone;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    public function login(Request $request): JsonResponse
    {
        $data = $request->validate([
            'phone_number' => ['required', new BelarusianMobilePhone()],
            'password' => ['required', 'string'],
            'is_business_customer' => ['required', 'bool'],
        ]);

        [$relationName, $fieldName] = $data['is_business_customer']
            ? ['businessCustomer', 'contact_phone_number']
            : ['customer', 'phone_number'];

        $user = User::query()
            ->whereRelation(
                $relationName,
                $fieldName,
                $data['phone_number']
            )->first();

        if (! $user || ! Hash::check($data['password'], $user->password)) {
            return response()->json([
                'error' => 'Invalid credentials.',
            ], 422);
        }

        return response()->json([
            'token' => $user->createToken('api_token')->plainTextToken,
        ]);
    }

    public function register(RegisterData $data): JsonResponse
    {
        try {
            return DB::transaction(function () use ($data) {
                $role = $data->boolean('is_business_customer')
                    ? Role::BusinessCustomer
                    : Role::Customer;

                $data = $data->validated();

                $user = User::query()->create([
                    'full_name' => $data['full_name'],
                    'email' => $data['email'],
                    'password' => $data['password'],
                ]);
                $user->roles()->create(['role' => $role]);
                unset($data['full_name'], $data['email'], $data['password']);


                if ($role === Role::Customer) {
                    Customer::query()->create([
                        ...$data,
                        'user_id' => $user->id,
                    ]);

                    return response()->json([
                        'message' => 'Customer created successfully.',
                    ], 201);
                } else {
                    BusinessCustomer::query()->create([
                        ...$data,
                        'user_id' => $user->id,
                        'is_approved' => false,
                        'api_token' => null,
                    ]);

                    return response()->json([
                        'message' => 'Business customer created successfully. You will get email as your account gets approved',
                    ], 202);
                }
            });
        } catch (\Throwable) {
            return response()->json([
                'error' => 'Something went wrong. Try again later.',
            ], 500);
        }
    }

    public function me()
    {
        $user = auth()->user()->load(['customer', 'businessCustomer']);
        $response = [
            'user' => [
                'id' => $user->id,
                'full_name' => $user->full_name,
                'email' => $user->email,
            ],
        ];


        if ($user->customer) {
            return response()->json([
                ...$response,
                'customer' => [
                    'id' => $user->customer->id,
                    'phone_number' => $user->customer->phone_number,
                    'city' => $user->customer->city,
                    'street' => $user->customer->street,
                    'house_number' => $user->customer->house_number,
                    'housing_number' => $user->customer->housing_number,
                    'apartment_number' => $user->customer->apartment_number,
                    'created_at' => $user->customer->created_at->format('Y-m-d'),
                ],
                'business_customer' => null,
            ]);
        } else if ($user->businessCustomer) {
            return response()->json([
                ...$response,
                'customer' => null,
                'business_customer' => [
                    'id' => $user->businessCustomer->id,
                    'company_name' => $user->businessCustomer->company_name,
                    'upn' => $user->businessCustomer->upn,
                    'company_address' => $user->businessCustomer->company_address,
                    'iban' => $user->businessCustomer->iban,
                    'contact_phone_number' => $user->businessCustomer->contact_phone_number,
                    'is_approved' => $user->businessCustomer->is_approved,
                    'api_token' => $user->businessCustomer->api_token,
                    'created_at' => $user->businessCustomer->created_at->format('Y-m-d'),
                ],
            ]);
        } else {
            return response()->json([
                ...$response,
                'customer' => null,
                'business_customer' => null,
            ]);
        }
    }
}
