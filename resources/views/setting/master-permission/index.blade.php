@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="d-flex align-items-center justify-content-between mb-4">
            <div>
                <h4 class="main-title mb-0">Master Permission</h4>
                <p class="text-secondary mb-0">Kelola permission sistem</p>
            </div>
            <a href="{{ route('settings.master-permission.create') }}" class="btn btn-primary">
                <i class="ri-add-line"></i> Tambah Permission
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
                            <th>Nama Permission</th>
                            <th>Guard</th>
                            <th>Jumlah Role</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($permissions as $index => $permission)
                            <tr>
                                <td>{{ $permissions->firstItem() + $index }}</td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="avatar avatar-sm me-3">
                                            <i class="ri-key-line"></i>
                                        </div>
                                        <div>
                                            <h6 class="mb-0">{{ $permission->name }}</h6>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge bg-secondary">{{ $permission->guard_name }}</span>
                                </td>
                                <td>
                                    <span class="badge bg-info">{{ $permission->roles->count() }} role</span>
                                </td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('settings.master-permission.show', $permission) }}" class="btn btn-sm btn-outline-info">
                                            <i class="ri-eye-line"></i>
                                        </a>
                                        <a href="{{ route('settings.master-permission.edit', $permission) }}" class="btn btn-sm btn-outline-warning">
                                            <i class="ri-edit-line"></i>
                                        </a>
                                        <form action="{{ route('settings.master-permission.destroy', $permission) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus permission ini?')">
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
                                <td colspan="5" class="text-center py-4">
                                    <div class="text-muted">
                                        <i class="ri-key-line fs-1"></i>
                                        <p class="mt-2">Tidak ada data permission</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($permissions->hasPages())
                <div class="d-flex justify-content-center mt-3">
                    {{ $permissions->links('vendor.pagination.compact') }}
                </div>
            @endif
        </x-card>
    </div>
</div>
@endsection
