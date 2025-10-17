@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="d-flex align-items-center justify-content-between mb-4">
            <div>
                <h4 class="main-title mb-0">Master Role</h4>
                <p class="text-secondary mb-0">Kelola role dan permission sistem</p>
            </div>
            <a href="{{ route('settings.master-role.create') }}" class="btn btn-primary">
                <i class="ri-add-line"></i> Tambah Role
            </a>
        </div>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <x-card>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Role</th>
                            <th>Guard</th>
                            <th>Jumlah Permission</th>
                            <th>Jumlah User</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($roles as $index => $role)
                            <tr>
                                <td>{{ $roles->firstItem() + $index }}</td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="avatar avatar-sm me-3">
                                            <i class="ri-shield-user-line"></i>
                                        </div>
                                        <div>
                                            <h6 class="mb-0">{{ $role->name }}</h6>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge bg-secondary">{{ $role->guard_name }}</span>
                                </td>
                                <td>
                                    <span class="badge bg-info">{{ $role->permissions->count() }} permission</span>
                                </td>
                                <td>
                                    <span class="badge bg-success">{{ $role->users->count() }} user</span>
                                </td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('settings.master-role.show', $role) }}" class="btn btn-sm btn-outline-info">
                                            <i class="ri-eye-line"></i>
                                        </a>
                                        <a href="{{ route('settings.master-role.edit', $role) }}" class="btn btn-sm btn-outline-warning">
                                            <i class="ri-edit-line"></i>
                                        </a>
                                        <form action="{{ route('settings.master-role.destroy', $role) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus role ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger">
                                                <i class="ri-delete-bin-line"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-4">
                                    <div class="text-muted">
                                        <i class="ri-shield-user-line fs-1"></i>
                                        <p class="mt-2">Tidak ada data role</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($roles->hasPages())
                <div class="d-flex justify-content-center mt-3">
                    {{ $roles->links('vendor.pagination.compact') }}
                </div>
            @endif
        </x-card>
    </div>
</div>
@endsection
