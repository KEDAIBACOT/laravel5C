@extends('layouts.app')
@section('title', 'Pengguna')
@section('actions')
    <a href="{{ route('users.create') }}" class="btn btn-primary">Tambah pengguna</a>
@endsection
@section('content')
    <x-filter placeholder="Cari nama atau email" :statuses="\App\Models\User::ROLES" name="role" all="Semua peran" />
    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead><tr><th>Nama</th><th>Email</th><th>Telepon</th><th>Peran</th><th></th></tr></thead>
                <tbody>
                    @forelse ($users as $user)
                        <tr>
                            <td>{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            <td>{{ $user->phone ?? '-' }}</td>
                            <td><x-status :value="$user->role" /></td>
                            <td class="text-end text-nowrap">
                                <a href="{{ route('users.edit', $user) }}" class="btn btn-sm btn-outline-secondary" aria-label="Ubah {{ $user->name }}">Ubah</a>
                                @unless ($user->is(auth()->user()))
                                    <x-confirm :id="'hapus-'.$user->id" :action="route('users.destroy', $user)" method="delete" label="Hapus" title="Hapus {{ $user->name }}?" button="btn-sm btn-outline-danger">Pengguna yang sudah punya barang atau transaksi tidak dapat dihapus.</x-confirm>
                                @endunless
                            </td>
                        </tr>
                    @empty
                        <x-empty colspan="5">Tidak ada pengguna yang cocok.</x-empty>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-3">{{ $users->links() }}</div>
@endsection
