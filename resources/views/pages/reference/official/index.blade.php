@extends('layout.main')

@section('content')
    <x-breadcrumb :values="[__('menu.reference.menu'), 'Pejabat Struktural']">
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createOfficialModal">
            Tambah Pejabat
        </button>
    </x-breadcrumb>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Nama</th>
                            <th>Jabatan</th>
                            <th>Email</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($data as $official)
                            <tr>
                                <td>{{ $official->name }}</td>
                                <td>{{ $official->position }}</td>
                                <td>{{ $official->email }}</td>
                                <td>
                                    <span class="badge {{ $official->is_active ? 'bg-success' : 'bg-secondary' }}">
                                        {{ $official->is_active ? 'Aktif' : 'Nonaktif' }}
                                    </span>
                                </td>
                                <td>
                                    <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal"
                                        data-bs-target="#editOfficialModal-{{ $official->id }}">Edit</button>
                                    <form action="{{ route('reference.official.destroy', $official) }}" method="POST"
                                        class="d-inline">
                                        @csrf @method('DELETE')
                                        <button type="button"
                                            class="btn btn-sm btn-outline-danger btn-delete">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center">Belum ada data pejabat.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            {!! $data->links() !!}
        </div>
    </div>

    {{-- MODAL EDIT (dipindah ke luar tabel agar HTML valid) --}}
    @foreach ($data as $official)
        <div class="modal fade" id="editOfficialModal-{{ $official->id }}" tabindex="-1">
            <div class="modal-dialog">
                <form action="{{ route('reference.official.update', $official) }}" method="POST" class="modal-content">
                    @csrf @method('PUT')
                    {{-- Identifier untuk script & error display --}}
                    <input type="hidden" name="_form_type" value="edit">
                    <input type="hidden" name="_form_id" value="{{ $official->id }}">

                    <div class="modal-header">
                        <h5 class="modal-title">Edit Pejabat</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        {{-- Error hanya tampil jika error-nya berasal dari modal edit PEJABAT INI --}}
                        @if ($errors->any() && old('_form_type') == 'edit' && old('_form_id') == $official->id)
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                        <div class="mb-3">
                            <label class="form-label">Nama</label>
                            <input type="text" name="name" class="form-control"
                                value="{{ old('_form_id') == $official->id ? old('name') : $official->name }}" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Jabatan</label>
                            <input type="text" name="position" class="form-control"
                                value="{{ old('_form_id') == $official->id ? old('position') : $official->position }}"
                                required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control"
                                value="{{ old('_form_id') == $official->id ? old('email') : $official->email }}" required>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="is_active" value="1"
                                {{ ($old = old('_form_id') == $official->id ? old('is_active', false) : $official->is_active) ? 'checked' : '' }}>
                            <label class="form-check-label">Aktif</label>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    @endforeach

    {{-- MODAL CREATE --}}
    <div class="modal fade" id="createOfficialModal" tabindex="-1">
        <div class="modal-dialog">
            <form action="{{ route('reference.official.store') }}" method="POST" class="modal-content">
                @csrf
                {{-- Identifier untuk script & error display --}}
                <input type="hidden" name="_form_type" value="create">

                <div class="modal-header">
                    <h5 class="modal-title">Tambah Pejabat Struktural</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    {{-- Error hanya tampil jika error-nya berasal dari modal create --}}
                    @if ($errors->any() && old('_form_type') == 'create')
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    <div class="mb-3">
                        <label class="form-label">Nama</label>
                        <input type="text" name="name" class="form-control"
                            value="{{ old('_form_type') == 'create' ? old('name') : '' }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Jabatan</label>
                        <input type="text" name="position" class="form-control" placeholder="cth: Dekan Fakultas"
                            value="{{ old('_form_type') == 'create' ? old('position') : '' }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" placeholder="email@unisba.ac.id"
                            value="{{ old('_form_type') == 'create' ? old('email') : '' }}" required>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="is_active" value="1"
                            {{ old('_form_type') == 'create' ? (old('is_active') ? 'checked' : '') : 'checked' }}>
                        <label class="form-check-label">Aktif</label>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('script')
    <script>
        @if ($errors->any())
            @if (old('_form_type') == 'create')
                // Buka modal create jika error berasal dari form create
                var modalCreate = new bootstrap.Modal(document.getElementById('createOfficialModal'));
                modalCreate.show();
            @elseif (old('_form_type') == 'edit')
                // Buka modal edit yang tepat jika error berasal dari form edit
                var modalEdit = new bootstrap.Modal(document.getElementById('editOfficialModal-{{ old('_form_id') }}'));
                modalEdit.show();
            @endif
        @endif
    </script>
@endpush
