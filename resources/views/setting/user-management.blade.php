@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="d-flex align-items-center justify-content-between mb-4">
            <div>
                <h4 class="main-title mb-0">User Management</h4>
                <p class="text-secondary mb-0">Kelola pengguna, role, menu, dan permission sistem</p>
            </div>
        </div>

        <div class="row g-4">
            <!-- Master User -->
            <div class="col-md-6 col-lg-3">
                <x-card class="h-100">
                    <div class="text-center">
                        <div class="avatar avatar-xl mx-auto mb-3 bg-primary bg-opacity-10">
                            <i class="ri-user-line text-primary fs-1"></i>
                        </div>
                        <h5 class="mb-2">Master User</h5>
                        <p class="text-muted mb-3">Kelola data pengguna sistem, termasuk informasi profil dan status akun.</p>
                        @can('settings.master-user.index')
                            <a href="{{ route('settings.master-user.index') }}" class="btn btn-primary">
                                <i class="ri-arrow-right-line"></i> Kelola User
                            </a>
                        @else
                            <button class="btn btn-primary" disabled>
                                <i class="ri-lock-line"></i> Tidak Ada Akses
                            </button>
                        @endcan
                    </div>
                </x-card>
            </div>

            <!-- Master Role -->
            <div class="col-md-6 col-lg-3">
                <x-card class="h-100">
                    <div class="text-center">
                        <div class="avatar avatar-xl mx-auto mb-3 bg-success bg-opacity-10">
                            <i class="ri-shield-user-line text-success fs-1"></i>
                        </div>
                        <h5 class="mb-2">Master Role</h5>
                        <p class="text-muted mb-3">Kelola role dan permission yang dapat diberikan kepada pengguna.</p>
                        @can('settings.master-role.index')
                            <a href="{{ route('settings.master-role.index') }}" class="btn btn-success">
                                <i class="ri-arrow-right-line"></i> Kelola Role
                            </a>
                        @else
                            <button class="btn btn-success" disabled>
                                <i class="ri-lock-line"></i> Tidak Ada Akses
                            </button>
                        @endcan
                    </div>
                </x-card>
            </div>

            <!-- Master Menu -->
            <div class="col-md-6 col-lg-3">
                <x-card class="h-100">
                    <div class="text-center">
                        <div class="avatar avatar-xl mx-auto mb-3 bg-warning bg-opacity-10">
                            <i class="ri-menu-line text-warning fs-1"></i>
                        </div>
                        <h5 class="mb-2">Master Menu</h5>
                        <p class="text-muted mb-3">Kelola struktur menu dan navigasi sistem untuk setiap modul.</p>
                        @can('settings.master-menu.index')
                            <a href="{{ route('settings.master-menu.index') }}" class="btn btn-warning">
                                <i class="ri-arrow-right-line"></i> Kelola Menu
                            </a>
                        @else
                            <button class="btn btn-warning" disabled>
                                <i class="ri-lock-line"></i> Tidak Ada Akses
                            </button>
                        @endcan
                    </div>
                </x-card>
            </div>

            <!-- Master Permission -->
            <div class="col-md-6 col-lg-3">
                <x-card class="h-100">
                    <div class="text-center">
                        <div class="avatar avatar-xl mx-auto mb-3 bg-info bg-opacity-10">
                            <i class="ri-key-line text-info fs-1"></i>
                        </div>
                        <h5 class="mb-2">Master Permission</h5>
                        <p class="text-muted mb-3">Kelola permission yang dapat diberikan kepada role atau user.</p>
                        @can('settings.master-permission.index')
                            <a href="{{ route('settings.master-permission.index') }}" class="btn btn-info">
                                <i class="ri-arrow-right-line"></i> Kelola Permission
                            </a>
                        @else
                            <button class="btn btn-info" disabled>
                                <i class="ri-lock-line"></i> Tidak Ada Akses
                            </button>
                        @endcan
                    </div>
                </x-card>
            </div>
        </div>

        <!-- Quick Stats -->
        <div class="row mt-5">
            <div class="col-12">
                <h5 class="mb-3">Statistik Sistem</h5>
            </div>
            <div class="col-md-3">
                <x-card class="text-center">
                    <div class="d-flex align-items-center justify-content-center mb-2">
                        <i class="ri-user-line text-primary fs-2"></i>
                    </div>
                    <h4 class="mb-1">{{ \App\Models\User::count() }}</h4>
                    <p class="text-muted mb-0">Total User</p>
                </x-card>
            </div>
            <div class="col-md-3">
                <x-card class="text-center">
                    <div class="d-flex align-items-center justify-content-center mb-2">
                        <i class="ri-shield-user-line text-success fs-2"></i>
                    </div>
                    <h4 class="mb-1">{{ \App\Models\Role::count() }}</h4>
                    <p class="text-muted mb-0">Total Role</p>
                </x-card>
            </div>
            <div class="col-md-3">
                <x-card class="text-center">
                    <div class="d-flex align-items-center justify-content-center mb-2">
                        <i class="ri-menu-line text-warning fs-2"></i>
                    </div>
                    <h4 class="mb-1">{{ \App\Models\Menu::count() }}</h4>
                    <p class="text-muted mb-0">Total Menu</p>
                </x-card>
            </div>
            <div class="col-md-3">
                <x-card class="text-center">
                    <div class="d-flex align-items-center justify-content-center mb-2">
                        <i class="ri-key-line text-info fs-2"></i>
                    </div>
                    <h4 class="mb-1">{{ \App\Models\Permission::count() }}</h4>
                    <p class="text-muted mb-0">Total Permission</p>
                </x-card>
            </div>
        </div>
    </div>
</div>
@endsection
