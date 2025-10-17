@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="d-flex align-items-center justify-content-between mb-4">
            <div>
                <h4 class="main-title mb-0">Edit Role</h4>
                <p class="text-secondary mb-0">Ubah data role dan permission</p>
            </div>
            <a href="{{ route('settings.master-role.index') }}" class="btn btn-outline-secondary">
                <i class="ri-arrow-left-line"></i> Kembali
            </a>
        </div>

        <x-card>
            <form action="{{ route('settings.master-role.update', $masterRole) }}" method="POST">
                @csrf
                @method('PUT')
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="name" class="form-label">Nama Role <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                   id="name" name="name" value="{{ old('name', $masterRole->name) }}" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="guard_name" class="form-label">Guard Name <span class="text-danger">*</span></label>
                            <select class="form-select @error('guard_name') is-invalid @enderror" 
                                    id="guard_name" name="guard_name" required>
                                <option value="web" {{ old('guard_name', $masterRole->guard_name) == 'web' ? 'selected' : '' }}>Web</option>
                                <option value="api" {{ old('guard_name', $masterRole->guard_name) == 'api' ? 'selected' : '' }}>API</option>
                            </select>
                            @error('guard_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label">Permission <span class="text-danger">*</span></label>
                    <div class="row">
                        @php
                            $permissionGroups = $permissions->groupBy(function($permission) {
                                $parts = explode(' ', $permission->name);
                                return $parts[0] ?? 'other';
                            });
                            $rolePermissions = $masterRole->permissions->pluck('id')->toArray();
                        @endphp
                        
                        @foreach($permissionGroups as $group => $groupPermissions)
                            <div class="col-md-4 mb-3">
                                <div class="card">
                                    <div class="card-header">
                                        <h6 class="mb-0 text-capitalize">{{ $group }}</h6>
                                    </div>
                                    <div class="card-body">
                                        @foreach($groupPermissions as $permission)
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" 
                                                       name="permissions[]" value="{{ $permission->id }}" 
                                                       id="permission_{{ $permission->id }}"
                                                       {{ in_array($permission->id, old('permissions', $rolePermissions)) ? 'checked' : '' }}>
                                                <label class="form-check-label" for="permission_{{ $permission->id }}">
                                                    {{ $permission->name }}
                                                </label>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    @error('permissions')
                        <div class="text-danger fs-sm">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('settings.master-role.index') }}" class="btn btn-outline-secondary">
                        Batal
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="ri-save-line"></i> Update
                    </button>
                </div>
            </form>
        </x-card>
    </div>
</div>
@endsection
