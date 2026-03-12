@extends('layouts.master')

@section('top')
    <link rel="stylesheet" href="{{ asset('assets/bower_components/datatables.net-bs/css/dataTables.bootstrap.min.css') }}">

    <style>
        .page-header-area {
            display:flex;
            justify-content:space-between;
            align-items:center;
            margin-bottom:20px;
        }
        .header-box {
            padding:15px 20px;
            background:linear-gradient(90deg,#3e6eff,#00b4ff);
            border-radius:12px;
            color:#fff;
            box-shadow:0 6px 18px rgba(0,0,0,0.08);
        }
        .header-box h3 { margin:0; font-weight:700; }
        .header-box p { margin:0; opacity:.9; font-size:13px; }

        .btn-add {
            background:#00c853;
            color:#fff;
            border-radius:8px;
            padding:8px 14px;
            font-weight:600;
            box-shadow:0 6px 18px rgba(0,200,83,0.2);
            border:none;
        }

        .card {
            background:#fff;
            border-radius:12px;
            padding:18px;
            box-shadow:0 10px 24px rgba(0,0,0,0.04);
        }

        /* Avatar (initials) */
        .avatar {
            width:42px;
            height:42px;
            border-radius:50%;
            display:flex;
            align-items:center;
            justify-content:center;
            color:#fff;
            font-weight:700;
            font-size:14px;
            flex-shrink:0;
        }
        .bg-blue { background:#3e6eff; }
        .bg-indigo { background:#6c5ce7; }
        .bg-green { background:#00b894; }

        /* Name next to avatar */
        .user-cell {
            display:flex;
            align-items:center;
            gap:12px;
            min-width:0;
        }
        .user-name {
            font-weight:600;
            color:#111;
            white-space:nowrap;
            overflow:hidden;
            text-overflow:ellipsis;
        }

        /* Role plain text style (no color badges) */
        .role-text {
            font-weight:600;
            font-size:13px;
            color: #374151;
        }

        table.dataTable thead th { font-weight:700; }
        .table > tbody > tr > td { vertical-align: middle; }

        @media (max-width:768px) {
            .page-header-area { flex-direction:column; align-items:flex-start; gap:.5rem; }
        }
    </style>
@endsection

@section('content')
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade in" role="alert" style="border-radius:10px;">
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
        <strong>Success!</strong> {{ session('success') }}
    </div>
@endif


<div class="page-header-area">
    <div class="header-box">
        <h3>System Users</h3>
        <p>Viewing all registered system accounts</p>
    </div>

    <a href="/register" class="btn btn-add">
        <i class="fa fa-plus"></i> Add User
    </a>
</div>

<div class="card">
    <div class="table-responsive">
        <table id="user-table" class="table table-hover table-striped" style="width:100%;">
            <thead>
            <tr>
                <th style="width:240px">User</th>
                <th style="width:320px">Email</th>
                <th style="width:200px">Role</th>
                <th style="width:180px">Joined</th>
            </tr>
            </thead>
            <tbody></tbody>
        </table>
    </div>
</div>
@endsection

@section('bot')
    <script src="{{ asset('assets/bower_components/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('assets/bower_components/datatables.net-bs/js/dataTables.bootstrap.min.js') }}"></script>

    <script>
        // Create avatar circle only (initials)
        function avatarOnly(name, id) {
            // initials
            if (!name) name = 'U';
            const parts = name.trim().split(/\s+/);
            let initials = (parts[0] ? parts[0][0] : 'U') + (parts[1] ? parts[1][0] : '');
            initials = initials.toUpperCase().slice(0,2);
            const colorClasses = ['bg-blue','bg-indigo','bg-green'];
            const colorClass = colorClasses[(id || 0) % colorClasses.length];
            return `<div class="avatar ${colorClass}">${escapeHtml(initials)}</div>`;
        }

        // Escape HTML to avoid injection
        function escapeHtml(unsafe) {
            if (unsafe === null || unsafe === undefined) return '';
            return String(unsafe)
                .replace(/&/g, "&amp;")
                .replace(/</g, "&lt;")
                .replace(/>/g, "&gt;")
                .replace(/"/g, "&quot;")
                .replace(/'/g, "&#039;");
        }

        // Format role: replace underscores/hyphens with spaces and capitalise words
        function formatRole(role) {
            if (role === null || role === undefined) return '';
            let s = String(role).replace(/[_-]+/g, ' ').trim();
            s = s.split(/\s+/).map(w => w.charAt(0).toUpperCase() + w.slice(1)).join(' ');
            return escapeHtml(s);
        }

        // Format created_at (if you want, you can format date nicely here)
        function formatDate(dt) {
    if (!dt) return '';
    const d = new Date(dt);
    return d.toLocaleDateString();
        }

        // Initialize DataTable
        $('#user-table').DataTable({
    processing: true,
    serverSide: true,
    ajax: "{{ route('api.users') }}",
    columns: [
        {
            data: null,
            orderable: false,
            searchable: false,
            render: function(row) {
                const avatar = avatarOnly(row.name, row.id);
                const name = `<div class="user-name">${escapeHtml(row.name)}</div>`;
                return `<div class="user-cell">${avatar}<div>${name}</div></div>`;
            }
        },
        { data: 'email', name: 'email' },
        { data: 'role', name: 'role' },
        { data: 'date_joined', name: 'date_joined' }
    ],
    order: [],   // 🚨 REQUIRED
    pageLength: 10,
            responsive: true,
            lengthMenu: [10,25,50],
            language: {
                search: "Search:",
                lengthMenu: "Show _MENU_ entries",
                info: "Showing _START_ to _END_ of _TOTAL_ entries",
                paginate: {
                    previous: "Previous",
                    next: "Next"
                }
            }
        });
    </script>
@endsection
