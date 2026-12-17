@extends('layouts.app')

@section('title', 'Kelola Akun Admin')
@section('page_title', 'Kelola Akun Admin & Pengguna')

@section('content')
<div class="grid grid-cols-1 xl:grid-cols-3 gap-5">
    <div class="xl:col-span-2 bg-white border border-zinc-300 rounded-md overflow-hidden">
        <div class="px-5 py-3.5 border-b border-zinc-300">
            <h2 class="text-sm font-bold text-[#141413]">Daftar Akun Pengguna ({{ $users->count() }})</h2>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-zinc-50 border-b border-zinc-300 text-xs font-semibold text-zinc-700">
                <tr>
                    <th class="px-4 py-2.5">Nama lengkap</th>
                    <th class="px-4 py-2.5">Username</th>
                    <th class="px-4 py-2.5">Hak akses</th>
                    <th class="px-4 py-2.5 text-right">Aksi</th>
                </tr>
                </thead>
                <tbody class="divide-y divide-zinc-200">
                @foreach($users as $u)
                    <tr class="hover:bg-zinc-50">
                        <td class="px-4 py-2.5 font-semibold text-[#141413]">
                            {{ $u->name }}
                            @if($u->id === auth()->id())
                                <span class="ml-1 text-[11px] px-1.5 py-0.5 rounded border border-zinc-300 bg-zinc-100 text-zinc-700">Aktif</span>
                            @endif
                        </td>
                        <td class="px-4 py-2.5 text-xs text-zinc-700">{{ $u->username }}</td>
                        <td class="px-4 py-2.5">
                            <span class="px-2 py-0.5 rounded border text-xs font-semibold {{ $u->isKepalaToko() ? 'bg-blue-50 text-[#175CD3] border-blue-200' : 'bg-zinc-100 text-zinc-800 border-zinc-300' }}">
                                {{ $u->roleLabel() }}
                            </span>
                        </td>
                        <td class="px-4 py-2.5 text-right whitespace-nowrap">
                            <a href="{{ route('admin.index', ['edit' => $u->id]) }}"
                               class="text-xs font-semibold text-[#175CD3] hover:underline mr-2">Ubah</a>
                            @if($u->id !== auth()->id())
                                <form action="{{ route('admin.destroy', $u) }}" method="POST" class="inline"
                                      onsubmit="return confirm('Hapus akun {{ $u->username }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-xs font-semibold text-[#B42318] hover:underline cursor-pointer">Hapus</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="bg-white border border-zinc-300 rounded-md p-5 h-fit">
        <div class="flex items-center justify-between mb-4 pb-3 border-b border-zinc-200">
            <h2 class="text-sm font-bold text-[#141413]">{{ $editUser ? 'Ubah Akun Pengguna' : 'Tambah Akun Admin' }}</h2>
            @if($editUser)
                <a href="{{ route('admin.index') }}" class="text-xs text-zinc-600 hover:text-[#141413]">Batal</a>
            @endif
        </div>

        <form action="{{ $editUser ? route('admin.update', $editUser) : route('admin.store') }}" method="POST" class="space-y-3">
            @csrf
            @if($editUser)
                @method('PUT')
            @endif

            <div>
                <label for="name" class="block text-xs font-semibold text-zinc-800 mb-1">Nama lengkap</label>
                <input type="text" id="name" name="name" value="{{ old('name', $editUser?->name) }}" required
                       class="w-full rounded border border-zinc-300 px-3 py-2 text-sm bg-white">
            </div>

            <div>
                <label for="username" class="block text-xs font-semibold text-zinc-800 mb-1">Username</label>
                <input type="text" id="username" name="username" value="{{ old('username', $editUser?->username) }}" required
                       class="w-full rounded border border-zinc-300 px-3 py-2 text-sm bg-white">
            </div>

            <div>
                <label for="role" class="block text-xs font-semibold text-zinc-800 mb-1">Hak akses</label>
                <select id="role" name="role" required
                        class="w-full rounded border border-zinc-300 px-3 py-2 text-sm bg-white">
                    <option value="admin" @selected(old('role', $editUser?->role ?? 'admin') === 'admin')>Admin</option>
                    <option value="kepala_toko" @selected(old('role', $editUser?->role) === 'kepala_toko')>Kepala Toko</option>
                </select>
            </div>

            <div>
                <label for="password" class="block text-xs font-semibold text-zinc-800 mb-1">
                    Password {{ $editUser ? '(kosongkan jika tidak diubah)' : '' }}
                </label>
                <input type="password" id="password" name="password" {{ $editUser ? '' : 'required' }}
                       class="w-full rounded border border-zinc-300 px-3 py-2 text-sm bg-white">
            </div>

            <button type="submit"
                    class="w-full rounded bg-[#175CD3] hover:bg-[#1E40AF] text-white text-sm font-semibold py-2.5 transition-colors cursor-pointer focus-visible:outline-2 focus-visible:outline-[#175CD3]">
                {{ $editUser ? 'Simpan Perubahan' : 'Simpan Akun' }}
            </button>
        </form>
    </div>
</div>
@endsection
