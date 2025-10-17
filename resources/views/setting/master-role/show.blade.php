@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="d-flex align-items-center justify-content-between mb-4">
            <div>
                <h4 class="main-title mb-0">Detail Role</h4>
                <p class="text-secondary mb-0">Informasi lengkap role dan permission</p>
            </div>
            <div>
                <a href="{{ route('settings.master-role.edit', $masterRole) }}" class="btn btn-warning">
                    <i class="ri-edit-line"></i> Edit
                </a>
                <a href="{{ route('settings.master-role.index') }}" class="btn btn-outline-secondary">
                    <i class="ri-arrow-left-line"></i> Kembali
                </a>
            </div>
        </div>

        <div class="row">
            <div class="col-md-4">
                <x-card title="Informasi Role">
                    <div class="text-center mb-4">
                        <div class="avatar avatar-xl mx-auto mb-3 bg-primary bg-opacity-10">
                            <i class="ri-shield-user-line text-primary fs-1"></i>
                        </div>
                        <h5 class="mb-1">{{ $masterRole->name }}</h5>
                        <p class="text-muted mb-0">{{ $masterRole->guard_name }}</p>
                    </div>

                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label fw-semibold">Nama Role</label>
                            <p class="mb-0">{{ $masterRole->name }}</p>
                        </div>
                        
                        <div class="col-12">
                            <label class="form-label fw-semibold">Guard Name</label>
                            <p class="mb-0">
                                <span class="badge bg-secondary">{{ $masterRole->guard_name }}</span>
                            </p>
                        </div>
                        
                        <div class="col-12">
                            <label class="form-label fw-semibold">Jumlah Permission</label>
                            <p class="mb-0">
                                <span class="badge bg-info">{{ $masterRole->permissions->count() }} permission</span>
                            </p>
                        </div>
                        
                        <div class="col-12">
                            <label class="form-label fw-semibold">Jumlah User</label>
                            <p class="mb-0">
                                <span class="badge bg-success">{{ $masterRole->users->count() }} user</span>
                            </p>
                        </div>
                        
                        <div class="col-12">
                            <label class="form-label fw-semibold">Dibuat</label>
                            <p class="mb-0">{{ $masterRole->created_at->format('d M Y H:i') }}</p>
                        </div>
                        
                        <div class="col-12">
                            <label class="form-label fw-semibold">Terakhir Update</label>
                            <p class="mb-0">{{ $masterRole->updated_at->format('d M Y H:i') }}</p>
                        </div>
                    </div>
                </x-card>
            </div>

            <div class="col-md-8">
                <x-card title="Permission yang Dimiliki">
                    @if($masterRole->permissions->count() > 0)
                        <div class="row">
                            @php
                                $permissionGroups = $masterRole->permissions->groupBy(function($permission) {
                                    $parts = explode(' ', $permission->name);
                                    return $parts[0] ?? 'other';
                                });
                            @endphp
                            
                            @foreach($permissionGroups as $group => $groupPermissions)
                                <div class="col-md-6 mb-3">
                                    <div class="card">
                                        <div class="card-header">
                                            <h6 class="mb-0 text-capitalize">{{ $group }}</h6>
                                        </div>
                                        <div class="card-body">
                                            @foreach($groupPermissions as $permission)
                                                <span class="badge bg-info me-1 mb-1">{{ $permission->name }}</span>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-4">
                            <i class="ri-key-line fs-1 text-muted"></i>
                            <p class="text-muted mt-2">Role ini belum memiliki permission</p>
                        </div>
                    @endif
                </x-card>
            </div>
        </div>
    </div>
</div>
@endsection
