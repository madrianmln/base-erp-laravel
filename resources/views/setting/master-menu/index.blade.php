@extends('layouts.app')

@section('content')

<div class="row">
    <div class="col-12">
        <div class="d-flex align-items-center justify-content-between mb-4">
            <div>
                <h4 class="main-title mb-0">Master Menu</h4>
                <p class="text-secondary mb-0">Kelola struktur menu dan navigasi sistem</p>
            </div>
            @can('settings.master-menu.create')
                <a href="{{ route('settings.master-menu.create') }}" class="btn btn-primary">
                    <i class="ri-add-line"></i> Tambah Menu
                </a>
            @endcan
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
                            <th>Nama Menu</th>
                            <th>Module</th>
                            <th>Group</th>
                            <th>Route</th>
                            <th>Sort Order</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($menuList as $index => $menu)
                            <tr>
                                <td>{{ $menuList->firstItem() + $index }}</td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="avatar avatar-sm me-3">
                                            <i class="{{ $menu->icon ?? 'ri-circle-line' }}"></i>
                                        </div>
                                        <div>
                                            <h6 class="mb-0">{{ $menu->name }}</h6>
                                            <small class="text-muted">{{ $menu->description }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge bg-info">{{ $menu->module->name ?? 'N/A' }}</span>
                                </td>
                                <td>
                                    <span class="badge bg-secondary">{{ $menu->group ?? 'N/A' }}</span>
                                </td>
                                <td>
                                    <code class="fs-sm">{{ $menu->route ?? 'N/A' }}</code>
                                </td>
                                <td>{{ $menu->sort_order }}</td>
                                <td>
                                    @if($menu->is_active)
                                        <span class="badge bg-success">Aktif</span>
                                    @else
                                        <span class="badge bg-danger">Nonaktif</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="btn-group" role="group">
                                        @can('settings.master-menu.show')
                                            <a href="{{ route('settings.master-menu.show', $menu) }}" class="btn btn-sm btn-outline-info">
                                                <i class="ri-eye-line"></i>
                                            </a>
                                        @endcan
                                        @can('settings.master-menu.edit')
                                            <a href="{{ route('settings.master-menu.edit', $menu) }}" class="btn btn-sm btn-outline-warning">
                                                <i class="ri-edit-line"></i>
                                            </a>
                                        @endcan
                                        @can('settings.master-menu.destroy')
                                            <form action="{{ route('settings.master-menu.destroy', $menu) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus menu ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger">
                                                    <i class="ri-delete-bin-line"></i>
                                                </button>
                                            </form>
                                        @endcan
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-4">
                                    <div class="text-muted">
                                        <i class="ri-menu-line fs-1"></i>
                                        <p class="mt-2">Tidak ada data menu</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

                @if($menuList->hasPages())
                    <div class="d-flex justify-content-center mt-3">
                        {{ $menuList->links('vendor.pagination.compact') }}
                    </div>
                @endif
        </x-card>
    </div>
</div>
@endsection
