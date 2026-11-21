(() => {
  'use strict';
  const csrf = document.querySelector('meta[name="csrf-token"]')?.content || '';

  // ---- Client-side validation (the server re-validates everything) ----
  document.querySelectorAll('form[data-validate]').forEach(form => {
    const fields = [...form.querySelectorAll('input:not([type=hidden]), select')];
    const show = el => {
      let msg = el.nextElementSibling;
      if (!msg || !msg.classList.contains('field-error')) {
        msg = document.createElement('span'); msg.className = 'field-error'; el.after(msg);
      }
      msg.textContent = el.validationMessage; el.classList.toggle('invalid', !el.validity.valid);
    };
    const check = el => {
      el.setCustomValidity('');
      if (el.dataset.match && el.value !== form.elements[el.dataset.match].value) el.setCustomValidity('Passwords do not match.');
      if (el.name === 'end_date' && el.value && form.elements.start_date.value && el.value < form.elements.start_date.value)
        el.setCustomValidity('End date cannot be before the start date.');
      show(el);
    };
    fields.forEach(el => {
      el.addEventListener('blur', () => check(el));
      el.addEventListener('input', () => el.classList.contains('invalid') && check(el));
    });
    form.addEventListener('submit', ev => {
      fields.forEach(check);
      const bad = fields.find(el => !el.validity.valid);
      if (bad) { ev.preventDefault(); bad.focus(); }
    });
  });

  // ---- Confirm before delete ----
  document.addEventListener('submit', ev => {
    if (ev.target.classList.contains('js-delete') && !confirm('Delete this record? This cannot be undone.')) ev.preventDefault();
  });

  // ---- Live search via Fetch + JSON API ----
  const input = document.getElementById('live-search');
  const table = document.getElementById('members-table');
  if (input && table) {
    const tbody = table.tBodies[0], empty = document.getElementById('no-results'), isAdmin = table.dataset.admin === '1';
    let timer, ctrl;
    const cell = txt => { const td = document.createElement('td'); td.textContent = txt; return td; }; // textContent => XSS-safe
    const row = m => {
      const tr = document.createElement('tr');
      [m.full_name, m.phone, m.email, m.join_date].forEach(v => tr.append(cell(v)));
      const td = document.createElement('td'); td.className = 'actions';
      const edit = document.createElement('a'); edit.textContent = 'Edit';
      edit.href = 'index.php?r=members/form&id=' + encodeURIComponent(m.member_id); td.append(edit);
      if (isAdmin) {
        const f = document.createElement('form'); f.method = 'post'; f.action = 'index.php?r=members/delete'; f.className = 'inline js-delete';
        f.innerHTML = '<input type="hidden" name="csrf"><input type="hidden" name="id"><button class="link danger" type="submit">Delete</button>';
        f.elements.csrf.value = csrf; f.elements.id.value = m.member_id; td.append(f);
      }
      tr.append(td); return tr;
    };
    input.addEventListener('input', () => {
      clearTimeout(timer);
      timer = setTimeout(async () => {
        ctrl?.abort(); ctrl = new AbortController();
        try {
          const res = await fetch('index.php?r=api/members&q=' + encodeURIComponent(input.value.trim()),
            { signal: ctrl.signal, headers: { Accept: 'application/json' } });
          if (!res.ok) throw new Error('HTTP ' + res.status);
          const json = await res.json();
          tbody.replaceChildren(...json.data.map(row));
          empty.textContent = 'No members match. Try a different search or add a member.';
          empty.hidden = json.count > 0;
        } catch (err) {
          if (err.name !== 'AbortError') { empty.hidden = false; empty.textContent = 'Search failed. Reload the page and try again.'; }
        }
      }, 250);
    });
    input.form.addEventListener('submit', ev => ev.preventDefault());
  }
})();
