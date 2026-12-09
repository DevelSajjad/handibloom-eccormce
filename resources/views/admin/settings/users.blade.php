@extends('admin.layouts.app')

@section('title', page_title('Users', 'Console'))

@push('styles')
  <link rel="stylesheet" href="{{ asset('assets/admin-settings.css') }}" />
@endpush

@section('content')
  @include('admin.partials.topbar', [
    'kicker' => '<svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M12 2v20M2 12h20"/></svg> Settings',
    'title' => 'Team',
    'accent' => 'Users',
    'primary' => '<button class="btn btn-primary" id="openUserModal"><svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M12 5v14M5 12h14"/></svg><span class="btn-text">Add user</span></button>',
  ])

  <div class="page-head" data-reveal>
    <div>
      <h2 class="greeting">People &amp; <em>access</em>.</h2>
      <p>Manage the people in your atelier and the roles that shape what they can do.</p>
    </div>
  </div>

  <div class="stat-strip" data-reveal>
    <article class="card stat">
      <div class="stat-top">
        <span class="stat-ico t-clay">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/></svg>
        </span>
      </div>
      <div class="stat-num">{{ $stats['users'] }}</div>
      <div class="stat-label">Team members</div>
    </article>
    <article class="card stat">
      <div class="stat-top">
        <span class="stat-ico t-sage">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10Z"/><path d="m9 12 2 2 4-4"/></svg>
        </span>
      </div>
      <div class="stat-num">{{ $stats['roles'] }}</div>
      <div class="stat-label">Roles defined</div>
    </article>
    <article class="card stat">
      <div class="stat-top">
        <span class="stat-ico t-gold">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="m12 2.8 2.9 5.9 6.5.9-4.7 4.6 1.1 6.5L12 17.6 6.2 20.7l1.1-6.5L2.6 9.6l6.5-.9Z"/></svg>
        </span>
      </div>
      <div class="stat-num">{{ $stats['admins'] }}</div>
      <div class="stat-label">Super admins</div>
    </article>
  </div>

  <section class="card table-card" data-reveal>
    <div class="card-pad" style="padding-bottom: 16px">
      <div class="card-head">
        <div>
          <h2>All users</h2>
          <p>Search, edit roles, or remove members.</p>
        </div>
        <div class="table-tools">
          <div class="dt-search">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/></svg>
            <input type="text" id="userSearch" placeholder="Search users…" aria-label="Search users" />
          </div>
        </div>
      </div>
    </div>
    <div class="table-scroll">
      <table id="usersTable" class="dt-table">
        <thead>
          <tr>
            <th>Name</th>
            <th>Email</th>
            <th>Roles</th>
            <th>Joined</th>
            <th></th>
          </tr>
        </thead>
      </table>
    </div>
  </section>

  {{-- Add / edit user --}}
  <div class="modal" id="userModal" aria-hidden="true">
    <div class="modal-card" role="dialog" aria-modal="true" aria-labelledby="userModalTitle">
      <div class="modal-head">
        <div>
          <h3 id="userModalTitle">Add user</h3>
          <p>Assign one or more roles to control their access.</p>
        </div>
        <button type="button" class="modal-x" data-close aria-label="Close">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M18 6 6 18M6 6l12 12"/></svg>
        </button>
      </div>
      <form id="userForm">
        <input type="hidden" id="userId" />
        <div class="modal-body">
          <div class="form-error" id="userError"></div>
          <label class="fld"><span>Full name</span>
            <input type="text" id="name" name="name" placeholder="e.g. Amara Okafor" required />
          </label>
          <label class="fld"><span>Email address</span>
            <input type="email" id="email" name="email" placeholder="name@handibloom.test" required />
          </label>
          <label class="fld"><span>Password <small id="pwHint"></small></span>
            <input type="password" id="password" name="password" placeholder="At least 8 characters" autocomplete="new-password" />
          </label>
          <div class="fld">
            <span>Roles</span>
            <div class="role-checks">
              @foreach ($roles as $role)
                <label class="check">
                  <input type="checkbox" name="roles[]" value="{{ $role->name }}" />
                  <span>{{ $role->name }}</span>
                </label>
              @endforeach
            </div>
          </div>
        </div>
        <div class="modal-foot">
          <button type="button" class="btn btn-ghost" data-close>Cancel</button>
          <button type="submit" class="btn btn-primary">Save user</button>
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
        data: @json(route('admin.settings.users.data')),
        base: @json(route('admin.settings.users')),
        edit: @json(route('admin.settings.users.edit', ['user' => '__ID__']))
      };

      function esc(s) { return $('<div>').text(s == null ? '' : s).html(); }

      var table = $('#usersTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: { url: R.data },
        order: [[3, 'desc']],
        pageLength: 10,
        dom: 'rt<"dt-bottom"ip>',
        language: {
          emptyTable: 'No team members yet',
          zeroRecords: 'No matching users',
          processing: 'Loading…',
          info: 'Showing _START_–_END_ of _TOTAL_',
          infoEmpty: 'No entries',
          infoFiltered: '(filtered from _MAX_ total)',
          paginate: { previous: '‹', next: '›' }
        },
        columns: [
          { data: 'name', name: 'name', render: function (d) {
              var parts = String(d || '').trim().split(/\s+/);
              var ini = (parts[0] ? parts[0][0] : '') + (parts[1] ? parts[1][0] : '');
              return '<div class="cell-user"><span class="ava">' + esc(ini.toUpperCase()) + '</span><b>' + esc(d) + '</b></div>';
          } },
          { data: 'email', name: 'email', render: function (d) { return '<span class="cell-email">' + esc(d) + '</span>'; } },
          { data: 'roles', name: 'roles', orderable: false, searchable: false },
          { data: 'created_at', name: 'created_at' },
          { data: 'action', name: 'action', orderable: false, searchable: false, className: 'col-actions' }
        ]
      });

      $('#userSearch').on('input', function () { table.search(this.value).draw(); });

      var modal = document.getElementById('userModal');
      var form = document.getElementById('userForm');
      var errBox = document.getElementById('userError');

      function resetForm() {
        form.reset();
        document.getElementById('userId').value = '';
        errBox.classList.remove('show');
        errBox.textContent = '';
        $('#password').prop('required', true);
        document.getElementById('pwHint').textContent = '';
        $('input[name="roles[]"]').prop('checked', false);
      }

      function openAdd() {
        resetForm();
        document.getElementById('userModalTitle').textContent = 'Add user';
        modal.classList.add('open');
      }

      function openEdit(u) {
        resetForm();
        document.getElementById('userModalTitle').textContent = 'Edit user';
        document.getElementById('userId').value = u.id;
        document.getElementById('name').value = u.name;
        document.getElementById('email').value = u.email;
        $('#password').prop('required', false);
        document.getElementById('pwHint').textContent = '(leave blank to keep current)';
        (u.roles || []).forEach(function (r) {
          $('input[name="roles[]"][value="' + r.replace(/"/g, '\\"') + '"]').prop('checked', true);
        });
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

      $('#openUserModal').on('click', openAdd);

      $('#usersTable tbody').on('click', '.act-edit', function () {
        var id = $(this).data('id');
        $.getJSON(R.edit.replace('__ID__', id))
          .done(openEdit)
          .fail(function () { window.hbToast('Could not load that user.'); });
      });

      $('#usersTable tbody').on('click', '.act-del', function () {
        var id = $(this).data('id');
        var name = $(this).data('name');
        if (!window.confirm('Delete ' + name + '? This cannot be undone.')) return;
        $.ajax({ url: R.base + '/' + id, type: 'DELETE' })
          .done(function (res) { table.ajax.reload(null, false); window.hbToast(res.message); })
          .fail(function (xhr) { window.hbToast(xhr.responseJSON ? xhr.responseJSON.message : 'Could not delete user.'); });
      });

      form.addEventListener('submit', function (e) {
        e.preventDefault();
        var id = document.getElementById('userId').value;
        var roles = [];
        $('input[name="roles[]"]:checked').each(function () { roles.push(this.value); });

        var payload = {
          name: document.getElementById('name').value,
          email: document.getElementById('email').value,
          roles: roles
        };
        var pw = document.getElementById('password').value;
        if (pw) payload.password = pw;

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
