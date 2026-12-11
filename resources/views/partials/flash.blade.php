<script>
  document.addEventListener('DOMContentLoaded', () => {
    @foreach (['success', 'error', 'warning', 'info'] as $type)
      @if (session($type))
        BINB.toast.fire({ icon: '{{ $type }}', title: @js(session($type)) });
      @endif
    @endforeach

    @if ($errors->any())
      BINB.alert('error', 'Erreur de validation', @js($errors->first()));
    @endif
  });
</script>