@extends('admin.layout')

@section('eyebrow', 'Kelola')
@section('title', 'Lapangan')

@section('page-actions')
    <button type="button" class="btn-primary btn" onclick="document.getElementById('modal-tambah').classList.add('is-open')">
       + Tambah Lapangan
    </button>
@endsection

@section('content')

    <style>
        .lapangan-table {
            min-width: 560px;
        }
        
        .lapangan-table th {
            text-align: left;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: .07em;
            color: rgba(248, 237, 217, .4);
            font-weight: 700;
            padding: 4px 10px 14px;
        }

        .lapangan-table td {
            padding: 16px 10px;
            border-top: 1px solid rgba(248, 237, 217, .07);
            font-size: 14px;
            vertical-align: middle;
        }

        .lapangan-table tbody tr {
            transition: background .12s ease;
        }

        .lapangan-table tbody tr:hover td {
            background: rgba(248, 237, 217, .025);
        }

        .card-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 6px;
        }

        .card-head .count {
            font-size: 12.5px;
            color: rgba(248, 237, 217, .4);
        }

        .nama-lapangan {
            font-family: var(--font-display);
            font-size: 17px;
            letter-spacing: .01em;
        }

        .jenis-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 12px;
            font-weight: 700;
            padding: 5px 12px;
            border-radius: 999px;
        }

        .jenis-pill.futsal {
            background: rgba(50, 112, 57, .18);
            color: #7fc98a;
        }

        .jenis-pill.badminton {
            background: rgba(240, 190, 73, .18);
            color: var(--wheat-sunrise);
        }

        .harga-cell {
            font-weight: 600;
        }

        .aksi-group {
            display: flex;
            gap: 8px;
            justify-content: flex-end;
        }

        .icon-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            width: 36px;
            height: 36px;
            border-radius: 9px;
            border: 1px solid rgba(248, 237, 217, .12);
            background: transparent;
            color: rgba(248, 237, 217, .7);
            cursor: pointer;
            transition: background .15s ease, color .15s ease, border-color .15s ease;
        }

        .icon-btn:hover {
            background: rgba(248, 237, 217, .08);
            color: var(--alabaster-hay);
            border-color: rgba(248, 237, 217, .22);
        }

        .icon-btn.warn:hover {
            background: rgba(221, 92, 54, .14);
            color: var(--cherry-grove);
            border-color: rgba(221, 92, 54, .3);
        }

        .icon-btn svg {
            width: 16px;
            height: 16px;
            flex-shrink: 0;
        }

        form.inline-form {
            display: inline-flex;
        }

        .empty-state {
            text-align: center;
            padding: 56px 20px;
            color: rgba(248, 237, 217, .38);
        }

        .empty-state svg {
            width: 34px;
            height: 34px;
            margin-bottom: 10px;
            opacity: .5;
        }

        .empty-state p {
            margin: 0;
            font-size: 14px;
        }

        /* ===== MODAL ===== */
        .modal-backdrop {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(11, 27, 18, .72);
            backdrop-filter: blur(3px);
            align-items: center;
            justify-content: center;
            z-index: 60;
            padding: 20px;
        }

        .modal-backdrop.is-open {
            display: flex;
        }

        .modal-panel {
            width: 100%;
            max-width: 440px;
            background: #0C2116;
            border: 1px solid rgba(248, 237, 217, .1);
            border-radius: var(--radius-lg);
            padding: 26px 26px 22px;
            animation: modal-in .16s ease;
        }

        @keyframes modal-in {
            from {
                opacity: 0;
                transform: translateY(8px) scale(.98);
            }

            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        .modal-panel h3 {
            font-family: var(--font-display);
            font-weight: 400;
            font-size: 21px;
            letter-spacing: .01em;
            margin: 0 0 18px;
        }

        .form-field {
            display: flex;
            flex-direction: column;
            gap: 6px;
            margin-bottom: 14px;
        }

        .form-field label {
            font-size: 12px;
            font-weight: 600;
            color: rgba(248, 237, 217, .55);
        }

        .form-field input,
        .form-field select {
            background: #132A1C;
            border: 1px solid rgba(248, 237, 217, .16);
            color: var(--alabaster-hay);
            border-radius: 9px;
            padding: 11px 13px;
            font-size: 14px;
            font-family: var(--font-body);
        }

        .form-field input:focus-visible,
        .form-field select:focus-visible {
            outline: 2px solid var(--wheat-sunrise);
            outline-offset: 1px;
        }

        .form-row {
            display: flex;
            gap: 12px;
        }

        .form-row .form-field {
            flex: 1;
        }

        .modal-actions {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin-top: 8px;
        }

        @media (prefers-reduced-motion: reduce) {
            .modal-panel {
                animation: none !important;
            }
        }
    </style>

    <div class="card">
        <div class="card-head">
            <p class="eyebrow" style="margin:0;">Daftar Lapangan</p>
            <span class="count">{{ $lapangans->count() }} lapangan terdaftar</span>
        </div>

        <table class="data-table lapangan-table">
            <thead>
                <tr>
                    <th>Nama Lapangan</th>
                    <th>Jenis</th>
                    <th>Harga / Jam</th>
                    <th>Status</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($lapangans as $lapangan)
                    <tr>
                        <td><span class="nama-lapangan">{{ $lapangan->nama_lapangan }}</span></td>
                        <td>
                            <span class="jenis-pill {{ strtolower($lapangan->jenis) }}">{{ $lapangan->jenis }}</span>
                        </td>
                        <td class="harga-cell">Rp{{ number_format($lapangan->harga_per_jam, 0, ',', '.') }}</td>
                        <td>
                            @include('admin.badge', [
                                'value' => $lapangan->status,
                                'variant' => $lapangan->status === 'Aktif' ? 'hijau' : 'netral',
                            ])
                        </td>
                        <td>
                            <div class="aksi-group">
                                <button type="button" class="icon-btn" title="Edit lapangan"
                                    onclick="document.getElementById('modal-edit-{{ $lapangan->id }}').classList.add('is-open')">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                        stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M12 20h9"></path>
                                        <path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4Z"></path>
                                    </svg>
                                </button>
                                <form action="{{ route('admin.lapangan.toggle-status', $lapangan) }}" method="POST"
                                    class="inline-form">
                                    @csrf @method('PATCH')
                                    <button type="submit"
                                        class="icon-btn {{ $lapangan->status === 'Aktif' ? 'warn' : '' }}"
                                        title="{{ $lapangan->status === 'Aktif' ? 'Nonaktifkan' : 'Aktifkan' }}">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                            stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M18.36 6.64a9 9 0 1 1-12.73 0"></path>
                                            <path d="M12 2v10"></path>
                                        </svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5">
                            <div class="empty-state">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <rect x="3" y="3" width="18" height="18" rx="3"></rect>
                                    <path d="M3 9h18"></path>
                                    <path d="M9 21V9"></path>
                                </svg>
                                <p>Belum ada data lapangan.</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        @foreach ($lapangans as $lapangan)
           {{-- Modal edit per lapangan --}}
           <div id="modal-edit-{{ $lapangan->id }}" class="modal-backdrop"
               onclick="if(event.target===this) this.classList.remove('is-open')">
               <div class="modal-panel">
                   <h3>Edit {{ $lapangan->nama_lapangan }}</h3>
                   <form action="{{ route('admin.lapangan.update', $lapangan) }}" method="POST"
                       class="form-cek-perubahan">
                       @csrf @method('PUT')

                       <div class="form-field">
                           <label>Nama Lapangan</label>
                           <input type="text" name="nama_lapangan" value="{{ $lapangan->nama_lapangan }}"
                               required>
                       </div>

                       <div class="form-row">
                           <div class="form-field">
                               <label>Jenis</label>
                               <select name="jenis" required>
                                   <option value="Futsal" @selected($lapangan->jenis === 'Futsal')>Futsal</option>
                                   <option value="Badminton" @selected($lapangan->jenis === 'Badminton')>Badminton</option>
                               </select>
                           </div>
                           <div class="form-field">
                               <label>Harga / Jam</label>
                               <input type="number" step="0.01" name="harga_per_jam"
                                   value="{{ $lapangan->harga_per_jam }}" required>
                           </div>
                       </div>

                       <div class="form-field">
                           <label>Status</label>
                           <select name="status">
                               <option value="Aktif" @selected($lapangan->status === 'Aktif')>Aktif</option>
                               <option value="Nonaktif" @selected($lapangan->status === 'Nonaktif')>Nonaktif</option>
                           </select>
                       </div>

                       <div class="modal-actions">
                           <button type="button" class="btn-ghost btn"
                               onclick="document.getElementById('modal-edit-{{ $lapangan->id }}').classList.remove('is-open')">Batal</button>
                           <button type="submit" class="btn-primary btn">Simpan Perubahan</button>
                       </div>
                    </form>
                </div>
            </div>
        @endforeach
    </div>

    {{-- Modal tambah lapangan --}}
    <div id="modal-tambah" class="modal-backdrop" onclick="if(event.target===this) this.classList.remove('is-open')">
        <div class="modal-panel">
            <h3>Tambah Lapangan</h3>
            <form action="{{ route('admin.lapangan.store') }}" method="POST">
                @csrf

                <div class="form-field">
                    <label>Nama Lapangan</label>
                    <input type="text" name="nama_lapangan" placeholder="mis. Futsal 3" required>
                </div>

                <div class="form-row">
                    <div class="form-field">
                        <label>Jenis</label>
                        <select name="jenis" required>
                            <option value="Futsal">Futsal</option>
                            <option value="Badminton">Badminton</option>
                        </select>
                    </div>
                    <div class="form-field">
                        <label>Harga / Jam</label>
                        <input type="number" step="0.01" name="harga_per_jam" placeholder="150000" required>
                    </div>
                </div>

                <div class="form-field">
                    <label>Status</label>
                    <select name="status" required>
                        <option value="Aktif">Aktif</option>
                        <option value="Nonaktif">Nonaktif</option>
                    </select>
                </div>

                <div class="modal-actions">
                    <button type="button" class="btn-ghost btn"
                        onclick="document.getElementById('modal-tambah').classList.remove('is-open')">Batal</button>
                    <button type="submit" class="btn-primary btn">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    @include('admin.partials.toast')
    @include('admin.partials.modal-peringatan')
@endsection
