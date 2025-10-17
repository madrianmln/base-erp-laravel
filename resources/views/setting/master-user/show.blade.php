@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="d-flex align-items-center justify-content-between mb-4">
            <div>
                <h4 class="main-title mb-0">Detail User</h4>
                <p class="text-secondary mb-0">Informasi lengkap pengguna</p>
            </div>
            <div>
                <a href="{{ route('settings.master-user.edit', $masterUser) }}" class="btn btn-warning">
                    <i class="ri-edit-line"></i> Edit
                </a>
                <a href="{{ route('settings.master-user.index') }}" class="btn btn-outline-secondary">
                    <i class="ri-arrow-left-line"></i> Kembali
                </a>
            </div>
        </div>

        <div class="row">
            <div class="col-md-4">
                <x-card title="Informasi User">
                    <div class="text-center mb-4">
                        <div class="avatar avatar-xl mx-auto mb-3">
                            <img src="{{ asset('build/assets/img/img1.jpg') }}" alt="{{ $masterUser->name }}">
                        </div>
                        <h5 class="mb-1">{{ $masterUser->name }}</h5>
                        <p class="text-muted mb-0">{{ $masterUser->username }}</p>
                    </div>

                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label fw-semibold">Email</label>
                            <p class="mb-0">{{ $masterUser->email }}</p>
                        </div>
                        
                        <div class="col-12">
                            <label class="form-label fw-semibold">Username</label>
                            <p class="mb-0">{{ $masterUser->username }}</p>
                        </div>
                        
                        <div class="col-12">
                            <label class="form-label fw-semibold">Status</label>
                            <p class="mb-0">
                                <span class="badge bg-success">Aktif</span>
                            </p>
                        </div>
                        
                        <div class="col-12">
                            <label class="form-label fw-semibold">Dibuat</label>
                            <p class="mb-0">{{ $masterUser->created_at->format('d M Y H:i') }}</p>
                        </div>
                        
                        <div class="col-12">
                            <label class="form-label fw-semibold">Terakhir Update</label>
                            <p class="mb-0">{{ $masterUser->updated_at->format('d M Y H:i') }}</p>
                        </div>
                    </div>
                </x-card>
            </div>

            <div class="col-md-8">
                <x-card title="Role & Permission">
                    <div class="mb-4">
                        <h6 class="mb-3">Role yang Dimiliki</h6>
                        @if($masterUser->roles->count() > 0)
                            <div class="d-flex flex-wrap gap-2">
                                @foreach($masterUser->roles as $role)
                                    <span class="badge bg-primary fs-sm">{{ $role->name }}</span>
                                @endforeach
                            </div>
                        @else
                            <p class="text-muted mb-0">User belum memiliki role</p>
                        @endif
                    </div>

                    <div>
                        <h6 class="mb-3">Permission yang Dimiliki</h6>
                        @if($masterUser->permissions->count() > 0)
                            <div class="d-flex flex-wrap gap-2">
                                @foreach($masterUser->permissions as $permission)
                                    <span class="badge bg-info fs-sm">{{ $permission->name }}</span>
                                @endforeach
                            </div>
                        @else
                            <p class="text-muted mb-0">User belum memiliki permission langsung</p>
                        @endif
                    </div>
                </x-card>
            </div>
        </div>
    </div>
</div>
@endsection
