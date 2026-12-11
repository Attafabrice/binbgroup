(() => {
  const base = Swal.mixin({
    width: 360,
    buttonsStyling: false,
    customClass: {
      popup: 'binb-popup',
      title: 'binb-title',
      htmlContainer: 'binb-text',
      actions: 'binb-actions',
      confirmButton: 'binb-btn binb-btn-primary',
      cancelButton: 'binb-btn binb-btn-secondary',
    },
  });

  const alert = (icon, title, text) => base.fire({ icon, title, text });

  const toast = Swal.mixin({
    toast: true,
    position: 'top-end',
    showConfirmButton: false,
    timer: 3000,
    timerProgressBar: true,
    customClass: { popup: 'binb-toast' },
    didOpen: (el) => {
      el.onmouseenter = Swal.stopTimer;
      el.onmouseleave = Swal.resumeTimer;
    },
  });

  const confirm = (opts = {}) =>
    base.fire({
      icon: 'question',
      title: 'Confirmer ?',
      showCancelButton: true,
      confirmButtonText: 'Confirmer',
      cancelButtonText: 'Annuler',
      reverseButtons: true,
      focusCancel: true,
      ...opts,
    }).then((r) => r.isConfirmed);

  // <form data-confirm="Titre" data-confirm-text="Détail" data-confirm-icon="question|warning" data-confirm-btn="Libellé">
  document.addEventListener('submit', async (e) => {
    const form = e.target.closest('form[data-confirm]');
    if (!form || form.dataset.confirmed) return;
    e.preventDefault();

    const ok = await confirm({
      icon: form.dataset.confirmIcon ?? 'warning',
      title: form.dataset.confirm,
      text: form.dataset.confirmText,
      confirmButtonText: form.dataset.confirmBtn ?? 'Supprimer',
    });

    if (ok) {
      form.dataset.confirmed = '1';
      form.requestSubmit(e.submitter);
    }
  });

  window.BINB = { alert, toast, confirm };
})();