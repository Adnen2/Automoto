/**
 * AutoMoto – Auth JS
 * Handles: password toggle, strength meter, form UX
 */

document.addEventListener('DOMContentLoaded', () => {

  // ── Password Toggle ──────────────────────────────────────────
  document.querySelectorAll('.password-toggle').forEach(btn => {
    btn.addEventListener('click', () => {
      const input = btn.closest('.input-wrapper').querySelector('input');
      const isHidden = input.type === 'password';
      input.type = isHidden ? 'text' : 'password';
      btn.style.opacity = isHidden ? '0.5' : '1';
      btn.setAttribute('aria-label', isHidden ? 'Masquer le mot de passe' : 'Afficher le mot de passe');
    });
  });

  // ── Password Strength ────────────────────────────────────────
  const pwInput  = document.getElementById('password');
  const fill     = document.getElementById('strengthFill');
  const label    = document.getElementById('strengthLabel');

  if (pwInput && fill && label) {
    pwInput.addEventListener('input', () => {
      const v     = pwInput.value;
      const score = [
        v.length >= 8,
        /[A-Z]/.test(v),
        /[0-9]/.test(v),
        /[^A-Za-z0-9]/.test(v),
      ].filter(Boolean).length;

      const colors = ['', '#EF4444', '#F59E0B', '#3B82F6', '#22C55E'];
      const labels = ['', 'Faible', 'Moyen', 'Bon', 'Fort'];

      fill.style.width      = v.length ? `${score * 25}%` : '0%';
      fill.style.background = colors[score] || 'transparent';
      label.textContent     = v.length ? labels[score] : '';
      label.style.color     = colors[score] || 'transparent';
    });
  }

  // ── Input focus animation ────────────────────────────────────
  document.querySelectorAll('.form-input').forEach(input => {
    input.addEventListener('focus', () => {
      input.closest('.form-group')?.classList.add('form-group--focused');
    });
    input.addEventListener('blur', () => {
      input.closest('.form-group')?.classList.remove('form-group--focused');
    });
  });

  // ── Submit button loading state ──────────────────────────────
  document.querySelectorAll('.auth-form, form').forEach(form => {
    form.addEventListener('submit', () => {
      const btn = form.querySelector('[type="submit"]');
      if (btn) {
        btn.disabled = true;
        btn.style.opacity = '0.7';
      }
    });
  });

});
