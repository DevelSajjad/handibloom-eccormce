@extends('admin.layouts.app')

@section('title', page_title('Roles & Permissions', 'Console'))

@push('styles')
  <link rel="stylesheet" href="{{ asset('assets/admin-settings.css') }}" />
@endpush

@section('content')
  @include('admin.partials.topbar', [
    'kicker' => '<svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M12 2v20M2 12h20"/></svg> Settings',
    'title' => 'Roles &',
    'accent' => 'Permissions',
    'primary' => '<button class="btn btn-primary" id="openRoleModal"><svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M12 5v14M5 12h14"/></svg><span class="btn-text">Add role</span></button>',
  ])

  <div class="page-head" data-reveal>
    <div>
      <h2 class="greeting">Roles &amp; <em>permissions</em>.</h2>
      <p>Create as many roles as you need, then decide exactly what each one can reach.</p>
    </div>
  </div>

  <div class="stat-strip" data-reveal>
    <article class="card stat">
      <div class="stat-top">
        <span class="stat-ico t-clay">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10Z"/></svg>
        </span>
      </div>
      <div class="stat-num">{{ $stats['roles'] }}</div>
      <div class="stat-label">Roles</div>
    </article>
    <article class="card stat">
      <div class="stat-top">
        <span class="stat-ico t-sage">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
        </span>
      </div>
      <div class="stat-num">{{ $stats['permissions'] }}</div>
      <div class="stat-label">Permissions</div>
    </article>
    <article class="card stat">
      <div class="stat-top">
        <span class="stat-ico t-gold">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/></svg>
        </span>
      </div>
      <div class="stat-num">{{ $stats['unassigned'] }}</div>
      <div class="stat-label">Roles without members</div>
    </article>
  </div>

  <section class="card table-card" data-reveal>
    <div class="card-pad" style="padding-bottom: 16px">
      <div class="card-head">
        <div>
          <h2>All roles</h2>
          <p>Add multiple roles and tune their permissions.</p>
        </div>
        <div class="table-tools">
          <div class="dt-search">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/></svg>
            <input type="text" id="roleSearch" placeholder="Search roles…" aria-label="Search roles" />
          </div>
        </div>
      </div>
    </div>
    <div class="table-scroll">
      <table id="rolesTable" class="dt-table">
        <thead>
          <tr>
            <th>Role</th>
            <th>Permissions</th>
            <th>Members</th>
            <th></th>
          </tr>
        </thead>
      </table>
    </div>
  </section>

  {{-- Add / edit role --}}
  <div class="modal" id="roleModal" aria-hidden="true">
    <div class="modal-card modal-card--lg" role="dialog" aria-modal="true" aria-labelledby="roleModalTitle">
      <div class="modal-head">
        <div>
          <h3 id="roleModalTitle">Add role</h3>
          <p>Name the role and select the permissions it grants.</p>
        </div>
        <button type="button" class="modal-x" data-close aria-label="Close">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M18 6 6 18M6 6l12 12"/></svg>
        </button>
      </div>
      <form id="roleForm">
        <input type="hidden" id="roleId" />
        <div class="modal-body">
          <div class="form-error" id="roleError"></div>
          <label class="fld"><span>Role name</span>
            <input type="text" id="roleName" name="name" placeholder="e.g. Fulfilment Lead" required />
          </label>
          <div class="fld">
            <span>Permissions</span>
            <div class="perm-search">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/></svg>
              <input type="text" id="rolePermSearch" placeholder="Search permissions…" aria-label="Search permissions" autocomplete="off" />
            </div>
            <div class="perm-grid">
              @foreach ($groups as $group => $permissions)
                <div class="perm-group">
                  <h4>
                    {{ $group }}
                    <button type="button" data-all>Select all</button>
                  </h4>
                  @foreach ($permissions as $permission)
                    <label class="check">
                      <input type="checkbox" name="permissions[]" value="{{ $permission }}" />
                      <span class="pn">{{ $permission }}</span>
                    </label>
                  @endforeach
                </div>
              @endforeach
            </div>
          </div>
        </div>
        <div class="modal-foot">
          <button type="button" class="btn btn-ghost" data-close>Cancel</button>
          <button type="submit" class="btn btn-primary" id="roleSubmit">Create role</button>
        </div>
      </form>
    </div>
  </div>
@endsection

@push('scripts')
  <script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
  <script>
    (function () {
      var CSRF = document.querySelector('meta[name="csrf-token"]').content;
      $.ajaxSetup({ headers: { 'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json' } });

      var R = {
        data: @json(route('admin.settings.roles.data')),
        base: @json(route('admin.settings.roles')),
        edit: @json(route('admin.settings.roles.edit', ['role' => '__ID__']))
      };

      function esc(s) { return $('<div>').text(s == null ? '' : s).html(); }

      var table = $('#rolesTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: { url: R.data },
        order: [[0, 'asc']],
        pageLength: 10,
        dom: 'rt<"dt-bottom"ip>',
        language: {
          emptyTable: 'No roles yet — add your first one',
          zeroRecords: 'No matching roles',
          processing: 'Loading…',
          info: 'Showing _START_–_END_ of _TOTAL_',
          infoEmpty: 'No entries',
          infoFiltered: '(filtered from _MAX_ total)',
          paginate: { previous: '‹', next: '›' }
        },
        columns: [
          { data: 'name', name: 'name', render: function (d) { return '<b>' + esc(d) + '</b>'; } },
          { data: 'permissions', name: 'permissions', orderable: false, searchable: false },
          { data: 'users_count', name: 'users_count', orderable: false, searchable: false },
          { data: 'action', name: 'action', orderable: false, searchable: false, className: 'col-actions' }
        ]
      });

      $('#roleSearch').on('input', function () { table.search(this.value).draw(); });

      var modal = document.getElementById('roleModal');
      var form = document.getElementById('roleForm');
      var errBox = document.getElementById('roleError');
      var submitBtn = document.getElementById('roleSubmit');
      var permSearch = document.getElementById('rolePermSearch');

      function filterPermissions(q) {
        q = (q || '').trim().toLowerCase();
        $('.perm-group').each(function () {
          var group = $(this);
          var any = false;
          group.find('.check').each(function () {
            var text = $(this).text().toLowerCase();
            var match = !q || text.indexOf(q) !== -1;
            $(this).toggleClass('is-hidden', !match);
            if (match) any = true;
          });
          group.toggleClass('is-hidden', !any);
        });
      }

      permSearch.addEventListener('input', function () { filterPermissions(this.value); });

      function syncGroupButtons() {
        $('.perm-group').each(function () {
          var boxes = $(this).find('input[name="permissions[]"]');
          var all = boxes.length > 0 && boxes.length === boxes.filter(':checked').length;
          $(this).find('[data-all]').text(all ? 'Clear all' : 'Select all');
        });
      }

      function resetForm() {
        form.reset();
        document.getElementById('roleId').value = '';
        errBox.classList.remove('show');
        errBox.textContent = '';
        permSearch.value = '';
        filterPermissions('');
        syncGroupButtons();
      }

      function openAdd() {
        resetForm();
        document.getElementById('roleModalTitle').textContent = 'Add role';
        submitBtn.textContent = 'Create role';
        modal.classList.add('open');
      }

      function openEdit(role) {
        resetForm();
        document.getElementById('roleModalTitle').textContent = 'Edit role';
        submitBtn.textContent = 'Update role';
        document.getElementById('roleId').value = role.id;
        document.getElementById('roleName').value = role.name;
        (role.permissions || []).forEach(function (p) {
          $('input[name="permissions[]"][value="' + p.replace(/"/g, '\\"') + '"]').prop('checked', true);
        });
        syncGroupButtons();
        modal.classList.add('open');
      }

      function close() { modal.classList.remove('open'); }

      function showError(xhr) {
        var msg = 'Something went wrong. Please try again.';
        if (xhr && xhr.responseJSON) {
          if (xhr.responseJSON.errors) {
            var k = Object.keys(xhr.responseJSON.errors)[0];
            if (k) msg = xhr.responseJSON.errors[k][0];
          } else if (xhr.responseJSON.message) {
            msg = xhr.responseJSON.message;
          }
        }
        errBox.textContent = msg;
        errBox.classList.add('show');
      }

      $(document).on('click', '[data-close]', close);
      modal.addEventListener('click', function (e) { if (e.target === modal) close(); });
      document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && modal.classList.contains('open')) close(); });

      $(document).on('click', '.perm-group [data-all]', function () {
        var group = $(this).closest('.perm-group');
        var boxes = group.find('input[name="permissions[]"]');
        var allChecked = boxes.length === boxes.filter(':checked').length;
        boxes.prop('checked', !allChecked);
        syncGroupButtons();
      });

      $('#openRoleModal').on('click', openAdd);

      $('#rolesTable tbody').on('click', '.act-edit', function () {
        var id = $(this).data('id');
        $.getJSON(R.edit.replace('__ID__', id))
          .done(openEdit)
          .fail(function () { window.hbToast('Could not load that role.'); });
      });

      $('#rolesTable tbody').on('click', '.act-del', function () {
        var id = $(this).data('id');
        var name = $(this).data('name');
        if (!window.confirm('Delete the "' + name + '" role?')) return;
        $.ajax({ url: R.base + '/' + id, type: 'DELETE' })
          .done(function (res) { table.ajax.reload(null, false); window.hbToast(res.message); })
          .fail(function (xhr) { window.hbToast(xhr.responseJSON ? xhr.responseJSON.message : 'Could not delete role.'); });
      });

      form.addEventListener('submit', function (e) {
        e.preventDefault();
        var id = document.getElementById('roleId').value;
        var permissions = [];
        $('input[name="permissions[]"]:checked').each(function () { permissions.push(this.value); });

        var payload = { name: document.getElementById('roleName').value, permissions: permissions };

        $.ajax({
          url: id ? R.base + '/' + id : R.base,
          type: id ? 'PUT' : 'POST',
          contentType: 'application/json',
          data: JSON.stringify(payload)
        }).done(function (res) {
          close();
          table.ajax.reload(null, false);
          window.hbToast(res.message);
        }).fail(showError);
      });
    })();
  </script>
@endpush
