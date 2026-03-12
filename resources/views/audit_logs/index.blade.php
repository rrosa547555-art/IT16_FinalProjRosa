@extends('layouts.master')

@section('top')
    <link rel="stylesheet" href="{{ asset('assets/bower_components/datatables.net-bs/css/dataTables.bootstrap.min.css') }}">
    <style>
        .page-header-area {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            flex-wrap: wrap;
            gap: 10px;
        }
        .header-box {
            padding: 15px 20px;
            background: linear-gradient(90deg, #3e6eff, #00b4ff);
            border-radius: 12px;
            color: #fff;
            box-shadow: 0 6px 18px rgba(0,0,0,0.08);
        }
        .header-box h3 { margin: 0; font-weight: 700; }
        .header-box p  { margin: 0; opacity: .9; font-size: 13px; }

        .card {
            background: #fff;
            border-radius: 12px;
            padding: 18px;
            box-shadow: 0 10px 24px rgba(0,0,0,0.04);
        }

        .filter-bar {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            margin-bottom: 16px;
            align-items: flex-end;
        }
        .filter-bar .form-group {
            margin-bottom: 0;
        }
        .filter-bar label {
            font-size: 12px;
            font-weight: 600;
            color: #555;
            margin-bottom: 3px;
            display: block;
        }
        .filter-bar select,
        .filter-bar input[type="date"] {
            border-radius: 8px;
            border: 1px solid #ddd;
            padding: 6px 10px;
            font-size: 13px;
            min-width: 140px;
        }

        .btn-filter {
            background: #3e6eff;
            color: #fff;
            border: none;
            border-radius: 8px;
            padding: 7px 16px;
            font-weight: 600;
            font-size: 13px;
        }
        .btn-filter:hover { background: #2a55d4; color: #fff; }

        .btn-reset {
            background: #eee;
            color: #333;
            border: none;
            border-radius: 8px;
            padding: 7px 16px;
            font-weight: 600;
            font-size: 13px;
        }

        .btn-export-pdf {
            background: #f44336;
            color: #fff;
            border: none;
            border-radius: 8px;
            padding: 8px 14px;
            font-weight: 600;
            box-shadow: 0 6px 18px rgba(244,67,54,0.2);
        }
        .btn-export-pdf:hover { background: #d32f2f; color: #fff; }

        table.dataTable thead th { font-weight: 700; }
        .table > tbody > tr > td { vertical-align: middle; }

        /* Details modal */
        .detail-label { font-weight: 700; color: #555; font-size: 12px; text-transform: uppercase; margin-bottom: 2px; }
        .detail-value { margin-bottom: 12px; word-break: break-word; }
        .json-block {
            background: #f7f8fa;
            border-radius: 8px;
            padding: 10px 14px;
            font-family: 'Courier New', monospace;
            font-size: 12px;
            max-height: 200px;
            overflow-y: auto;
            white-space: pre-wrap;
            border: 1px solid #e8e8e8;
        }

        @media (max-width: 768px) {
            .page-header-area { flex-direction: column; align-items: flex-start; }
            .filter-bar { flex-direction: column; }
        }
    </style>
@endsection

@section('content')
<div class="page-header-area">
    <div class="header-box">
        <h3><i class="fa fa-history"></i> Audit Logs</h3>
        <p>Track all system activity and user actions</p>
    </div>

    <a href="#" id="btn-export" class="btn btn-export-pdf">
        <i class="fa fa-file-pdf-o"></i> Export PDF
    </a>
</div>

<div class="card">
    {{-- Filters --}}
    <div class="filter-bar">
        <div class="form-group">
            <label>Module</label>
            <select id="filter-module" class="form-control">
                <option value="">All Modules</option>
                @foreach($modules as $m)
                    <option value="{{ $m }}">{{ $m }}</option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label>Action</label>
            <select id="filter-action" class="form-control">
                <option value="">All Actions</option>
                @foreach($actions as $a)
                    <option value="{{ $a }}">{{ ucfirst($a) }}</option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label>From</label>
            <input type="date" id="filter-from" class="form-control">
        </div>

        <div class="form-group">
            <label>To</label>
            <input type="date" id="filter-to" class="form-control">
        </div>

        <button class="btn btn-filter" id="btn-filter"><i class="fa fa-search"></i> Filter</button>
        <button class="btn btn-reset" id="btn-reset"><i class="fa fa-refresh"></i> Reset</button>
    </div>

    {{-- Table --}}
    <div class="table-responsive">
        <table id="audit-table" class="table table-hover table-striped" style="width:100%;">
            <thead>
                <tr>
                    <th style="width:160px">Date &amp; Time</th>
                    <th style="width:180px">User</th>
                    <th style="width:100px">Action</th>
                    <th style="width:120px">Module</th>
                    <th>Description</th>
                    <th style="width:70px">Details</th>
                </tr>
            </thead>
            <tbody></tbody>
        </table>
    </div>
</div>

{{-- Details Modal --}}
<div class="modal fade" id="modal-details" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document" style="max-width: 600px;">
        <div class="modal-content" style="border-radius:14px; overflow:hidden;">
            <div class="modal-header" style="background:linear-gradient(90deg,#3e6eff,#00b4ff); color:#fff; border:none;">
                <button type="button" class="close" data-dismiss="modal" style="color:#fff;opacity:.8;">
                    <span>&times;</span>
                </button>
                <h4 class="modal-title"><i class="fa fa-info-circle"></i> Activity Details</h4>
            </div>
            <div class="modal-body" style="padding:20px 24px;">
                <div class="detail-label">Description</div>
                <div class="detail-value" id="detail-description">—</div>

                <div class="detail-label">IP Address</div>
                <div class="detail-value" id="detail-ip">—</div>

                <div class="detail-label">Previous Values</div>
                <div class="detail-value"><div class="json-block" id="detail-old">—</div></div>

                <div class="detail-label">New Values</div>
                <div class="detail-value"><div class="json-block" id="detail-new">—</div></div>
            </div>
            <div class="modal-footer" style="border-top:1px solid #eee;">
                <button class="btn btn-default" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
@endsection

@section('bot')
    <script src="{{ asset('assets/bower_components/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('assets/bower_components/datatables.net-bs/js/dataTables.bootstrap.min.js') }}"></script>

    <script>
        function escapeHtml(unsafe) {
            if (unsafe === null || unsafe === undefined) return '';
            return String(unsafe)
                .replace(/&/g, "&amp;")
                .replace(/</g, "&lt;")
                .replace(/>/g, "&gt;")
                .replace(/"/g, "&quot;")
                .replace(/'/g, "&#039;");
        }

        function prettyJson(str) {
            if (!str || str === 'null') return '—';
            try {
                var obj = JSON.parse(str);
                return JSON.stringify(obj, null, 2);
            } catch(e) {
                return escapeHtml(str);
            }
        }

        var table = $('#audit-table').DataTable({
            processing: true,
            serverSide: true,
            ajax: {
                url: "{{ route('api.audit-logs') }}",
                data: function(d) {
                    d.module = $('#filter-module').val();
                    d.action = $('#filter-action').val();
                    d.from   = $('#filter-from').val();
                    d.to     = $('#filter-to').val();
                }
            },
            columns: [
                { data: 'created_at', name: 'created_at' },
                { data: 'user_name', name: 'user_name',
                  render: function(data) { return escapeHtml(data || '—'); }
                },
                { data: 'action', name: 'action' },
                { data: 'module', name: 'module' },
                { data: 'description', name: 'description',
                  render: function(data) {
                      var text = escapeHtml(data || '—');
                      if (text.length > 60) text = text.substring(0, 60) + '…';
                      return text;
                  }
                },
                { data: 'details', orderable: false, searchable: false }
            ],
            order: [[0, 'desc']],
            pageLength: 25,
            lengthMenu: [10, 25, 50, 100],
            language: {
                search: "Search:",
                lengthMenu: "Show _MENU_ entries",
                info: "Showing _START_ to _END_ of _TOTAL_ logs",
                paginate: { previous: "Previous", next: "Next" }
            }
        });

        // Filter button
        $('#btn-filter').on('click', function() {
            table.ajax.reload();
        });

        // Reset button
        $('#btn-reset').on('click', function() {
            $('#filter-module').val('');
            $('#filter-action').val('');
            $('#filter-from').val('');
            $('#filter-to').val('');
            table.ajax.reload();
        });

        // View details modal
        $(document).on('click', '.view-details', function() {
            var desc = $(this).data('description') || '—';
            var ip   = $(this).data('ip') || '—';
            var oldV = $(this).attr('data-old') || '';
            var newV = $(this).attr('data-new') || '';

            $('#detail-description').text(desc);
            $('#detail-ip').text(ip);
            $('#detail-old').text(prettyJson(oldV));
            $('#detail-new').text(prettyJson(newV));
            $('#modal-details').modal('show');
        });

        // Export PDF
        $('#btn-export').on('click', function(e) {
            e.preventDefault();
            var params = $.param({
                module: $('#filter-module').val(),
                action: $('#filter-action').val(),
                from:   $('#filter-from').val(),
                to:     $('#filter-to').val()
            });
            window.location.href = "{{ route('audit-logs.export') }}?" + params;
        });
    </script>
@endsection
