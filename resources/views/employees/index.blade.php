@extends('layouts.master')

@section('top')
    <link rel="stylesheet" href="{{ asset('assets/bower_components/datatables.net-bs/css/dataTables.bootstrap.min.css') }}">
    <style>
        /* copy the styles you already used; minimal changes to labels */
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

        .avatar { width:42px; height:42px; border-radius:50%; display:flex; align-items:center; justify-content:center; color:#fff; font-weight:700; font-size:14px; flex-shrink:0; }
        .bg-blue { background:#3e6eff; }
        .bg-indigo { background:#6c5ce7; }
        .bg-green { background:#00b894; }

        .user-cell { display:flex; align-items:center; gap:12px; min-width:0; }
        .user-name { font-weight:600; color:#111; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; }
        .role-text { font-weight:600; font-size:13px; color: #374151; }

        table.dataTable thead th { font-weight:700; }
        .table > tbody > tr > td { vertical-align: middle; }

        @media (max-width:768px) {
            .page-header-area { flex-direction:column; align-items:flex-start; gap:.5rem; }
        }
    </style>
@endsection

@section('content')
<div class="page-header-area">
    <div class="header-box">
        <h3>Employees</h3>
        <p>Viewing all employees</p>
    </div>

    <a href="{{ route('employees.create') }}" class="btn btn-add">
        <i class="fa fa-plus"></i> Add Employee
    </a>
</div>

<div class="card">
    <div class="table-responsive">
        <table id="employee-table" class="table table-hover table-striped" style="width:100%;">
            <thead>
            <tr>
                <th style="width:240px">Employee</th>
                <th style="width:220px">Email</th>
                <th style="width:200px">Position</th>
                <th style="width:160px">Hired</th>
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
        function avatarOnly(name, id) {
            if (!name) name = 'E';
            const parts = name.trim().split(/\s+/);
            let initials = (parts[0] ? parts[0][0] : 'E') + (parts[1] ? parts[1][0] : '');
            initials = initials.toUpperCase().slice(0,2);
            const colorClasses = ['bg-blue','bg-indigo','bg-green'];
            const colorClass = colorClasses[(id || 0) % colorClasses.length];
            return `<div class="avatar ${colorClass}">${escapeHtml(initials)}</div>`;
        }

        function escapeHtml(unsafe) {
            if (unsafe === null || unsafe === undefined) return '';
            return String(unsafe)
                .replace(/&/g, "&amp;")
                .replace(/</g, "&lt;")
                .replace(/>/g, "&gt;")
                .replace(/"/g, "&quot;")
                .replace(/'/g, "&#039;");
        }

        function formatDate(dt) {
            if (!dt) return '';
            return escapeHtml(dt);
        }

        $('#employee-table').DataTable({
    processing: true,
    serverSide: false,
    ajax: "{{ route('api.employees') }}",
    columns: [
        {
            data: null,
            orderable: false,
            searchable: false,
            render: function(row, type, data) {
                const full = row.full_name || '';
                const avatar = avatarOnly(full, row.id);
                const nameHtml = `<div class="user-name">${escapeHtml(full)}</div>`;
                return `<div class="user-cell">${avatar}<div style="min-width:0;">${nameHtml}</div></div>`;
            }
        },
        { data: 'email', name: 'email', render: function(d){ return escapeHtml(d); } },
        { data: 'position', name: 'position', render: function(d){ return `<div class="role-text">${escapeHtml(d)}</div>`; } },
        { data: 'hired_at', name: 'hired_at', render: function(d){ return formatDate(d); } }
    ],
    order: [[0, 'asc']],
    responsive: true,
    lengthMenu: [10,25,50],
    pageLength: 10
});

    </script>
@endsection
